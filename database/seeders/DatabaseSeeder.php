<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@ndu.edu.ng',
            'password' => bcrypt('password'),
            'is_admin' => true,
            'institution' => 'Niger Delta University',
        ]);

        // Create some regular users
        User::factory(5)->create();

        // Create volumes
        $volume1 = \App\Models\Volume::create([
            'volume_number' => 1,
            'year' => 2024,
        ]);

        $volume2 = \App\Models\Volume::create([
            'volume_number' => 2,
            'year' => 2024,
        ]);

        // Create issues
        $issue1 = \App\Models\Issue::create([
            'volume_id' => $volume1->id,
            'issue_number' => 1,
            'publication_date' => '2024-01-15',
            'is_current' => true,
        ]);

        $issue2 = \App\Models\Issue::create([
            'volume_id' => $volume1->id,
            'issue_number' => 2,
            'publication_date' => '2024-06-15',
            'is_current' => false,
        ]);

        $issue3 = \App\Models\Issue::create([
            'volume_id' => $volume2->id,
            'issue_number' => 1,
            'publication_date' => '2024-09-15',
            'is_current' => false,
        ]);

        // Create sample articles
        \App\Models\Article::create([
            'issue_id' => $issue1->id,
            'title' => 'Legal Framework for Environmental Protection in Niger Delta',
            'authors' => json_encode(['Prof. John Adeyemi', 'Dr. Chioma Okafor']),
            'author_email' => 'john@ndu.edu.ng',
            'institution' => 'Niger Delta University',
            'abstract' => 'This article examines the comprehensive legal framework governing environmental protection in the Niger Delta region. It discusses statutory provisions, common law principles, and emerging jurisprudence on environmental liability.',
            'keywords' => json_encode(['Environmental Law', 'Niger Delta', 'Legal Protection', 'Remediation']),
            'page_start' => 1,
            'page_end' => 25,
            'is_published' => true,
            'published_at' => now(),
        ]);

        \App\Models\Article::create([
            'issue_id' => $issue1->id,
            'title' => 'Constitutional Rights and Economic Development',
            'authors' => json_encode(['Dr. Amelia Ezeoke']),
            'author_email' => 'amelia@ndu.edu.ng',
            'institution' => 'Niger Delta University',
            'abstract' => 'A critical analysis of the balance between constitutional rights and economic development imperatives. The paper explores landmark judicial decisions and proposes a framework for sustainable development.',
            'keywords' => json_encode(['Constitutional Law', 'Economic Rights', 'Development']),
            'page_start' => 26,
            'page_end' => 50,
            'is_published' => true,
            'published_at' => now(),
        ]);

        \App\Models\Article::create([
            'issue_id' => $issue2->id,
            'title' => 'Corporate Governance and Oil Industry Regulation',
            'authors' => json_encode(['Dr. Ifeanyichukwu Ngwube', 'Prof. Patricia Umeka']),
            'author_email' => 'ifeanyichukwu@ndu.edu.ng',
            'institution' => 'Niger Delta University',
            'abstract' => 'This study investigates the effectiveness of current corporate governance frameworks in the Nigerian oil industry and recommends reforms for better accountability and transparency.',
            'keywords' => json_encode(['Corporate Governance', 'Oil Industry', 'Regulation', 'Accountability']),
            'page_start' => 51,
            'page_end' => 75,
            'is_published' => true,
            'published_at' => now(),
        ]);

        // Create some static pages
        \App\Models\Page::create([
            'title' => 'About the Journal',
            'slug' => 'about',
            'content' => '<h1>About Niger Delta University Law Journal</h1><p>The Niger Delta University Law Journal is a leading academic publication dedicated to advancing legal knowledge and jurisprudence in the region and beyond.</p>',
            'is_published' => true,
        ]);

        \App\Models\Page::create([
            'title' => 'Submission Guidelines',
            'slug' => 'submission-guidelines',
            'content' => '<h1>Submission Guidelines</h1><p>Authors are invited to submit original research articles...</p>',
            'is_published' => true,
        ]);

        \App\Models\Page::create([
            'title' => 'Editorial Board',
            'slug' => 'editorial-board',
            'content' => '<h1>Editorial Board</h1><p>Our editorial board consists of leading legal scholars...</p>',
            'is_published' => true,
        ]);
    }
}
