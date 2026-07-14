<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Issue;
use App\Models\Preliminary;
use App\Models\Volume;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleTocTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_adds_published_article_to_toc_and_assigns_pages()
    {
        // Setup Volume, Issue
        $volume = Volume::factory()->create(['volume_number' => 1, 'year' => 2024]);
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        // Create Published Article
        $article = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => true,
            'title' => 'Article 1',
            'authors' => 'Author A',
        ]);

        // Assert Pages
        $this->assertEquals(1, $article->fresh()->page_start);
        $this->assertEquals(150, $article->fresh()->page_end);

        // Assert TOC
        $preliminary = Preliminary::where('volume_id', $volume->id)->first();
        $this->assertNotNull($preliminary);
        $toc = $preliminary->table_of_contents;
        $this->assertCount(1, $toc['items']);
        $this->assertEquals('Article 1', $toc['items'][0]['title']);
        $this->assertEquals(1, $toc['items'][0]['page_start']);
        $this->assertEquals(150, $toc['items'][0]['page_end']);
    }

    public function test_it_redistributes_pages_with_multiple_articles()
    {
        $volume = Volume::factory()->create();
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        $article1 = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => true,
            'title' => 'Article 1',
        ]);

        $this->assertEquals(1, $article1->fresh()->page_start);
        $this->assertEquals(150, $article1->fresh()->page_end);

        $article2 = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => true, // Creating as published directly
            'title' => 'Article 2',
        ]);

        // 150 / 2 = 75 pages each.
        // A1: 1 - 75
        // A2: 76 - 150

        $article1->refresh();
        $article2->refresh();

        $this->assertEquals(1, $article1->page_start);
        $this->assertEquals(75, $article1->page_end);

        $this->assertEquals(76, $article2->page_start);
        $this->assertEquals(150, $article2->page_end);

        // TOC Validations
        $preliminary = Preliminary::where('volume_id', $volume->id)->first();
        $toc = $preliminary->table_of_contents['items'];
        $this->assertCount(2, $toc);
        $this->assertEquals('Article 2', $toc[1]['title']);
        $this->assertEquals(76, $toc[1]['page_start']);
    }

    public function test_it_does_not_add_draft_articles_to_toc()
    {
        $volume = Volume::factory()->create();
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        $article = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => false,
        ]);

        $this->assertNull($article->fresh()->page_start);

        $preliminary = Preliminary::where('volume_id', $volume->id)->first();
        // It might not exist if no published articles exist, or be empty.
        // The observer only runs looking for published articles.
        // If we didn't publish anything, preliminary should not be created by this flow (if it didn't exist).
        // BUT if we create a draft, Observer::saved runs -> shouldUpdateToc returns false -> nothing happens.
        
        $this->assertNull($preliminary);
    }
    
    public function test_it_updates_toc_when_article_becomes_published()
    {
        $volume = Volume::factory()->create();
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        $article = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => false,
        ]);

        // Publish
        $article->update(['is_published' => true]);

        $this->assertEquals(1, $article->fresh()->page_start);
        $this->assertNotNull(Preliminary::where('volume_id', $volume->id)->first());
    }

    public function test_it_removes_article_from_toc_when_deleted()
    {
        $volume = Volume::factory()->create();
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        $article1 = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => true,
        ]);
        
        // Check initial state
        $this->assertNotNull(Preliminary::where('volume_id', $volume->id)->first());

        $article1->delete();

        // Should trigger deleted -> recalculate.
        // No published articles left -> empty TOC.
        
        $preliminary = Preliminary::where('volume_id', $volume->id)->first();
        $this->assertCount(0, $preliminary->table_of_contents['items']);
    }
}
