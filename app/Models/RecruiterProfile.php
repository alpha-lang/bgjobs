<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruiterProfile extends Model
{
    use HasFactory;

    protected $table = 'recruiter_profiles';

    protected $fillable = [
        'user_id',
        'organization',
        'sector',
        'logo_path',
        'phone',
        'address',
        'website',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}