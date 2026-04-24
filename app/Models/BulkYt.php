<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkYt extends Model
{
    protected $table = 'bulk_yt';

    protected $fillable = [
        'channel_id',
        'drive_link',
        'post_times',
        'days',
        'static_caption',
        'ai_caption_prompt',
        'title',
        'title_prompt', // Added title prompt field
    ];

     protected $casts = [
        'post_times' => 'array',
        'days' => 'array',
    ];

    public function YouTubeAccount()
    {
        return $this->belongsTo(YouTubeAccount::class, 'channel_id', 'id');
    }
}