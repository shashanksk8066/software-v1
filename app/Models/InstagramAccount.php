<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstagramAccount extends Model
{
    use HasFactory;

    protected $fillable = [
    'ig_user_id',
    'user_id',
    'page_name',
    'username',
    'profile_pic',
    'access_token',
    'long_lived_token',
    'token_expires_at'
];

    // app/Models/InstagramAccount.php

public function bulkSchedules()
{
    return $this->hasMany(BulkSchedule::class);
}

public function manualSchedules()
{
    return $this->hasMany(ManualSchedule::class);
}

}
