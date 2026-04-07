<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CandidateProfile;
use App\Models\RecruiterProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Sanctum\HasApiTokens;

class AuthController extends Controller
{
    // Inscription candidat
    public function registerCandidate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'age' => 'required|integer|min:16|max:100',
            'location' => 'required|string',
            'phone' => 'nullable|string', // Ajouté
            'job_target' => 'required|string',
            'skills' => 'required|string',
            'experiences' => 'required|string',
            'educations' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone, // Ajouté
            'password' => Hash::make($request->password),
            'role' => 'candidate',
        ]);

        CandidateProfile::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'age' => $request->age,
            'location' => $request->location,
            'job_target' => $request->job_target,
            'skills' => $request->skills,
            'experiences' => $request->experiences,
            'educations' => $request->educations,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'profile' => $user->candidateProfile,
            'token' => $token,
            'role' => 'candidate'
        ], 201);
    }

    // Inscription recruteur
    public function registerRecruiter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'organization' => 'required|string',
            'sector' => 'required|string',
            'phone' => 'required|string',
            'address' => 'required|string',
            'website' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->organization,
            'email' => $request->email,
            'phone' => $request->phone, // Ajouté
            'password' => Hash::make($request->password),
            'role' => 'recruiter',
        ]);

        RecruiterProfile::create([
            'user_id' => $user->id,
            'organization' => $request->organization,
            'sector' => $request->sector,
            'phone' => $request->phone,
            'address' => $request->address,
            'website' => $request->website,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'profile' => $user->recruiterProfile,
            'token' => $token,
            'role' => 'recruiter'
        ], 201);
    }

    // Connexion
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email ou mot de passe incorrect'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        $profile = null;
        if ($user->role === 'candidate') {
            $profile = $user->candidateProfile;
        } elseif ($user->role === 'recruiter') {
            $profile = $user->recruiterProfile;
        }

        return response()->json([
            'user' => $user,
            'profile' => $profile,
            'token' => $token,
            'role' => $user->role
        ]);
    }

    // Déconnexion
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnecté avec succès']);
    }

    // Récupérer l'utilisateur connecté
    public function me(Request $request)
    {
        $user = $request->user();

        $profile = null;
        if ($user->role === 'candidate') {
            $profile = $user->candidateProfile;
        } elseif ($user->role === 'recruiter') {
            $profile = $user->recruiterProfile;
        }

        return response()->json([
            'user' => $user,
            'profile' => $profile,
            'role' => $user->role
        ]);
    }
}