<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class MonthlyBackup extends Command
{
    protected $signature = 'backup:monthly-custom';

    protected $description = 'Monthly backup';

    public function handle()
    {
        Artisan::call('backup:run');

        $source = collect(File::files(storage_path('app/private/Laravel')))
            ->sortByDesc(fn($file) => $file->getMTime())
            ->first();

        if ($source) {

            $newName = 'monthly-backup-' . now()->format('Y-m') . '.zip';

            if (!File::exists('D:/laravel-backups')) {
                File::makeDirectory('D:/laravel-backups', 0755, true);
            }

            File::copy(
                $source->getRealPath(),
                storage_path('app/private/Laravel/' . $newName)
            );

            File::copy(
                $source->getRealPath(),
                'D:/laravel-backups/' . $newName
            );
        }

        $this->info('Monthly backup completed');
    }
}
