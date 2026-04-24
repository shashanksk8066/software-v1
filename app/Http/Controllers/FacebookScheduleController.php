<?php

namespace App\Http\Controllers;

use App\Models\FacebookPage;
use App\Models\BulkFb;
use App\Models\ManualFb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FacebookScheduleController extends Controller
{
    public function index()
    {
        $pages = FacebookPage::with(['bulkSchedulesFb', 'manualSchedulesFb'])
            ->where('user_id', auth()->id()) // 🔒 secure
            ->get();

        return view('facebook_schedules', compact('pages'));
    }

    public function storeBulk(Request $request)
    {
        $data = $request->validate([
            'facebook_page_id' => 'required|exists:facebook_pages,id',
            'drive_link'       => 'nullable|url',
            'post_times'       => 'required|array|min:1',
            'post_times.*'     => 'required|date_format:H:i',
            'days'             => 'required|array|min:1',
            'days.*'           => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'static_caption'   => 'nullable|string',
            'ai_caption_prompt'=> 'nullable|string',
            'post_type'        => 'required|in:reel,video',
        ]);

        // 🔒 ownership check
        $page = FacebookPage::where('id', $data['facebook_page_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        BulkFb::create([
            'facebook_page_id' => $data['facebook_page_id'],
            'drive_link'       => $data['drive_link'] ?? null,
            'post_times'       => json_encode($data['post_times']), // ✅ important
            'days'             => json_encode($data['days']),       // ✅ important
            'static_caption'   => $data['static_caption'] ?? null,
            'ai_caption_prompt'=> $data['ai_caption_prompt'] ?? null,
            'post_type'        => $data['post_type'],
        ]);

        return back()->with('success', '✅ Bulk schedule added successfully!');
    }



public function storeManual(Request $request)
{
    $data = $request->validate([
        'facebook_page_id'   => 'required|exists:facebook_pages,id',
        'video_url'          => 'nullable|url',
        'video_path'         => 'nullable|string', // from async upload
        'video_file'         => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo|max:102400',
        'description'        => 'nullable|string',
        'schedule_datetime'  => 'required|date',
        'post_type'          => 'required|in:reel,video',
    ]);

    // 🔒 ownership check
    $page = FacebookPage::where('id', $data['facebook_page_id'])
        ->where('user_id', auth()->id())
        ->firstOrFail();

    // ❗ prevent both URL & upload
    if (!empty($data['video_url']) && !empty($data['video_path'])) {
        return back()->with('error', '❌ Choose either URL or Upload, not both.');
    }

    if (empty($data['video_url']) && empty($data['video_path']) && !$request->hasFile('video_file')) {
        return back()->with('error', '❌ Provide video URL or upload.');
    }

    $videoPath = $data['video_path'] ?? null;

    // ✅ CASE 1: Async uploaded file → move from temp → final
    if ($videoPath && str_starts_with($videoPath, 'temp/facebook')) {

        $filename = basename($videoPath);
        $newPath = 'facebook/' . $filename;

        if (Storage::disk('public')->exists($videoPath)) {
            Storage::disk('public')->move($videoPath, $newPath);
            $videoPath = $newPath;
        } else {
            \Log::warning("⚠️ Temp FB file missing while moving", [
                'temp_path' => $videoPath
            ]);
            $videoPath = null;
        }
    }

    // ✅ CASE 2: Direct upload fallback
    if ($request->hasFile('video_file')) {
        $videoPath = $request->file('video_file')->store('facebook', 'public');
    }

    // 💾 Save FINAL path
    ManualFb::create([
        'facebook_page_id'  => $data['facebook_page_id'],
        'video_url'         => $data['video_url'] ?? null,
        'video_path'        => $videoPath,
        'description'       => $data['description'] ?? null,
        'schedule_datetime' => $data['schedule_datetime'],
        'post_type'         => $data['post_type'],
    ]);

    return back()->with('success', '✅ Manual schedule added successfully!');
}

 public function uploadVideo(Request $request)
{
    $request->validate([
        'video' => 'required|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo|max:102400',
    ]);

    // ✅ Save in TEMP
    $path = $request->file('video')->store('temp/facebook', 'public');

    return response()->json([
        'path' => $path
    ]);
}

    public function deleteBulk($id)
    {
        $bulk = BulkFb::where('id', $id)
            ->whereHas('facebookPage', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->first();

        if (!$bulk) {
            return back()->with('error', '❌ No matching record found');
        }

        $bulk->delete();

        return back()->with('success', '✅ Bulk schedule deleted!');
    }



public function deleteManual($id)
{
    $manual = ManualFb::where('id', $id)
        ->whereHas('facebookPage', function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->first();

    if (!$manual) {
        return back()->with('error', '❌ No matching record found');
    }

    // ✅ Delete file only if not used elsewhere
    if ($manual->video_path) {

        $count = ManualFb::where('video_path', $manual->video_path)->count();

        if ($count <= 1 && Storage::disk('public')->exists($manual->video_path)) {
            Storage::disk('public')->delete($manual->video_path);
        }
    }

    // ✅ Delete DB record
    $manual->delete();

    return back()->with('success', '✅ Manual schedule deleted!');
}


}