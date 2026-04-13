@extends('layouts.authenticated')

@section('title', 'Admin — Doctor Management')

@section('page-content')

    {{-- Flash messages --}}
    @if(session('success'))
        <div id="flash-success"
            class="fixed top-6 right-6 z-[200] flex items-center gap-3 glass px-5 py-3 rounded-2xl border border-green-500/30 shadow-xl"
            style="min-width:280px">
            <svg class="w-5 h-5 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <p class="text-sm font-medium">{{ session('success') }}</p>
            <button onclick="document.getElementById('flash-success').remove()"
                class="ml-auto text-gray-400 hover:text-white">✕</button>
        </div>
        <script>setTimeout(() => { const el = document.getElementById('flash-success'); if (el) el.remove(); }, 4000)</script>
    @endif

    @if($errors->any())
        <div class="fixed top-6 right-6 z-[200] flex items-start gap-3 glass px-5 py-3 rounded-2xl border border-red-500/30 shadow-xl"
            style="min-width:280px">
            <svg class="w-5 h-5 text-red-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <ul class="text-sm space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-display text-3xl font-700 gradient-text mb-1">Doctor Management</h1>
            <p class="text-gray-400 text-sm">Admin · Full CRUD panel</p>
        </div>
        <button onclick="openCreateModal()"
            class="btn-primary flex items-center gap-2 px-5 py-2.5 text-white rounded-xl font-medium text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Doctor
        </button>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
        @php
            $statCards = [
                ['label' => 'Total Doctors', 'value' => $doctors->count(), 'color' => 'text-secondary'],
                ['label' => 'Available', 'value' => $doctors->where('is_available', true)->count(), 'color' => 'text-green-400'],
                ['label' => 'Unavailable', 'value' => $doctors->where('is_available', false)->count(), 'color' => 'text-red-400'],
            ];
        @endphp
        @foreach($statCards as $s)
            <div class="glass rounded-2xl p-4 flex items-center gap-3">
                <div>
                    <p class="text-xs text-gray-400">{{ $s['label'] }}</p>
                    <p class="font-display text-2xl font-700 {{ $s['color'] }}">{{ $s['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-white/5 text-gray-400 uppercase text-xs tracking-wider">
                    <th class="text-left px-5 py-4">Doctor</th>
                    <th class="text-left px-4 py-4 hidden md:table-cell">Field</th>
                    <th class="text-right px-4 py-4 hidden lg:table-cell">Fee</th>
                    <th class="text-center px-4 py-4 hidden lg:table-cell">Exp.</th>
                    <th class="text-center px-4 py-4 hidden md:table-cell">Rating</th>
                    <th class="text-center px-4 py-4 hidden sm:table-cell">Status</th>
                    <th class="text-center px-5 py-4">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($doctors as $doc)
                    <tr class="hover:bg-white/[0.03] transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $doc->avatar_url }}" alt="{{ $doc->name }}"
                                    class="w-9 h-9 rounded-full object-cover shrink-0">
                                <div>
                                    <p class="font-medium">{{ $doc->name }}</p>
                                    @if($doc->description)
                                        <p class="text-gray-500 text-xs mt-0.5 line-clamp-1 max-w-[180px]">{{ $doc->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell">
                            <span class="text-xs font-medium px-2.5 py-1 rounded-xl bg-purple-500/15 text-purple-300">
                                {{ $doc->medical_field }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-right hidden lg:table-cell font-mono text-xs">
                            Rp {{ number_format($doc->consultation_fee, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-4 text-center hidden lg:table-cell text-xs text-gray-300">
                            {{ $doc->years_of_experience }} yr
                        </td>
                        <td class="px-4 py-4 text-center hidden md:table-cell">
                            <span class="text-yellow-400 text-xs">⭐ {{ number_format($doc->rating, 1) }}</span>
                        </td>
                        <td class="px-4 py-4 text-center hidden sm:table-cell">
                            @if($doc->is_available)
                                <span class="text-xs px-2.5 py-1 rounded-xl bg-green-500/15 text-green-400">Available</span>
                            @else
                                <span class="text-xs px-2.5 py-1 rounded-xl bg-red-500/15 text-red-400">Unavailable</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <button
                                    onclick="openEditModal({{ $doc->id }}, {{ json_encode($doc->only(['name', 'medical_field', 'description', 'rating', 'years_of_experience', 'consultation_fee', 'is_available', 'avatar'])) }})"
                                    class="w-8 h-8 rounded-xl glass-light flex items-center justify-center text-blue-400 hover:text-blue-300 hover:bg-blue-500/10 transition-colors"
                                    title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button onclick="openDeleteModal({{ $doc->id }}, '{{ addslashes($doc->name) }}')"
                                    class="w-8 h-8 rounded-xl glass-light flex items-center justify-center text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors"
                                    title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3 text-gray-500">
                                <svg class="w-12 h-12 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <p class="text-sm font-medium">No doctors found</p>
                                <button onclick="openCreateModal()" class="text-secondary text-xs hover:underline">Add your
                                    first doctor</button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ══ MODALS ══ --}}
    <div id="modal-backdrop"
        class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4"
        onclick="closeModals(event)">

        {{-- CREATE --}}
        <div id="modal-create"
            class="hidden glass rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl border border-white/10"
            onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-6 py-5 border-b border-white/5">
                <h2 class="font-display text-xl font-700">Add New Doctor</h2>
                <button onclick="closeModals()"
                    class="w-8 h-8 rounded-lg glass-light flex items-center justify-center text-gray-400 hover:text-white transition-colors">✕</button>
            </div>
            <form method="POST" action="{{ route('admin.doctors.store') }}" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                @csrf
                @include('pages.admin-doctors-form')
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModals()"
                        class="px-4 py-2 glass-light rounded-xl text-sm text-gray-400 hover:text-white transition-colors">Cancel</button>
                    <button type="submit" class="btn-primary px-5 py-2 text-white rounded-xl text-sm font-medium">
                        <span class="relative z-10">Save Doctor</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- EDIT --}}
        <div id="modal-edit"
            class="hidden glass rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto shadow-2xl border border-white/10"
            onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-6 py-5 border-b border-white/5">
                <h2 class="font-display text-xl font-700">Edit Doctor</h2>
                <button onclick="closeModals()"
                    class="w-8 h-8 rounded-lg glass-light flex items-center justify-center text-gray-400 hover:text-white transition-colors">✕</button>
            </div>
            <form id="edit-form" method="POST" action="" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                @csrf
                @method('PUT')
                @include('pages.admin-doctors-form', ['edit' => true])
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModals()"
                        class="px-4 py-2 glass-light rounded-xl text-sm text-gray-400 hover:text-white transition-colors">Cancel</button>
                    <button type="submit" class="btn-primary px-5 py-2 text-white rounded-xl text-sm font-medium">
                        <span class="relative z-10">Update Doctor</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- DELETE --}}
        <div id="modal-delete" class="hidden glass rounded-2xl w-full max-w-sm shadow-2xl border border-red-500/20"
            onclick="event.stopPropagation()">
            <div class="px-6 py-6 text-center">
                <div
                    class="w-14 h-14 rounded-2xl bg-red-500/10 border border-red-500/20 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <h2 class="font-display text-xl font-700 mb-1">Delete Doctor?</h2>
                <p class="text-gray-400 text-sm mb-6">
                    Remove <span id="delete-name" class="text-white font-medium"></span>? This cannot be undone.
                </p>
                <form id="delete-form" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="flex gap-3">
                        <button type="button" onclick="closeModals()"
                            class="flex-1 py-2.5 glass-light rounded-xl text-sm text-gray-400 hover:text-white transition-colors">Cancel</button>
                        <button type="submit"
                            class="flex-1 py-2.5 bg-red-500/20 border border-red-500/30 text-red-300 hover:bg-red-500/30 rounded-xl text-sm font-medium transition-colors">
                            Yes, Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <style>
        .line-clamp-1 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        }

        .hover\:bg-blue-500\/10:hover {
            background: rgba(59, 130, 246, .1);
        }

        .hover\:bg-red-500\/10:hover {
            background: rgba(239, 68, 68, .1);
        }
    </style>

    <script>
        const backdrop = document.getElementById('modal-backdrop');
        const modalCreate = document.getElementById('modal-create');
        const modalEdit = document.getElementById('modal-edit');
        const modalDelete = document.getElementById('modal-delete');

        function showBackdrop() { backdrop.classList.remove('hidden'); backdrop.classList.add('flex'); }
        function hideAll() {
            backdrop.classList.add('hidden'); backdrop.classList.remove('flex');
            [modalCreate, modalEdit, modalDelete].forEach(m => m.classList.add('hidden'));
        }

        function previewAvatar(input, type) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(type + '-avatar-preview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openCreateModal() { 
            hideAll(); 
            document.getElementById('create-avatar-preview').src = "https://ui-avatars.com/api/?name=Doctor&background=8B5CF6&color=fff";
            showBackdrop(); 
            modalCreate.classList.remove('hidden'); 
        }

        function openEditModal(id, data) {
            hideAll();
            const form = document.getElementById('edit-form');
            form.action = `/admin/doctors/${id}`;
            const set = (name, value) => {
                const el = form.querySelector(`[name="${name}"]`);
                if (!el) return;
                if (el.type === 'checkbox') el.checked = !!value;
                else el.value = value ?? '';
            };
            set('name', data.name);
            set('medical_field', data.medical_field);
            set('description', data.description);
            set('rating', data.rating);
            set('years_of_experience', data.years_of_experience);
            set('consultation_fee', data.consultation_fee);
            set('is_available', data.is_available);

            const previewEl = document.getElementById('edit-avatar-preview');
            if (data.avatar) {
                 previewEl.src = '/storage/' + data.avatar;
            } else {
                 previewEl.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(data.name)}&background=8B5CF6&color=fff`;
            }

            showBackdrop(); modalEdit.classList.remove('hidden');
        }

        function openDeleteModal(id, name) {
            hideAll();
            document.getElementById('delete-name').textContent = name;
            document.getElementById('delete-form').action = `/admin/doctors/${id}`;
            showBackdrop(); modalDelete.classList.remove('hidden');
        }

        function closeModals(e) { if (e && e.target !== backdrop) return; hideAll(); }
        document.addEventListener('keydown', e => { if (e.key === 'Escape') hideAll(); });
    </script>
@endsection