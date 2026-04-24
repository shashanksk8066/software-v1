<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkSchedule extends Model
{
    protected $fillable = [
        'instagram_account_id', 'drive_link', 'post_times', 'days', 'start_date', 'end_date', 'static_caption', 'ai_caption_prompt'
    ];

    protected $casts = [
    'days' => 'array',
    'post_times' => 'array',
    ];

    public function instagramAccount()
    {
        return $this->belongsTo(InstagramAccount::class);
    }
}




