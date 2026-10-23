<?php

namespace App\Console\Commands;

use App\Services\SeoPingService;
use Illuminate\Console\Command;

class SeoPingCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seo:ping {--limit=100 : Number of latest articles to ping}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatch real-time IndexNow and Google pings for published news articles';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $this->info("Dispatching IndexNow & Search Engine ping for latest {$limit} articles...");

        $count = SeoPingService::pingAllPublished($limit);

        $this->info("Successfully dispatched ping for {$count} URLs to IndexNow (Bing, Yandex, Seznam, Naver) and Google.");

        return Command::SUCCESS;
    }
}
