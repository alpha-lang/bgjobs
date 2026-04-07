<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateProfile extends Model
{
    use HasFactory;

    protected $table = 'candidate_profiles';

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'age',
        'gender',
        'location',
        'address',
        'job_target',
        'skills',
        'experiences',
        'educations',
        'certifications',
        'languages',
        'experience_level',  // NOUVEAU
        'portfolio',
        'linkedin',
        'github',
        'cv_path',
        'photo_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}