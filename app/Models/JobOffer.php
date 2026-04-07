<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    use HasFactory;

    protected $table = 'job_offers';

    protected $fillable = [
        'recruiter_id',
        'title',
        'description',
        'location',
        'contract_type',
        'sector',        // NOUVEAU
        'profession',    // NOUVEAU
        'duration',
        'salary',
        'salary_min',
        'salary_max',
        'experience_level',
        'education_level',
        'positions_count',
        'deadline',
        'tags',
        'benefits',
        'is_remote',
        'is_urgent',
        'contact_email',
        'contact_phone',
        'status',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejected_by',
        'rejection_reason',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function recruiter()
    {
        return $this->belongsTo(User::class, 'recruiter_id');
    }
}