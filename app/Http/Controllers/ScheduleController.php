<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BulkSchedule;
use App\Models\ManualSchedule;
use App\Models\InstagramAccount;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;



class ScheduleController extends Controller
{
    /**
     * ✅ Show scheduling dashboard with all Instagram accounts and their schedules
     */
    public function index()
{
    $accounts = InstagramAccount::where('user_id', auth()->id())
        ->with(['bulkSchedules', 'manualSchedules']) // Eager load related schedules
        ->get();

    return view('schedule', compact('accounts'));
}

    /**
     * ✅ Handle bulk schedule form
     */
    public function storeBulk(Request $request, $accountId)
    {
        $request->validate([
            'drive_link' => 'required|url',
            'post_times' => 'required|array|min:1',
            'post_times.*' => 'date_format:H:i',
            'days'       => 'required|array|min:1',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'static_caption' => 'nullable|string',
            'ai_caption_prompt' => 'nullable|string',
        ]);

        BulkSchedule::create([
            'instagram_account_id' => $accountId,
            'drive_link' => $request->drive_link,
            'post_times' => $request->post_times,
            'days'       => $request->days,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'static_caption' => $request->static_caption,
            'ai_caption_prompt' => $request->ai_caption_prompt,
        ]);

        return back()->with('success', '✅ Bulk schedule saved successfully!');
    }

    /**
     * ✅ Handle manual schedule form
     */

public function storeManual(Request $request, $accountId)
{
    try {
        $data = $request->validate([
            'video_url'          => 'nullable|string',
            'video_path'         => 'nullable|string',
            'caption'            => 'nullable|string',
            'schedule_datetime'  => 'required|date',
        ]);

        $videoUrl = $data['video_url'] ?? null;
        $videoPath = $data['video_path'] ?? null;

        // ✅ If file exists in TEMP → move to FINAL
        if ($videoPath && str_starts_with($videoPath, 'temp/instagram')) {

            $filename = basename($videoPath);

            $newPath = 'instagram/' . $filename;

            if (Storage::disk('public')->exists($videoPath)) {
                Storage::disk('public')->move($videoPath, $newPath);
                $videoPath = $newPath;
            } else {
                Log::warning("⚠️ Temp file not found while moving", [
                    'temp_path' => $videoPath
                ]);
                $videoPath = null;
            }
        }

        // ✅ Save FINAL path in DB
        $manualSchedule = ManualSchedule::create([
            'instagram_account_id' => $accountId,
            'video_url'            => $videoUrl,
            'video_path'           => $videoPath,
            'caption'              => $data['caption'] ?? null,
            'schedule_datetime'    => $data['schedule_datetime'],
        ]);

        Log::info("💾 Instagram manual schedule saved", [
            'id' => $manualSchedule->id,
            'video_path' => $videoPath
        ]);

        return back()->with('success', '✅ Manual Instagram schedule added successfully!');

    } catch (\Throwable $e) {
        Log::error("❌ Failed to save Instagram manual schedule.", [
            'error' => $e->getMessage(),
        ]);

        return back()->with('error', '❌ Failed to add Instagram manual schedule.');
    }
}

public function uploadVideo(Request $request)
{
    if (!$request->hasFile('video')) {
        return response()->json([
            'error' => 'No file uploaded'
        ], 400);
    }

    $file = $request->file('video');

    // ✅ Save to TEMP folder
    $path = $file->store('temp/instagram', 'public');

    return response()->json([
        'path' => $path
    ]);
}
    /**
     * ❌ Delete a manual schedule
     */
    public function deleteBulk($id)
{
    BulkSchedule::where('id', $id)->whereHas('instagramAccount', function ($q) {
        $q->where('user_id', auth()->id());
    })->delete();

    return back()->with('success', '✅ Bulk schedule deleted!');
}



public function deleteManual($id)
{
    $manual = ManualSchedule::where('id', $id)
        ->whereHas('instagramAccount', function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->first();

    if (!$manual) {
        return back()->with('error', '❌ Schedule not found');
    }

    // ✅ Delete file if exists
    if ($manual->video_path && Storage::disk('public')->exists($manual->video_path)) {
        Storage::disk('public')->delete($manual->video_path);
    }

    // ✅ Delete DB record
    $manual->delete();

    return back()->with('success', '✅ Manual schedule deleted!');
}

}