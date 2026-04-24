<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    // Explicitly define the table name if it's not plural
    protected $table = 'settings';

    // Allow mass assignment for these fields
    protected $fillable = [
        'facebook_client_id',
        'facebook_client_secret',
        'google_gemini_api_key',
        'google_client_id',
        'google_client_secret',
    ];
}
