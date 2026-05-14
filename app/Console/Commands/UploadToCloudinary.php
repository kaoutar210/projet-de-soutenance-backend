<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Course;
use App\Models\TP;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class UploadToCloudinary extends Command
{
    protected $signature = 'upload:cloudinary';
    protected $description = 'Upload existing PDFs to Cloudinary';

    public function handle()
    {
        // COURSES
        $this->info('Uploading courses PDFs...');
        $courses = Course::all();
        foreach ($courses as $course) {
            $localPath = storage_path('app/public/' . $course->file_path);
            if (file_exists($localPath)) {
                $uploaded = Cloudinary::uploadFile(
                    $localPath,
                    ['folder' => 'courses', 'resource_type' => 'raw']
                );
                $course->update(['file_path' => $uploaded->getSecurePath()]);
                $this->info('✅ Course: ' . $course->title);
            } else {
                $this->warn('❌ Not found: ' . $course->title);
            }
        }

        // TPs
        $this->info('Uploading TPs PDFs...');
        $tps = TP::all();
        foreach ($tps as $tp) {
            $localPath = storage_path('app/public/' . $tp->file_path);
            if (file_exists($localPath)) {
                $uploaded = Cloudinary::uploadFile(
                    $localPath,
                    ['folder' => 'tp', 'resource_type' => 'raw']
                );
                $tp->update(['file_path' => $uploaded->getSecurePath()]);
                $this->info('✅ TP: ' . $tp->title);
            } else {
                $this->warn('❌ Not found: ' . $tp->title);
            }

            // THUMBNAIL
            if ($tp->thumbnail) {
                $thumbPath = storage_path('app/public/' . $tp->thumbnail);
                if (file_exists($thumbPath)) {
                    $uploaded = Cloudinary::upload(
                        $thumbPath,
                        ['folder' => 'thumbnails']
                    );
                    $tp->update(['thumbnail' => $uploaded->getSecurePath()]);
                }
            }
        }

        $this->info('🎉 Done!');
    }
}