@extends('layouts.authenticated')

@section('title', 'Device Management')

@section('page-content')
<div class="space-y-6 scroll-fade">

    <h1 class="font-display text-3xl font-700 text-white">Device <span class="gradient-text">Management</span></h1>

    <!-- Device Table -->
    <div class="glass rounded-2xl overflow-hidden">
        <!-- Table Header with Action -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/5">
            <p class="text-gray-400 text-sm">{{ $devices->count() }} device(s) connected</p>
            <button onclick="document.getElementById('addDeviceModal').classList.remove('hidden')"
                class="btn-primary text-white text-sm font-medium px-5 py-2.5 rounded-xl relative z-10 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add New Device
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-white/5">
                        <th class="text-left px-6 py-4 text-xs font-600 text-gray-500 uppercase tracking-wider">Device Name</th>
                        <th class="text-left px-6 py-4 text-xs font-600 text-gray-500 uppercase tracking-wider">Device Status</th>
                        <th class="text-left px-6 py-4 text-xs font-600 text-gray-500 uppercase tracking-wider">Battery</th>
                        <th class="text-left px-6 py-4 text-xs font-600 text-gray-500 uppercase tracking-wider">Last Sync</th>
                        <th class="text-right px-6 py-4 text-xs font-600 text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="stagger">
                    @forelse($devices as $device)
                    <tr class="border-b border-white/5 hover:bg-white/3 transition-colors group">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary/40 to-secondary/30 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-white font-medium text-sm">{{ $device->name }}</p>
                                    <p class="text-gray-500 text-xs">{{ $device->serial_number }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="flex items-center gap-2 text-sm">
                                <span class="w-2 h-2 rounded-full {{ $device->status === 'online' ? 'bg-green-400' : 'bg-gray-400' }} pulse-dot"></span>
                                <span class="{{ $device->status === 'online' ? 'text-green-400' : 'text-gray-400' }} font-medium">{{ ucfirst($device->status) }}</span>
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-24 h-2 bg-white/10 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ ($device->battery ?? 0) > 50 ? 'bg-gradient-to-r from-green-500 to-green-400' : 'bg-gradient-to-r from-accent-red to-accent-amber' }}"
                                        style="width: {{ $device->battery ?? 0 }}%"></div>
                                </div>
                                <span class="text-sm text-gray-300 font-medium">{{ $device->battery ?? 'N/A' }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="text-gray-500 text-sm">{{ $device->updated_at ? $device->updated_at->diffForHumans() : '-' }}</span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <!-- Edit Device (show modal or link to edit page) -->
                                <form method="POST" action="{{ route('device.update', $device->id) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="w-8 h-8 rounded-lg glass-light flex items-center justify-center text-gray-400 hover:text-secondary transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l6 6M3 21h18" />
                                        </svg>
                                    </button>
                                </form>
                                <!-- Delete Device -->
                                <form method="POST" action="{{ route('device.destroy', $device->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to remove this device?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-accent-red/10 flex items-center justify-center text-accent-red hover:bg-accent-red/20 transition-colors" title="Remove">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-16 text-center text-gray-500">No devices connected yet.<br><span class="text-gray-600 text-sm">Add your first device to start tracking</span></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Device Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 stagger">
        <div class="glass-light rounded-2xl p-5">
            <p class="text-xs text-gray-500 mb-1">Total Devices</p>
            <p class="font-display text-3xl font-700 text-white">1</p>
        </div>
        <div class="glass-light rounded-2xl p-5">
            <p class="text-xs text-gray-500 mb-1">Online Now</p>
            <p class="font-display text-3xl font-700 gradient-text">1</p>
        </div>
        <div class="glass-light rounded-2xl p-5">
            <p class="text-xs text-gray-500 mb-1">Data Synced Today</p>
            <p class="font-display text-3xl font-700 text-white">2.4 <span class="text-lg text-gray-500">MB</span></p>
        </div>
    </div>
</div>

<!-- Add Device Modal -->
<div id="addDeviceModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="document.getElementById('addDeviceModal').classList.add('hidden')"></div>
    <div class="glass relative z-10 rounded-2xl p-8 w-full max-w-md shadow-2xl">
        <h2 class="font-display text-2xl font-700 text-white mb-2">Add New Device</h2>
        <p class="text-gray-500 text-sm mb-6">Connect your health monitoring device</p>

        <form method="POST" action="/device/add" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-secondary mb-2 tracking-wider uppercase">Device Name</label>
                <input type="text" name="device_name" placeholder="e.g. Synawatch Pro" class="input-field w-full px-4 py-3.5 rounded-xl text-sm" />
            </div>
            <div>
                <label class="block text-xs font-medium text-secondary mb-2 tracking-wider uppercase">Device ID / Serial</label>
                <input type="text" name="device_id" placeholder="SW-XXXX-XXXX" class="input-field w-full px-4 py-3.5 rounded-xl text-sm" />
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('addDeviceModal').classList.add('hidden')"
                    class="flex-1 py-3 rounded-xl text-gray-400 glass-light text-sm font-medium hover:text-white transition-colors">
                    Cancel
                </button>
                <button type="submit" class="flex-1 btn-primary py-3 rounded-xl text-white text-sm font-medium relative z-10">
                    Add Device
                </button>
            </div>
        </form>
    </div>
</div>
@endsection