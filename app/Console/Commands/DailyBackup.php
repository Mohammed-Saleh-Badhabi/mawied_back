<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class DailyBackup extends Command
{
    protected $signature = 'backup:daily-custom';

    protected $description = 'Daily backup';

    public function handle()
    {
        $exitCode = Artisan::call('backup:run');

        if ($exitCode !== 0) {
            $this->error('Backup run failed: ' . Artisan::output());
            return $exitCode;
        }

        $source = collect(File::files(storage_path('app/private/Laravel')))
            ->sortByDesc(fn($file) => $file->getMTime())
            ->first();

        if ($source) {
            if (!File::exists('D:/laravel-backups')) {
                File::makeDirectory('D:/laravel-backups', 0755, true);
            }

            // النسخ إلى القرص الخارجي فقط بنفس اسم الملف الأصلي
            File::copy(
                $source->getRealPath(),
                'D:/laravel-backups/' . $source->getFilename()
            );
        }

        $this->info('Daily backup completed');
    }
}
