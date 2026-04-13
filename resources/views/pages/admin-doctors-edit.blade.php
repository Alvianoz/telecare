@extends('layouts.authenticated')

@section('title', 'Edit Doctor')

@section('page-content')
<div class="max-w-2xl mx-auto">
    <h1 class="font-display text-2xl font-700 mb-6">Edit Doctor</h1>

    <form method="POST" action="{{ route('admin.doctors.update', $doctor->id) }}" class="glass p-4 rounded-xl">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-400 mb-1">Name</label>
            <input type="text" name="name" class="input-field w-full" value="{{ $doctor->name }}" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-400 mb-1">Specialization</label>
            <input type="text" name="specialization" class="input-field w-full" value="{{ $doctor->specialization }}" required>
        </div>
        <button type="submit" class="btn-primary px-4 py-2 text-white rounded-xl">Update Doctor</button>
        <a href="{{ route('admin.doctors.index') }}" class="btn-primary px-4 py-2 text-white rounded-xl ml-2">Cancel</a>
    </form>
</div>
@endsection
