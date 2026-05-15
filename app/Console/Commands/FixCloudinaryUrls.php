<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Course;
use App\Models\TP;

class FixCloudinaryUrls extends Command
{
    protected $signature = 'fix:cloudinary-urls';
    protected $description = 'Fix Cloudinary PDF URLs from image to raw';

    public function handle()
    {
        Course::all()->each(function($c) {
            $c->file_path = str_replace('/image/upload/', '/raw/upload/', $c->file_path);
            $c->save();
        });
        $this->info('✅ Courses fixed!');

        TP::all()->each(function($t) {
            if($t->file_path) {
                $t->file_path = str_replace('/image/upload/', '/raw/upload/', $t->file_path);
                $t->save();
            }
        });
        $this->info('✅ TPs fixed!');
    }
}