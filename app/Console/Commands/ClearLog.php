<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('log:clear')]
#[Description('Command description')]
class ClearLog extends Command
{    
    protected $signature = 'log:clear';

    protected $description = 'Clear Laravel log file';

    public function handle()
    {
        $logFile = storage_path('logs/laravel.log');

        if (file_exists($logFile)) {
            file_put_contents($logFile, '');
            $this->info('Laravel log cleared successfully.');
        } else {
            $this->error('Log file not found.');
        }
    }

}