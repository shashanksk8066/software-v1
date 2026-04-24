<?php

namespace App\Http\Controllers;

use App\Models\BulkYt;
use App\Models\ManualYt;
use App\Models\YouTubeAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class YouTubeScheduleController extends Controller
{
    public function createBulk()
    {
        $channels = YouTubeAccount::with(['bulkSchedulesYt', 'manualSchedulesYt'])
            ->where('user_id', auth()->id()) // 🔒 secure
            ->get();

        return view('youtube_schedules', compact('channels'));
    }

    public function storeBulk(Request $request)
    {
        $validated = $request->validate([
            'channel_id'        => 'required|exists:youtube_accounts,id',
            'drive_link'        => 'required|url',
            'post_times'        => 'required|array|min:1',
            'post_times.*'      => 'required|date_format:H:i',
            'days'              => 'required|array|min:1',
            'days.*'            => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'static_caption'    => 'nullable|string',
            'ai_caption_prompt' => 'nullable|string',
            'title'             => 'nullable|string',
            'title_prompt'      => 'nullable|string',
        ]);

        // 🔒 Ownership check
        $channel = YouTubeAccount::where('id', $validated['channel_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | 🧠 Convert TITLE TOPIC → STRICT AI PROMPT
        |--------------------------------------------------------------------------
        */
        if (!empty($validated['title_prompt'])) {
            $topic = trim($validated['title_prompt']);

            $validated['title_prompt'] = <<<PROMPT
You are a YouTube title generator.

Create ONE engaging YouTube video title for the topic: "{$topic}"

Rules:
- Output ONLY the title
- 5–8 words
- Under 60 characters
- SEO-friendly
- Catchy and curiosity-driven
- No explanations
- No emojis
- Return exactly ONE line
PROMPT;
        }

        Log::info('📦 Storing bulk YouTube schedule', [
            'channel_id' => $validated['channel_id'],
            'has_title'  => !empty($validated['title']),
            'has_ai'     => !empty($validated['title_prompt']),
        ]);

        BulkYt::create([
            'channel_id'        => $validated['channel_id'],
            'drive_link'        => $validated['drive_link'],
            'post_times'        => json_encode($validated['post_times']), // ✅ fix
            'days'              => json_encode($validated['days']),       // ✅ fix
            'static_caption'    => $validated['static_caption'] ?? null,
            'ai_caption_prompt' => $validated['ai_caption_prompt'] ?? null,
            'title'             => $validated['title'] ?? null,
            'title_prompt'      => $validated['title_prompt'] ?? null,
        ]);

        return back()->with('success', '✅ Bulk schedule created!');
    }

    public function createManual()
    {
        $channels = YouTubeAccount::where('user_id', auth()->id())->get();
        return view('youtube_schedules', compact('channels'));
    }



public function storeManual(Request $request)
{
    $validated = $request->validate([
        'channel_id'        => 'required|exists:youtube_accounts,id',
        'video_url'         => 'nullable|url',
        'video_path'        => 'nullable|string', // async upload
        'video_file'        => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/x-msvideo|max:102400',
        'description'       => 'nullable|string',
        'schedule_datetime' => 'required|date',
        'title'             => 'nullable|string',
    ]);

    try {
        // 🔒 Ownership check
        $channel = YouTubeAccount::where('id', $validated['channel_id'])
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // ❌ prevent both
        if (!empty($validated['video_url']) && !empty($validated['video_path'])) {
            return back()->with('error', '❌ Choose either URL or Upload');
        }

        // ❌ prevent none
        if (empty($validated['video_url']) && empty($validated['video_path']) && !$request->hasFile('video_file')) {
            return back()->with('error', '❌ Provide video URL or upload');
        }

        $videoPath = $validated['video_path'] ?? null;

        // CASE 1: async upload → move temp → final
        if ($videoPath && str_starts_with($videoPath, 'temp/youtube')) {

            $filename = basename($videoPath);
            $newPath = 'youtube/' . $filename;

            if (Storage::disk('public')->exists($videoPath)) {
                Storage::disk('public')->move($videoPath, $newPath);
                $videoPath = $newPath;
            } else {
                Log::warning('⚠️ Temp YT file missing', [
                    'temp_path' => $videoPath
                ]);
                $videoPath = null;
            }
        }

        // ✅ FIXED: only if async NOT used
        if (!$videoPath && $request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('youtube', 'public');

            Log::info('🎥 Direct upload used', [
                'file' => $request->file('video_file')->getClientOriginalName(),
                'path' => $videoPath,
            ]);
        }

        // 💾 Save FINAL path
        ManualYt::create([
            'channel_id'        => $validated['channel_id'],
            'video_url'         => $validated['video_url'] ?? null,
            'video_path'        => $videoPath,
            'description'       => $validated['description'] ?? null,
            'schedule_datetime' => $validated['schedule_datetime'],
            'title'             => $validated['title'] ?? null,
        ]);

        Log::info('✅ YouTube manual schedule saved', [
            'video_path' => $videoPath
        ]);

        return back()->with('success', '✅ Video scheduled successfully!');

    } catch (\Throwable $e) {
        Log::error('❌ YouTube manual schedule failed', [
            'error' => $e->getMessage(),
        ]);

        return back()->with('error', 'Something went wrong.');
    }
}

  public function uploadVideo(Request $request)
{
    $request->validate([
        'video' => 'required|file|mimetypes:video/mp4,video/quicktime|max:102400',
    ]);

    // ✅ Save to TEMP
    $path = $request->file('video')->store('temp/youtube', 'public');

    return response()->json([
        'path' => $path
    ]);
}

    public function deleteBulk($id)
    {
        $bulk = BulkYt::where('id', $id)
            ->whereHas('youtubeAccount', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->first();

        if (!$bulk) {
            return back()->with('error', '❌ Not found');
        }

        $bulk->delete();

        return back()->with('success', '✅ Bulk schedule deleted!');
    }


public function deleteManual($id)
{
    $manual = ManualYt::where('id', $id)
        ->whereHas('youtubeAccount', function ($q) {
            $q->where('user_id', auth()->id());
        })
        ->first();

    if (!$manual) {
        return back()->with('error', '❌ Not found');
    }

    // ✅ Delete file ONLY if not used elsewhere
    if ($manual->video_path) {

        $count = ManualYt::where('video_path', $manual->video_path)->count();

        if ($count <= 1 && Storage::disk('public')->exists($manual->video_path)) {
            Storage::disk('public')->delete($manual->video_path);
        }
    }

    // ✅ Delete DB record
    $manual->delete();

    return back()->with('success', '✅ Manual schedule deleted!');
}

    // ✅ NEW (IMPORTANT — matches frontend async upload)

}