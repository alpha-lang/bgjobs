<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    // Candidat: Mes candidatures
    public function myApplications()
    {
        $applications = Application::where('user_id', Auth::id())
            ->with('jobOffer.recruiter.recruiterProfile')
            ->orderBy('created_at', 'desc')
            ->get();

        // Formater pour correspondre au frontend
        $formatted = $applications->map(function ($app) {
            return [
                'id' => $app->id,
                'job_id' => $app->job_offer_id,
                'job_title' => $app->jobOffer->title,
                'company_name' => $app->jobOffer->recruiter->recruiterProfile->organization ?? $app->jobOffer->recruiter->name,
                'location' => $app->jobOffer->location,
                'applied_at' => $app->created_at,
                'status' => $app->status,
                'rejection_reason' => $app->rejection_reason,
            ];
        });

        return response()->json($formatted);
    }

    // Recruteur: Candidatures reçues
    public function receivedApplications()
    {
        $applications = Application::whereHas('jobOffer', function ($query) {
            $query->where('recruiter_id', Auth::id());
        })
            ->with(['jobOffer', 'user.candidateProfile'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Formater pour correspondre au frontend
        $formatted = $applications->map(function ($app) {
            return [
                'id' => $app->id,
                'job_id' => $app->job_offer_id,
                'job_title' => $app->jobOffer->title,
                'candidate_id' => $app->user_id,
                'candidate_name' => $app->user->candidateProfile->first_name . ' ' . $app->user->candidateProfile->last_name,
                'candidate_email' => $app->user->email,
                'candidate_phone' => $app->user->phone,
                'candidate_location' => $app->user->candidateProfile->location,
                'cv_url' => $app->cv_path ? asset('storage/' . $app->cv_path) : null,
                'cover_letter' => $app->cover_letter,
                'status' => $app->status,
                'applied_at' => $app->created_at,
                'skills' => explode(',', $app->user->candidateProfile->skills ?? ''),
            ];
        });

        return response()->json($formatted);
    }

    // Recruteur: Modifier statut candidature
    public function updateStatus(Request $request, $id)
    {
        $application = Application::whereHas('jobOffer', function ($query) {
            $query->where('recruiter_id', Auth::id());
        })->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,reviewed,accepted,rejected',
            'rejection_reason' => 'required_if:status,rejected|nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $application->update([
            'status' => $request->status,
            'rejection_reason' => $request->status === 'rejected' ? $request->rejection_reason : null,
        ]);

        return response()->json($application);
    }
}