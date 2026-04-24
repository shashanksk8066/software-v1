<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkFb extends Model
{
    use HasFactory;

    protected $table = 'bulk_fb'; // custom table name

    protected $fillable = [
        'facebook_page_id',
        'drive_link',
        'post_times',
        'days',
        'static_caption',
        'ai_caption_prompt',
        'post_type'
    ];

    protected $casts = [
        'post_times' => 'array', // so it’s stored/retrieved as an array
          'days' => 'array',
    ];

    public function facebookPage()
    {
        return $this->belongsTo(FacebookPage::class);
    }
}
