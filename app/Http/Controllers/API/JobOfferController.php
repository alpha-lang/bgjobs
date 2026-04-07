<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\JobOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobOfferController extends Controller
{
    // Liste de toutes les offres (uniquement les actives)
    public function index(Request $request)
    {
        $query = JobOffer::where('status', 'active')->with('recruiter.recruiterProfile');

        // Filtres
        if ($request->has('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->keyword . '%')
                    ->orWhere('description', 'like', '%' . $request->keyword . '%')
                    ->orWhere('tags', 'like', '%' . $request->keyword . '%');
            });
        }

        if ($request->has('location')) {
            $query->where('location', $request->location);
        }

        if ($request->has('contract_type')) {
            $query->where('contract_type', $request->contract_type);
        }

        if ($request->has('sector')) {
            $query->where('sector', $request->sector);
        }

        if ($request->has('profession')) {
            $query->where('profession', $request->profession);
        }

        if ($request->has('experience_level')) {
            $query->where('experience_level', $request->experience_level);
        }

        if ($request->has('is_remote')) {
            $query->where('is_remote', $request->is_remote);
        }

        $jobs = $query->latest()->get();

        return response()->json($jobs);
    }

    // Détail d'une offre
    public function show($id)
    {
        $job = JobOffer::with('recruiter.recruiterProfile')->findOrFail($id);
        return response()->json($job);
    }

    // Créer une offre (recruteur)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'description' => 'required|string',
            'location' => 'required|string',
            'contract_type' => 'required|in:CDI,CDD,stage,freelance',
            'sector' => 'nullable|string',
            'profession' => 'nullable|string',
            'duration' => 'nullable|string',
            'salary' => 'nullable|string',
            'salary_min' => 'nullable|string',
            'salary_max' => 'nullable|string',
            'experience_level' => 'nullable|string',
            'education_level' => 'nullable|string',
            'positions_count' => 'nullable|integer|min:1',
            'deadline' => 'nullable|date',
            'tags' => 'nullable|string',
            'benefits' => 'nullable|string',
            'is_remote' => 'boolean',
            'is_urgent' => 'boolean',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Construction du salaire si fourchette fournie
        $salaryValue = $request->salary;
        if ($request->salary_min && $request->salary_max) {
            $salaryValue = $request->salary_min . ' - ' . $request->salary_max . ' Ar';
        } elseif ($request->salary_min) {
            $salaryValue = $request->salary_min . ' Ar';
        }

        $job = JobOffer::create([
            'recruiter_id' => $request->user()->id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'contract_type' => $request->contract_type,
            'sector' => $request->sector,
            'profession' => $request->profession,
            'duration' => $request->duration,
            'salary' => $salaryValue,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'experience_level' => $request->experience_level,
            'education_level' => $request->education_level,
            'positions_count' => $request->positions_count ?? 1,
            'deadline' => $request->deadline,
            'tags' => $request->tags,
            'benefits' => $request->benefits,
            'is_remote' => $request->is_remote ?? false,
            'is_urgent' => $request->is_urgent ?? false,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'status' => 'pending', // En attente de validation admin
        ]);

        return response()->json($job, 201);
    }

    // Modifier une offre
    public function update(Request $request, $id)
    {
        $job = JobOffer::findOrFail($id);

        if ($job->recruiter_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string',
            'description' => 'sometimes|string',
            'location' => 'sometimes|string',
            'contract_type' => 'sometimes|in:CDI,CDD,stage,freelance',
            'sector' => 'nullable|string',
            'profession' => 'nullable|string',
            'duration' => 'nullable|string',
            'salary' => 'nullable|string',
            'salary_min' => 'nullable|string',
            'salary_max' => 'nullable|string',
            'experience_level' => 'nullable|string',
            'education_level' => 'nullable|string',
            'positions_count' => 'nullable|integer|min:1',
            'deadline' => 'nullable|date',
            'tags' => 'nullable|string',
            'benefits' => 'nullable|string',
            'is_remote' => 'boolean',
            'is_urgent' => 'boolean',
            'contact_email' => 'sometimes|email',
            'contact_phone' => 'nullable|string',
            'status' => 'sometimes|in:pending,active,expired,rejected',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $job->update($request->all());

        return response()->json($job);
    }

    // Supprimer une offre
    public function destroy(Request $request, $id)
    {
        $job = JobOffer::findOrFail($id);

        if ($job->recruiter_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $job->delete();

        return response()->json(['message' => 'Offre supprimée avec succès']);
    }

    // Mes offres (recruteur connecté)
    public function myJobs(Request $request)
    {
        $jobs = JobOffer::where('recruiter_id', $request->user()->id)->latest()->get();
        return response()->json($jobs);
    }

    // Liste des offres en attente de validation (admin uniquement)
    public function pendingJobs(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $jobs = JobOffer::where('status', 'pending')
            ->with('recruiter.recruiterProfile')
            ->latest()
            ->get();

        return response()->json($jobs);
    }

    // Approuver une offre (admin uniquement)
    public function approve(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé. Seul un administrateur peut approuver les offres.'], 403);
        }

        $job = JobOffer::findOrFail($id);

        if ($job->status === 'active') {
            return response()->json(['message' => 'Cette offre est déjà active.'], 400);
        }

        $job->update([
            'status' => 'active',
            'approved_at' => now(),
            'approved_by' => $request->user()->id,
            'rejected_at' => null,
            'rejected_by' => null,
            'rejection_reason' => null,
        ]);

        return response()->json([
            'message' => 'Offre approuvée avec succès',
            'job' => $job
        ]);
    }

    // Refuser une offre (admin uniquement)
    public function reject(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé. Seul un administrateur peut refuser les offres.'], 403);
        }

        $job = JobOffer::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $job->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => $request->user()->id,
            'rejection_reason' => $request->rejection_reason,
            'approved_at' => null,
            'approved_by' => null,
        ]);

        return response()->json([
            'message' => 'Offre refusée',
            'job' => $job
        ]);
    }

    // Forcer l'expiration manuelle des offres (admin uniquement)
    public function forceExpire(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $expiredCount = JobOffer::where('status', 'active')
            ->where('deadline', '<', now())
            ->update(['status' => 'expired']);

        return response()->json([
            'message' => "{$expiredCount} offre(s) expirée(s) avec succès",
            'expired_count' => $expiredCount
        ]);
    }
}