<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbPost extends Model
{
    use HasFactory;

    protected $table = 'fb_posts';

    protected $fillable = [
        'facebook_page_id',
        'drive_file_id',
        'user_id',
        'video_path',
        'caption',
        'post_type',
        'status',
        'posted_at',
        'response',
    ];

    protected $casts = [
        'posted_at' => 'datetime',
    ];
    public function facebookPage()
{
    return $this->belongsTo(FacebookPage::class, 'facebook_page_id', 'id');
}
}