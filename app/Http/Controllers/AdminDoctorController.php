<?php
namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminDoctorController extends Controller
{

    public function index()
    {
        $doctors = Doctor::orderByDesc('created_at')->get();
        return view('pages.admin-doctors', compact('doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'medical_field' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rating' => 'nullable|numeric|min:0|max:5',
            'years_of_experience' => 'nullable|integer|min:0',
            'consultation_fee' => 'nullable|integer|min:0',
            'is_available' => 'nullable|boolean',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $data['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('doctors', 'public');
        }

        // Create a User account for the doctor using the provided credentials
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_DOCTOR,
            'avatar' => $data['avatar'] ?? null,
        ]);

        $data['user_id'] = $user->id;

        Doctor::create($data);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor "' . $data['name'] . '" added successfully.');
    }

    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('pages.admin-doctors', compact('doctor'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'medical_field' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rating' => 'nullable|numeric|min:0|max:5',
            'years_of_experience' => 'nullable|integer|min:0',
            'consultation_fee' => 'nullable|integer|min:0',
            'is_available' => 'nullable|boolean',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $data['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('avatar')) {
            if ($doctor->avatar) {
                Storage::disk('public')->delete($doctor->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('doctors', 'public');
        }

        $doctor->update($data);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor "' . $doctor->name . '" updated successfully.');
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $name = $doctor->name;
        $doctor->delete();

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor "' . $name . '" deleted successfully.');
    }
}
