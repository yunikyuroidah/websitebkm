<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;
use App\Models\Paket;
use App\Models\Dokumentasi;
use App\Models\Testimonial;
use App\Models\ActivityLog;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('migrate:base64-images', function () {
    $this->comment('Starting base64 image migration for Paket and Dokumentasi...');

    $jobs = [
        ['model' => Paket::class, 'dir' => 'pakets'],
        ['model' => Dokumentasi::class, 'dir' => 'dokumentasi'],
        ['model' => Testimonial::class, 'dir' => 'testimonials'],
    ];

    foreach ($jobs as $job) {
        $model = $job['model'];
        $dir = $job['dir'];

        $this->line("Scanning {$model} for base64 images...");
        $items = $model::where('gambar', 'like', 'data:%')->get();
        $count = 0;

        foreach ($items as $item) {
            if (!preg_match('/^data:(image\/[-+\w.]+);base64,(.*)$/i', $item->gambar, $matches)) {
                continue;
            }

            $mime = $matches[1];
            $data = base64_decode($matches[2]);
            $ext = explode('/', $mime)[1] ?? 'png';
            if (strtolower($ext) === 'jpeg') $ext = 'jpg';

            $filename = $dir . '/' . uniqid() . '.' . $ext;
            Storage::disk('public')->put($filename, $data);

            $item->gambar = '/storage/' . $filename;
            $item->save();
            $count++;
        }

        $this->info("Migrated {$count} images for {$dir}.");
    }

    $this->comment('Migration complete.');
})->describe('Migrate Base64 images in DB to storage files and update paths');

Artisan::command('migrate:storage-to-base64', function () {
    $this->comment('Starting storage -> base64 migration for Paket, Dokumentasi, Testimonial...');

    $jobs = [
        ['model' => Paket::class, 'field' => 'gambar'],
        ['model' => Dokumentasi::class, 'field' => 'gambar'],
        ['model' => Testimonial::class, 'field' => 'gambar'],
    ];

    foreach ($jobs as $job) {
        $model = $job['model'];
        $field = $job['field'];

        $this->line("Scanning {$model} for storage paths in {$field}...");

        $items = $model::where($field, 'like', '/storage/%')
            ->orWhere($field, 'like', 'storage/%')
            ->get();

        $count = 0;

        foreach ($items as $item) {
            $val = $item->{$field};
            if (!$val) continue;
            if (str_starts_with($val, 'data:')) continue; // already base64

            $relative = preg_replace('#^/storage/#', '', $val);
            $candidates = [
                storage_path('app/public/' . $relative),
                public_path($relative),
            ];

            $filePath = null;
            foreach ($candidates as $c) {
                if (file_exists($c)) {
                    $filePath = $c;
                    break;
                }
            }

            if (!$filePath) {
                $this->line("File not found for value: {$val} (skipping)");
                continue;
            }

            $data = file_get_contents($filePath);
            $mime = mime_content_type($filePath) ?: 'image/png';
            $item->{$field} = 'data:' . $mime . ';base64,' . base64_encode($data);
            $item->save();
            $count++;
        }

        $this->info("Converted {$count} records for {$model}.");
    }

    $this->comment('Storage -> base64 migration complete.');
})->describe('Convert /storage/... image paths in DB into base64 data URIs');

Schedule::call(function () {
    ActivityLog::cleanupOld();
})->daily();
