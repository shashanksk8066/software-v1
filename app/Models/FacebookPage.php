<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacebookPage extends Model
{
    use HasFactory;

    protected $table = 'facebook_pages'; // your table name

    protected $fillable = [
        'page_id',
        'name',
        'access_token',
        'long_lived_token',
        'profile_pic',
        'user_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Relationship to bulk schedules for Facebook
     */
    public function bulkSchedulesFb()
    {
        return $this->hasMany(BulkFb::class, 'facebook_page_id');
    }

    /**
     * Relationship to manual schedules for Facebook
     */
    public function manualSchedulesFb()
    {
        return $this->hasMany(ManualFb::class, 'facebook_page_id');
    }
}
