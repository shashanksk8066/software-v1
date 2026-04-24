<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YtPost extends Model
{
    use HasFactory;

    protected $table = 'yt_posts';

    protected $fillable = [
        'channel_id',
        'video_path',
        'caption',
        'status',
        'posted_at',
        'response',
    ];

    protected $casts = [
        'posted_at' => 'datetime',
        
    ];
    public function youTubeAccount()
    {
        return $this->belongsTo(YouTubeAccount::class, 'channel_id', 'id');
    }
}