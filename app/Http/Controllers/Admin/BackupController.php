<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    private $externalPath = 'D:/laravel-backups';

    public function index()
    {
        $projectPath = storage_path('app/private/Laravel');

        if (!File::exists($this->externalPath)) {
            File::makeDirectory($this->externalPath, 0755, true);
        }

        $projectFiles = File::exists($projectPath) ? File::files($projectPath) : [];
        $externalFiles = File::exists($this->externalPath) ? File::files($this->externalPath) : [];

        $filesRaw = array_merge($projectFiles, $externalFiles);

        // تنقية القائمة من النسخ المكررة (إظهار ملف واحد فقط لكل اسم)
        $uniqueFiles = [];
        foreach ($filesRaw as $file) {
            $uniqueFiles[$file->getFilename()] = $file;
        }
        $files = array_values($uniqueFiles);


        $search = request('search');
        $type   = request('type');
        $sort   = request('sort', 'newest');


        $files = array_filter($files, function ($file) use ($search, $type) {
            $filename = strtolower($file->getFilename());

            if ($search && !str_contains($filename, strtolower($search))) {
                return false;
            }

            if ($type && !str_contains($filename, strtolower($type))) {
                return false;
            }

            return true;
        });



        usort($files, function ($a, $b) use ($sort) {
            return match ($sort) {
                'oldest'   => $a->getMTime() <=> $b->getMTime(),
                'largest'  => $b->getSize() <=> $a->getSize(),
                'smallest' => $a->getSize() <=> $b->getSize(),
                default    => $b->getMTime() <=> $a->getMTime(),
            };
        });

        return view(
            'Backups.index',
            [
                'pageTitle' => 'النسخ الاحتياطي',
                'hedarTitle' => 'النسخ الاحتياطي',
                'files' => $files
            ]
        );
    }

    public function create()
    {
        set_time_limit(300);

        try {
            $php = PHP_BINARY;
            $base = base_path();
            $command = "\"$php\" \"$base/artisan\" backup:daily-custom 2>&1";

            exec($command, $outputArray, $exitCode);
            $output = implode("\n", $outputArray);

            if ($exitCode === 0) {
                return back()->with('success', 'تم إنشاء النسخة الاحتياطية بنجاح.');
            } else {
                return back()->with('error', 'حدث خطأ أثناء النسخ. الكود: ' . $exitCode . ' - التفاصيل: ' . $output);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'تعذر النسخ الاحتياطي: ' . $e->getMessage());
        }
    }

    public function download(string $file)
    {
        $projectPath = storage_path('app/private/Laravel/' . $file);
        $externalPath = $this->externalPath . '/' . $file;

        if (File::exists($projectPath)) {
            return response()->download($projectPath);
        }

        if (File::exists($externalPath)) {
            return response()->download($externalPath);
        }

        abort(404, 'النسخة الاحتياطية غير موجودة');
    }

    public function delete(string $file)
    {
        $projectPath = storage_path('app/private/Laravel/' . $file);
        $externalPath = $this->externalPath . '/' . $file;
        $deleted = false;

        if (File::exists($projectPath)) {
            File::delete($projectPath);
            $deleted = true;
        }

        if (File::exists($externalPath)) {
            File::delete($externalPath);
            $deleted = true;
        }

        if ($deleted) {
            return back()->with('success', 'تم حذف النسخة بنجاح');
        }

        return back()->with('error', 'النسخة الاحتياطية غير موجودة');
    }
}
