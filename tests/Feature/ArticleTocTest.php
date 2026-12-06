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

    public function test_it_adds_published_article_to_toc_and_preserves_pages()
    {
        $volume = Volume::factory()->create(['volume_number' => 1, 'year' => 2024]);
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        $article = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => true,
            'title' => 'Article 1',
            'authors' => 'Author A',
            'page_start' => 1,
            'page_end' => 25,
        ]);

        // Preserves real page numbers
        $this->assertEquals(1, $article->fresh()->page_start);
        $this->assertEquals(25, $article->fresh()->page_end);

        // Syncs into TOC
        $preliminary = Preliminary::where('volume_id', $volume->id)->first();
        $this->assertNotNull($preliminary);
        $toc = $preliminary->table_of_contents;
        $this->assertCount(1, $toc['items']);
        $this->assertEquals('Article 1', $toc['items'][0]['title']);
        $this->assertEquals(1, $toc['items'][0]['page_start']);
        $this->assertEquals(25, $toc['items'][0]['page_end']);
    }

    public function test_it_orders_toc_by_real_page_numbers_without_overwriting_them()
    {
        $volume = Volume::factory()->create();
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        $article2 = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => true,
            'title' => 'Article 2',
            'page_start' => 26,
            'page_end' => 56,
        ]);

        $article1 = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => true,
            'title' => 'Article 1',
            'page_start' => 1,
            'page_end' => 25,
        ]);

        $article1->refresh();
        $article2->refresh();

        $this->assertEquals(1, $article1->page_start);
        $this->assertEquals(25, $article1->page_end);
        $this->assertEquals(26, $article2->page_start);
        $this->assertEquals(56, $article2->page_end);

        $preliminary = Preliminary::where('volume_id', $volume->id)->first();
        $toc = $preliminary->table_of_contents['items'];
        $this->assertCount(2, $toc);
        $this->assertEquals('Article 1', $toc[0]['title']);
        $this->assertEquals('Article 2', $toc[1]['title']);
        $this->assertEquals(26, $toc[1]['page_start']);
        $this->assertEquals(56, $toc[1]['page_end']);
    }

    public function test_it_does_not_add_draft_articles_to_toc()
    {
        $volume = Volume::factory()->create();
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        $article = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => false,
            'page_start' => null,
            'page_end' => null,
        ]);

        $this->assertNull($article->fresh()->page_start);

        $preliminary = Preliminary::where('volume_id', $volume->id)->first();
        $this->assertNull($preliminary);
    }

    public function test_it_updates_toc_when_article_becomes_published()
    {
        $volume = Volume::factory()->create();
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        $article = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => false,
            'page_start' => 10,
            'page_end' => 30,
        ]);

        $article->update(['is_published' => true]);

        $this->assertEquals(10, $article->fresh()->page_start);
        $this->assertEquals(30, $article->fresh()->page_end);
        $preliminary = Preliminary::where('volume_id', $volume->id)->first();
        $this->assertNotNull($preliminary);
        $this->assertCount(1, $preliminary->table_of_contents['items']);
    }

    public function test_it_removes_article_from_toc_when_deleted()
    {
        $volume = Volume::factory()->create();
        $issue = Issue::factory()->create(['volume_id' => $volume->id]);

        $article1 = Article::factory()->create([
            'issue_id' => $issue->id,
            'is_published' => true,
            'page_start' => 1,
            'page_end' => 20,
        ]);

        $this->assertNotNull(Preliminary::where('volume_id', $volume->id)->first());

        $article1->delete();

        $preliminary = Preliminary::where('volume_id', $volume->id)->first();
        $this->assertCount(0, $preliminary->table_of_contents['items']);
    }
}
