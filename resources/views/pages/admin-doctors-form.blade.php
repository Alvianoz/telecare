{{-- Shared form partial for Create and Edit doctor modals --}}

{{-- Avatar Upload with Preview --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Doctor Photo</label>
    <div class="flex items-center gap-4">
        <img id="{{ isset($edit) && $edit ? 'edit-avatar-preview' : 'create-avatar-preview' }}"
            src="https://ui-avatars.com/api/?name=Doctor&background=8B5CF6&color=fff" alt="Preview"
            class="w-14 h-14 rounded-full object-cover border-2 border-white/10 shrink-0">
        <div class="flex-1">
            <input type="file" name="avatar" accept="image/*"
                onchange="previewAvatar(this, '{{ isset($edit) && $edit ? 'edit' : 'create' }}')" class="block w-full text-sm text-gray-400
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-xl file:border-0
                          file:text-sm file:font-medium
                          file:bg-white/8 file:text-gray-300
                          hover:file:bg-white/12 file:transition-colors
                          file:cursor-pointer">
            <p class="text-xs text-gray-500 mt-1">JPG, PNG, WebP · Max 2MB</p>
        </div>
    </div>
</div>

{{-- Name --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Full Name <span class="text-red-400">*</span></label>
    <input type="text" name="name" placeholder="e.g. Dr. Andi Pratama" class="input-field w-full" required
        maxlength="255">
</div>

@if(!isset($edit) || !$edit)
    {{-- Email & Password (only on create) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs text-gray-400 mb-1.5 font-medium">Email Address <span
                    class="text-red-400">*</span></label>
            <input type="email" name="email" placeholder="doctor@telecare.app" class="input-field w-full" required>
        </div>
        <div>
            <label class="block text-xs text-gray-400 mb-1.5 font-medium">Password <span
                    class="text-red-400">*</span></label>
            <input type="password" name="password" placeholder="••••••••" class="input-field w-full" required minlength="6">
        </div>
    </div>
@endif

{{-- Medical Field --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Medical Field / Specialization <span
            class="text-red-400">*</span></label>
    <input type="text" name="medical_field" placeholder="e.g. Cardiologist, General Practitioner"
        class="input-field w-full" required maxlength="255">
</div>

{{-- Description --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Description</label>
    <textarea name="description" rows="3" placeholder="Short bio or notes…"
        class="input-field w-full resize-none"></textarea>
</div>

{{-- Fee & Experience --}}
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs text-gray-400 mb-1.5 font-medium">Consultation Fee (IDR)</label>
        <input type="number" name="consultation_fee" min="0" placeholder="75000" class="input-field w-full">
    </div>
    <div>
        <label class="block text-xs text-gray-400 mb-1.5 font-medium">Years of Experience</label>
        <input type="number" name="years_of_experience" min="0" placeholder="5" class="input-field w-full">
    </div>
</div>

{{-- Rating --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Rating (0–5)</label>
    <input type="number" name="rating" min="0" max="5" step="0.01" placeholder="4.80" class="input-field w-full">
</div>

{{-- Availability --}}
<div class="flex items-center gap-3 glass-light rounded-xl px-4 py-3">
    <input type="checkbox" name="is_available"
        id="{{ isset($edit) && $edit ? 'edit-is_available' : 'create-is_available' }}" value="1"
        class="w-4 h-4 rounded accent-secondary cursor-pointer">
    <label for="{{ isset($edit) && $edit ? 'edit-is_available' : 'create-is_available' }}"
        class="text-sm cursor-pointer select-none">
        Currently Available for Consultations
    </label>
</div>