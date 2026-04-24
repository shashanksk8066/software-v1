<?php

namespace App\Jobs;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CleanTempUploads implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function handle(): void
    {
        $folders = [
            'temp/instagram',
            'temp/facebook',
            'temp/youtube',
        ];

        // 🧠 Collect ALL used paths from DB
        $usedPaths = collect()
            ->merge(DB::table('manual_schedules')->pluck('video_path')) // Instagram
            ->merge(DB::table('manual_fb')->pluck('video_path'))       // Facebook
            ->merge(DB::table('manual_yt')->pluck('video_path'))       // YouTube
            ->filter()
            ->toArray();

        foreach ($folders as $folder) {

            $files = Storage::disk('public')->files($folder);

            foreach ($files as $file) {

                // ⏳ Get file last modified time
                $lastModified = Storage::disk('public')->lastModified($file);
                $age = Carbon::createFromTimestamp($lastModified);

                // 🛑 Skip if file is too recent (still uploading)
                if ($age->gt(now()->subMinutes(1))) {
                    continue;
                }

                // 🛑 Skip if used in DB
                if (in_array($file, $usedPaths)) {
                    continue;
                }

                // 🧹 Delete unused file
                Storage::disk('public')->delete($file);

                \Log::info("🧹 Deleted temp file", [
                    'file' => $file
                ]);
            }
        }
    }
}