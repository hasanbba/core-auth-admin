<?php

namespace App\Console\Commands;

use App\Plugins\PluginStaging;
use Illuminate\Console\Command;

class CleanPluginStaging extends Command
{
    protected $signature = 'plugins:clean-staging {--hours=24 : Remove staged packages older than this many hours}';

    protected $description = 'Remove staged plugin packages older than the given age.';

    public function handle(): int
    {
        $hours = max(0, (int) $this->option('hours'));

        $removed = (new PluginStaging((string) config('psd.staging_path')))->cleanup($hours * 3600);

        $this->info("Removed {$removed} staged package(s) older than {$hours} hour(s).");

        return self::SUCCESS;
    }
}
