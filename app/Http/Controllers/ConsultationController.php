<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Doctor;
use App\Models\Consultation;

class ConsultationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index — Recent + Search
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        // Last 3 doctors the user consulted with
        $recentDoctors = Consultation::where('user_id', $user->id)
            ->with('doctor')
            ->latest()
            ->take(3)
            ->get()
            ->pluck('doctor')
            ->unique('id')
            ->values();

        // Default doctor listing (no search query)
        $doctors = Doctor::query()
            ->orderByDesc('rating')
            ->paginate(8);

        return view('pages.consultation', [
            'recentDoctors' => $recentDoctors,
            'doctors'       => $doctors,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Search / Filter (AJAX or full-page)
    |--------------------------------------------------------------------------
    */

    public function search(Request $request)
    {
        $query        = $request->input('q');
        $medicalField = $request->input('medical_field');
        $sortBy       = $request->input('sort_by', 'rating');

        $doctors = Doctor::query()
            ->when($query, fn($q) => $q->where(function ($sub) use ($query) {
                $sub->where('name', 'like', "%{$query}%")
                    ->orWhere('medical_field', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            }))
            ->when($medicalField, fn($q) => $q->where('medical_field', $medicalField))
            ->when($sortBy === 'rating', fn($q) => $q->orderByDesc('rating'))
            ->when($sortBy === 'experience', fn($q) => $q->orderByDesc('years_of_experience'))
            ->when($sortBy === 'availability', fn($q) => $q->orderByDesc('is_available'))
            ->paginate(8)
            ->withQueryString();

        // Return JSON for AJAX requests, or a partial/full view otherwise
        if ($request->expectsJson()) {
            return response()->json($doctors);
        }

        return view('pages.consultation', [
            'recentDoctors' => collect(),
            'doctors'       => $doctors,
            'query'         => $query,
            'medicalField'  => $medicalField,
            'sortBy'        => $sortBy,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Doctor Detail
    |--------------------------------------------------------------------------
    */

    public function show(int $id)
    {
        $doctor = Doctor::findOrFail($id);

        return view('pages.doctor-detail', compact('doctor'));
    }

    /*
    |--------------------------------------------------------------------------
    | Initiate a Call
    |--------------------------------------------------------------------------
    */

    public function call(Request $request, int $id)
    {
        $doctor = Doctor::findOrFail($id);
        $user   = Auth::user();

        // Log the consultation attempt
        $consultation = Consultation::create([
            'user_id'   => $user->id,
            'doctor_id' => $doctor->id,
            'status'    => 'initiated',
            'started_at' => now(),
        ]);

        // TODO: integrate with video-call / telemedicine SDK here
        // e.g. Agora, Twilio Video, Jitsi, etc.

        return response()->json([
            'consultation_id' => $consultation->id,
            'room_token'      => \Str::uuid(), // replace with real SDK token
            'doctor'          => $doctor->only('id', 'name', 'medical_field'),
        ]);
    }
}