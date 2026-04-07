<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\RecruiterProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class RecruiterProfileController extends Controller
{
    // Mon profil recruteur
    public function myProfile(Request $request)
    {
        $profile = RecruiterProfile::where('user_id', $request->user()->id)->firstOrFail();
        return response()->json($profile);
    }

    // Mettre à jour mon profil
    public function update(Request $request)
    {
        $profile = RecruiterProfile::where('user_id', $request->user()->id)->firstOrFail();
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'organization' => 'sometimes|string',
            'sector' => 'sometimes|string',
            'phone' => 'sometimes|string',
            'address' => 'sometimes|string',
            'website' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $profile->update($request->all());

        // Mettre à jour le nom de l'utilisateur avec le nom de l'organisation
        if ($request->has('organization') && !empty($request->organization)) {
            $user->name = $request->organization;
            $user->save();
        }

        return response()->json($profile);
    }

    // Upload du logo de l'entreprise
    public function uploadLogo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'logo' => 'required|file|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $profile = RecruiterProfile::where('user_id', $request->user()->id)->firstOrFail();

        if ($profile->logo_path && Storage::disk('public')->exists($profile->logo_path)) {
            Storage::disk('public')->delete($profile->logo_path);
        }

        $path = $request->file('logo')->store('recruiter-logos', 'public');
        $profile->update(['logo_path' => $path]);

        return response()->json([
            'message' => 'Logo mis à jour avec succès',
            'logo_path' => $path
        ]);
    }
}