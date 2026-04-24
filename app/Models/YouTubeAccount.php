<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YouTubeAccount extends Model
{
    protected $table = 'youtube_accounts';

     protected $fillable = [
        'user_id',
        'channel_id',
        'channel_name',
        'profile_pic',   // ✅ new column
        'handle',        // ✅ new column
        'access_token',
        'refresh_token',
    ];

    // Cast as string to avoid JSON encoding in DB
    protected $casts = [
        'access_token' => 'string',
        'refresh_token' => 'string',
    ];

    public function bulkSchedulesYt()
    {
        return $this->hasMany(BulkYt::class, 'channel_id');
    }

    /**
     * Relationship to manual schedules for youtube
     */
    public function manualSchedulesYt()
    {
        return $this->hasMany(ManualYt::class, 'channel_id');
    }

}
