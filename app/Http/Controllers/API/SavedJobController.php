<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SavedJob;
use App\Models\JobOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavedJobController extends Controller
{
    // Liste des offres sauvegardées
    public function index()
    {
        $savedJobs = SavedJob::where('user_id', Auth::id())
            ->with('jobOffer.recruiter.recruiterProfile')
            ->orderBy('created_at', 'desc')
            ->get();

        $formatted = $savedJobs->map(function ($saved) {
            $job = $saved->jobOffer;
            return [
                'id' => $saved->id,
                'job_id' => $job->id,
                'job_title' => $job->title,
                'company_name' => $job->recruiter->recruiterProfile->organization ?? $job->recruiter->name,
                'location' => $job->location,
                'contract_type' => $job->contract_type,
                'salary_min' => $job->salary_min,
                'salary_max' => $job->salary_max,
                'saved_at' => $saved->created_at,
                'deadline' => $job->deadline,
                'is_urgent' => $job->is_urgent,
                'is_remote' => $job->is_remote,
            ];
        });

        return response()->json($formatted);
    }

    // Ajouter une offre aux favoris
    public function store(Request $request, $id)
    {
        $jobOffer = JobOffer::findOrFail($id);

        $existing = SavedJob::where('user_id', Auth::id())
            ->where('job_offer_id', $id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Déjà dans les favoris'], 409);
        }

        $saved = SavedJob::create([
            'user_id' => Auth::id(),
            'job_offer_id' => $id,
        ]);

        return response()->json($saved, 201);
    }

    // Supprimer une offre des favoris
    public function destroy($id)
    {
        $saved = SavedJob::where('user_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        $saved->delete();

        return response()->json(['message' => 'Offre retirée des favoris']);
    }
}