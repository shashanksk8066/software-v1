<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManualFb extends Model
{
    use HasFactory;

    protected $table = 'manual_fb';

    protected $fillable = [
        'facebook_page_id',
        'video_url',
        'video_path',
        'description',
        'schedule_datetime',
        'post_type'
    ];
    protected $casts = [
    'schedule_datetime' => 'datetime',
];


    public function facebookPage()
    {
        return $this->belongsTo(FacebookPage::class);
    }
}
