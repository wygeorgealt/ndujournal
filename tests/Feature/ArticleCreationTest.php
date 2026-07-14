<?php

use App\Models\Article;
use App\Models\Issue;
use App\Models\Preliminary;
use App\Models\Volume;

it('can create an article with all details', function () {
    // Create a volume with preliminaries
    $volume = Volume::factory()->create([
        'volume_number' => 1,
        'year' => 2025,
    ]);

    // Create preliminaries for the volume
    $preliminary = Preliminary::create([
        'volume_id' => $volume->id,
        'cover_page' => [
            'file' => 'preliminaries/covers/test-cover.pdf',
            'title' => 'Volume 1 Cover',
        ],
        'issn' => [
            'number' => '1234-5678',
            'print' => '1234-5678',
            'online' => '8765-4321',
        ],
    ]);

    // Create an issue
    $issue = Issue::factory()->create([
        'volume_id' => $volume->id,
        'issue_number' => 1,
        'publication_date' => now(),
        'is_current' => true,
    ]);

    // Create an article
    $article = Article::create([
        'issue_id' => $issue->id,
        'title' => 'Attribution of Penal Responsibility for AI',
        'authors' => 'John Doe,Jane Smith',
        'keywords' => 'AI,Law,Technology',
        'abstract' => '<p>This article discusses...</p>',
        'institution' => 'Niger Delta University',
        'is_published' => true,
    ]);

    // Assertions
    expect($article)->toBeInstanceOf(Article::class);
    expect($article->title)->toBe('Attribution of Penal Responsibility for AI');
    expect($article->authors)->toBe('John Doe,Jane Smith');
    expect($article->is_published)->toBeTrue();
    expect($article->institution)->toBe('Niger Delta University');

    // Check issue relationship
    expect($article->issue)->toBeInstanceOf(Issue::class);
    expect($article->issue->issue_number)->toBe(1);

    // Check volume relationship through issue
    expect($article->issue->volume)->toBeInstanceOf(Volume::class);
    expect($article->issue->volume->volume_number)->toBe(1);

    // Check preliminaries relationship
    $volumePreliminary = $article->issue->volume->preliminary;
    expect($volumePreliminary)->toBeInstanceOf(Preliminary::class);
    expect($volumePreliminary->cover_page['file'])->toBe('preliminaries/covers/test-cover.pdf');
    expect($volumePreliminary->issn['number'])->toBe('1234-5678');

    // Check database
    expect(Article::count())->toBe(1);
    expect(Preliminary::count())->toBe(1);
    expect($article->fresh()->title)->toBe('Attribution of Penal Responsibility for AI');
});

it('can create multiple articles under the same issue and access volume preliminaries', function () {
    // Create volume with preliminaries
    $volume = Volume::factory()->create([
        'volume_number' => 2,
        'year' => 2025,
    ]);

    $preliminary = Preliminary::create([
        'volume_id' => $volume->id,
        'cover_page' => ['file' => 'cover.pdf'],
    ]);

    // Create issue
    $issue = Issue::factory()->create([
        'volume_id' => $volume->id,
        'issue_number' => 2,
    ]);

    // Create multiple articles
    $article1 = Article::create([
        'issue_id' => $issue->id,
        'title' => 'Article 1',
        'authors' => 'Author One',
        'keywords' => 'keyword1',
        'abstract' => '<p>Abstract 1</p>',
        'institution' => 'NDU',
        'is_published' => true,
    ]);

    $article2 = Article::create([
        'issue_id' => $issue->id,
        'title' => 'Article 2',
        'authors' => 'Author Two',
        'keywords' => 'keyword2',
        'abstract' => '<p>Abstract 2</p>',
        'institution' => 'NDU',
        'is_published' => true,
    ]);

    // Both articles should link to the same preliminaries
    expect($article1->issue->volume->preliminary->id)->toBe($article2->issue->volume->preliminary->id);
    expect($article1->issue->volume->preliminary->cover_page['file'])->toBe('cover.pdf');
    expect($article2->issue->volume->preliminary->cover_page['file'])->toBe('cover.pdf');

    // Check article count
    expect($issue->articles()->count())->toBe(2);
    expect($issue->publishedArticles()->count())->toBe(2);
});

it('displays article details on the show page with volume preliminaries', function () {
    $volume = Volume::factory()->create(['volume_number' => 1, 'year' => 2025]);
    
    Preliminary::create([
        'volume_id' => $volume->id,
        'cover_page' => ['file' => 'preliminaries/covers/cover.png'],
    ]);

    $issue = Issue::factory()->create(['volume_id' => $volume->id]);
    
    $article = Article::create([
        'issue_id' => $issue->id,
        'title' => 'Test Article',
        'authors' => 'Test Author',
        'keywords' => 'test',
        'abstract' => '<p>Test abstract</p>',
        'institution' => 'Test University',
        'is_published' => true,
        'published_at' => now(),
    ]);

    // Visit the article page
    $response = $this->get(route('articles.show', $article));

    $response->assertStatus(200);
    $response->assertSee('Test Article');
    $response->assertSee('Test Author');
    $response->assertSee('Test University');
    $response->assertSee('Volume 1');
});
