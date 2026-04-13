<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Device;

class DeviceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Index — All Devices for the User
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $devices = Device::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('pages.device', compact('devices'));
    }

    /*
    |--------------------------------------------------------------------------
    | Add / Register a New Device
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_name' => ['required', 'string', 'max:100'],
            'device_id'   => ['required', 'string', 'max:100', 'unique:devices,serial_number'],
        ]);

        Device::create([
            'user_id'       => Auth::id(),
            'name'          => $validated['device_name'],
            'serial_number' => $validated['device_id'],
            'status'        => 'offline',   // becomes online once it syncs
            'battery'       => null,
        ]);

        return redirect()->route('device.index')
            ->with('success', 'Device "' . $validated['device_name'] . '" added successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Show Single Device Detail
    |--------------------------------------------------------------------------
    */

    public function show(int $id)
    {
        $device = Device::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('pages.device-detail', compact('device'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Device Settings
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, int $id)
    {
        $device = Device::where('user_id', Auth::id())
            ->findOrFail($id);

        $validated = $request->validate([
            'device_name' => ['sometimes', 'string', 'max:100'],
        ]);

        $device->update([
            'name' => $validated['device_name'] ?? $device->name,
        ]);

        return redirect()->route('device.index')
            ->with('success', 'Device updated successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Remove a Device
    |--------------------------------------------------------------------------
    */

    public function destroy(int $id)
    {
        $device = Device::where('user_id', Auth::id())
            ->findOrFail($id);

        $deviceName = $device->name;
        $device->delete();

        return redirect()->route('device.index')
            ->with('success', '"' . $deviceName . '" has been removed.');
    }
}