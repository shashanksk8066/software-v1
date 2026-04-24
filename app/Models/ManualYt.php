<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManualYt extends Model
{
    protected $table = 'manual_yt';

    protected $fillable = [
        'channel_id',
        'video_url',
        'description',
        'schedule_datetime',
        'title', // Added title field
        'video_path', // Added video_path field
    ];

    public function YouTubeAccount()
    {
        return $this->belongsTo(YouTubeAccount::class, 'channel_id', 'id');
    }
}