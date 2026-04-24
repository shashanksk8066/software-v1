<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManualSchedule extends Model
{
    protected $fillable = [
        'instagram_account_id', 'video_url', 'caption', 'schedule_datetime', 'video_path'
    ];

    public function instagramAccount()
    {
        return $this->belongsTo(InstagramAccount::class);
    }
}
