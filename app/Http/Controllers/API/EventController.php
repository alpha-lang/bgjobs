<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    // Liste des événements
    public function index(Request $request)
    {
        $query = Event::latest();

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $events = $query->get();
        return response()->json($events);
    }

    // Détail d'un événement
    public function show($id)
    {
        $event = Event::with('registrations')->findOrFail($id);
        return response()->json($event);
    }

    // Créer un événement (admin uniquement)
    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'description' => 'required|string',
            'location' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|string',
            'type' => 'required|in:salon,formation,atelier,forum',
            'organizer' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'date' => $request->date,
            'time' => $request->time,
            'type' => $request->type,
            'organizer' => $request->organizer,
            'created_by' => $request->user()->id,
        ]);

        return response()->json($event, 201);
    }

    // Modifier un événement (admin uniquement)
    public function update(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $event = Event::findOrFail($id);

        $event->update($request->all());

        return response()->json($event);
    }

    // Supprimer un événement (admin uniquement)
    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $event = Event::findOrFail($id);
        $event->delete();

        return response()->json(['message' => 'Événement supprimé avec succès']);
    }

    // Inscription à un événement (public)
    public function register(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $registration = EventRegistration::create([
            'event_id' => $event->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json(['message' => 'Inscription réussie', 'registration' => $registration], 201);
    }
}