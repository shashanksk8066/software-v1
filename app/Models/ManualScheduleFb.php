<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManualScheduleFb extends Model
{
    protected $table = 'manual_schedules_fb';

    protected $fillable = [
        'facebook_page_id',
        'video_url',
        'description',
        'schedule_datetime',
        'post_type',
        'status',
        'user_id'
    ];

    public function facebookPage()
    {
        return $this->belongsTo(FacebookPage::class);
    }
}
