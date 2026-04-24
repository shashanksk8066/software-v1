<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriveFolder extends Model
{
    use HasFactory;

    protected $fillable = [
        'instagram_account_id',
        'folder_link',
        'last_fetched_at',
    ];

    public function instagramAccount()
    {
        return $this->belongsTo(InstagramAccount::class);
    }
}
