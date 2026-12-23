<?php

namespace App\Console\Commands;

use App\Services\PerformanceReportService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

final class PerformancePrune extends Command
{
    protected $signature = 'performance:prune';

    protected $description = 'Remove expired sampled performance evidence';

    public function handle(PerformanceReportService $reports): int
    {
        if (! Schema::hasTable('performance_request_samples')) {
            $this->warn('Performance samples table is missing; nothing to prune.');

            return self::SUCCESS;
        }

        $this->info('Removed '.$reports->pruneExpired().' expired performance samples.');

        return self::SUCCESS;
    }
}
