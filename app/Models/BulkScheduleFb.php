<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkScheduleFb extends Model
{
    protected $table = 'bulk_schedules_fb';

    protected $fillable = [
        'facebook_page_id', 
        'drive_link', 
        'post_times', 
        'days', 
        'start_date', 
        'end_date', 
        'static_caption', 
        'ai_caption_prompt',
        'post_type',
        'status',
        'user_id'
    ];

    protected $casts = [
        'days' => 'array',
        'post_times' => 'array',
    ];

    public function facebookPage()
    {
        return $this->belongsTo(FacebookPage::class);
    }
}
