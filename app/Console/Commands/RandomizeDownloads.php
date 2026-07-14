<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;

class RandomizeDownloads extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'articles:randomize-downloads';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Randomize download counts for all articles between 11 and 21';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $articles = Article::all();
        $bar = $this->output->createProgressBar(count($articles));

        $bar->start();

        foreach ($articles as $article) {
            $article->download_count = rand(11, 21);
            $article->save();
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Successfully randomized download counts for all articles.');

        return Command::SUCCESS;
    }
}
