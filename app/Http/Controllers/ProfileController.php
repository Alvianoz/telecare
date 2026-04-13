<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\Consultation;
use App\Models\Device;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Profile Overview
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        $consultationCount = Consultation::where('user_id', $user->id)->count();
        $deviceCount       = Device::where('user_id', $user->id)->count();

        return view('pages.profile', compact('user', 'consultationCount', 'deviceCount'));
    }

    /*
    |--------------------------------------------------------------------------
    | Manage Account
    |--------------------------------------------------------------------------
    */

    public function account()
    {
        return view('pages.profile-account', ['user' => Auth::user()]);
    }

    public function updateAccount(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'dob'   => ['nullable', 'date'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Account updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Notification Preferences
    |--------------------------------------------------------------------------
    */

    public function notifications()
    {
        return view('pages.profile-notifications', ['user' => Auth::user()]);
    }

    public function updateNotifications(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'email_alerts'  => ['boolean'],
            'push_alerts'   => ['boolean'],
            'sms_alerts'    => ['boolean'],
            'weekly_report' => ['boolean'],
        ]);

        // Store preferences — assumes a JSON or separate settings column
        $user->update([
            'notification_preferences' => $validated,
        ]);

        return back()->with('success', 'Notification preferences saved.');
    }

    /*
    |--------------------------------------------------------------------------
    | Privacy & Security
    |--------------------------------------------------------------------------
    */

    public function security()
    {
        return view('pages.profile-security', ['user' => Auth::user()]);
    }

    public function updateSecurity(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Account
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = Auth::user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Your account has been permanently deleted.');
    }
}