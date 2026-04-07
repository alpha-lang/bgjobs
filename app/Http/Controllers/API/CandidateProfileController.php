<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class CandidateProfileController extends Controller
{
    // Liste des candidats (annuaire)
    public function index(Request $request)
    {
        $query = CandidateProfile::query();

        if ($request->has('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->keyword . '%')
                    ->orWhere('last_name', 'like', '%' . $request->keyword . '%')
                    ->orWhere('job_target', 'like', '%' . $request->keyword . '%')
                    ->orWhere('skills', 'like', '%' . $request->keyword . '%');
            });
        }

        if ($request->has('location')) {
            $query->where('location', $request->location);
        }

        if ($request->has('job_target')) {
            $query->where('job_target', $request->job_target);
        }

        if ($request->has('experience_level')) {
            $query->where('experience_level', $request->experience_level);
        }

        $profiles = $query->latest()->get();

        // Ajouter le téléphone depuis la table users
        foreach ($profiles as $profile) {
            $profile->phone = $profile->user?->phone;
        }

        return response()->json($profiles);
    }

    // Détail d'un candidat
    public function show($id)
    {
        $profile = CandidateProfile::with('user')->findOrFail($id);

        // Ajouter le téléphone depuis la table users
        $profile->phone = $profile->user?->phone;

        return response()->json($profile);
    }

    // Mon profil candidat
    public function myProfile(Request $request)
    {
        $profile = CandidateProfile::where('user_id', $request->user()->id)->firstOrFail();
        $user = $request->user();

        // Ajouter les informations de l'utilisateur
        $profile->phone = $user->phone;
        $profile->email = $user->email;

        return response()->json($profile);
    }

    // Mettre à jour mon profil
    public function update(Request $request)
    {
        $profile = CandidateProfile::where('user_id', $request->user()->id)->firstOrFail();
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'age' => 'sometimes|integer|min:16|max:100',
            'gender' => 'sometimes|string|in:male,female',
            'location' => 'sometimes|string|max:255',
            'address' => 'sometimes|string',
            'phone' => 'sometimes|string',
            'job_target' => 'sometimes|string|max:255',
            'skills' => 'sometimes|string',
            'experiences' => 'sometimes|string',
            'educations' => 'sometimes|string',
            'certifications' => 'sometimes|string',
            'languages' => 'sometimes|string',
            'experience_level' => 'sometimes|string',
            'portfolio' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'github' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Mettre à jour le profil candidat
        $profile->update($request->only([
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
            'experience_level',
            'portfolio',
            'linkedin',
            'github'
        ]));

        // Mettre à jour le nom de l'utilisateur dans la table users
        if ($request->has('first_name') || $request->has('last_name')) {
            $firstName = $request->first_name ?? $profile->first_name;
            $lastName = $request->last_name ?? $profile->last_name;
            $user->name = $firstName . ' ' . $lastName;
            $user->save();
        }

        // Mettre à jour le téléphone dans la table users
        if ($request->has('phone')) {
            $user->phone = $request->phone;
            $user->save();
        }

        // Retourner le profil mis à jour avec le téléphone
        $profile->phone = $user->phone;
        $profile->email = $user->email;

        return response()->json($profile);
    }

    // Upload de la photo de profil
    public function uploadPhoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'photo' => 'required|file|mimes:jpeg,jpg,png,gif,webp,bmp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $profile = CandidateProfile::where('user_id', $request->user()->id)->firstOrFail();

        // Supprimer l'ancienne photo si elle existe
        if ($profile->photo_path && Storage::disk('public')->exists($profile->photo_path)) {
            Storage::disk('public')->delete($profile->photo_path);
        }

        // Upload de la nouvelle photo
        $path = $request->file('photo')->store('candidate-photos', 'public');
        $profile->update(['photo_path' => $path]);

        return response()->json([
            'message' => 'Photo mise à jour avec succès',
            'photo_path' => Storage::url($path)
        ]);
    }

    // Upload du CV (format PDF uniquement)
    public function uploadCV(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cv' => 'required|file|mimes:pdf|max:5120', // 5MB max, uniquement PDF
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $profile = CandidateProfile::where('user_id', $request->user()->id)->firstOrFail();

        // Supprimer l'ancien CV s'il existe
        if ($profile->cv_path && Storage::disk('public')->exists($profile->cv_path)) {
            Storage::disk('public')->delete($profile->cv_path);
        }

        // Upload du nouveau CV
        $path = $request->file('cv')->store('candidate-cvs', 'public');
        $profile->update(['cv_path' => $path]);

        return response()->json([
            'message' => 'CV mis à jour avec succès',
            'cv_path' => Storage::url($path),
            'cv_filename' => $request->file('cv')->getClientOriginalName()
        ]);
    }

    // Télécharger le CV (obtenir l'URL)
    public function downloadCV(Request $request)
    {
        $profile = CandidateProfile::where('user_id', $request->user()->id)->firstOrFail();

        if (!$profile->cv_path || !Storage::disk('public')->exists($profile->cv_path)) {
            return response()->json(['message' => 'Aucun CV trouvé'], 404);
        }

        return response()->json([
            'cv_url' => Storage::url($profile->cv_path),
            'cv_exists' => true
        ]);
    }

    // Supprimer le CV
    public function deleteCV(Request $request)
    {
        $profile = CandidateProfile::where('user_id', $request->user()->id)->firstOrFail();

        if ($profile->cv_path && Storage::disk('public')->exists($profile->cv_path)) {
            Storage::disk('public')->delete($profile->cv_path);
            $profile->update(['cv_path' => null]);
        }

        return response()->json(['message' => 'CV supprimé avec succès']);
    }
}