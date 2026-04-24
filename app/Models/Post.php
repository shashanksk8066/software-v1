<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'instagram_account_id',
        'video_path',
        'processed_path',
        'drive_file_id',
        'caption',
        'status',
        'response',
        'posted_at',
    ];
    protected $casts = [
        'posted_at' => 'datetime',
    ];

    public function instagramAccount()
    {
        return $this->belongsTo(InstagramAccount::class);
    }
}
