{{--
Shared form partial for both Create and Edit medicine modals.
Variables available:
$edit — bool, true when used inside edit modal (fields will be pre-filled via JS)
--}}

{{-- Name --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Name <span class="text-red-400">*</span></label>
    <input type="text" name="name" placeholder="e.g. Paracetamol 500mg" class="input-field w-full" required
        maxlength="255">
</div>

{{-- Type --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Type <span class="text-red-400">*</span></label>
    <select name="type" class="input-field w-full" required>
        <option value="" disabled selected>Select type…</option>
        @foreach(['Prescription', 'OTC', 'Vitamin', 'Supplement'] as $t)
            <option value="{{ $t }}">{{ $t }}</option>
        @endforeach
    </select>
</div>

{{-- Description --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Description</label>
    <textarea name="description" rows="3" placeholder="Short description…"
        class="input-field w-full resize-none"></textarea>
</div>

{{-- Price & Stock --}}
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs text-gray-400 mb-1.5 font-medium">Price (IDR) <span
                class="text-red-400">*</span></label>
        <input type="number" name="price" min="0" placeholder="45000" class="input-field w-full" required>
    </div>
    <div>
        <label class="block text-xs text-gray-400 mb-1.5 font-medium">Stock <span class="text-red-400">*</span></label>
        <input type="number" name="stock" min="0" placeholder="0" class="input-field w-full" required>
    </div>
</div>

{{-- Rating & Sales Count --}}
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-xs text-gray-400 mb-1.5 font-medium">Rating (0–5)</label>
        <input type="number" name="rating" min="0" max="5" step="0.01" placeholder="4.50" class="input-field w-full">
    </div>
    <div>
        <label class="block text-xs text-gray-400 mb-1.5 font-medium">Sales Count</label>
        <input type="number" name="sales_count" min="0" placeholder="0" class="input-field w-full">
    </div>
</div>

{{-- Tag --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Tag</label>
    <input type="text" name="tag" placeholder="e.g. Popular, New, Best Seller" class="input-field w-full"
        maxlength="50">
</div>

{{-- Image Upload --}}
<div>
    <label class="block text-xs text-gray-400 mb-1.5 font-medium">Product Image</label>
    <input type="file" name="image" accept="image/*" class="block w-full text-sm text-gray-400
                  file:mr-4 file:py-2 file:px-4
                  file:rounded-xl file:border-0
                  file:text-sm file:font-medium
                  file:bg-white/8 file:text-gray-300
                  hover:file:bg-white/12 file:transition-colors
                  file:cursor-pointer">
</div>

{{-- Requires Rx --}}
<div class="flex items-center gap-3 glass-light rounded-xl px-4 py-3">
    <input type="checkbox" name="requires_rx"
        id="{{ isset($edit) && $edit ? 'edit-requires_rx' : 'create-requires_rx' }}" value="1"
        class="w-4 h-4 rounded accent-secondary cursor-pointer">
    <label for="{{ isset($edit) && $edit ? 'edit-requires_rx' : 'create-requires_rx' }}"
        class="text-sm cursor-pointer select-none">
        Requires Prescription (Rx)
    </label>
</div>