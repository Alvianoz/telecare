@extends('layouts.authenticated')

@section('title', 'Admin — Medicine Management')

@section('page-content')
    {{-- ─────────────────────────────────────────────────────────────────────────
    Flash messages
    ──────────────────────────────────────────────────────────────────────────── --}}
    @if(session('success'))
        <div id="flash-success"
            class="fixed top-6 right-6 z-[200] flex items-center gap-3 glass px-5 py-3 rounded-2xl border border-green-500/30 shadow-xl animate-slide-in"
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
        <div class="fixed top-6 right-6 z-[200] flex items-center gap-3 glass px-5 py-3 rounded-2xl border border-red-500/30 shadow-xl"
            style="min-width:280px">
            <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <ul class="text-sm">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- ─────────────────────────────────────────────────────────────────────────
    Page Header
    ──────────────────────────────────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-display text-3xl font-700 gradient-text mb-1">Medicine Management</h1>
            <p class="text-gray-400 text-sm">Admin · Full CRUD panel</p>
        </div>
        <button onclick="openCreateModal()"
            class="btn-primary flex items-center gap-2 px-5 py-2.5 text-white rounded-xl font-medium text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Medicine
        </button>
    </div>

    {{-- ─────────────────────────────────────────────────────────────────────────
    Stats Bar
    ──────────────────────────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        @php
            $statCards = [
                ['label' => 'Total Medicines', 'value' => $stats['total'], 'color' => 'text-secondary', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['label' => 'In Stock', 'value' => $stats['in_stock'], 'color' => 'text-green-400', 'icon' => 'M5 13l4 4L19 7'],
                ['label' => 'Low Stock (≤10)', 'value' => $stats['low_stock'], 'color' => 'text-yellow-400', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                ['label' => 'Out of Stock', 'value' => $stats['out_stock'], 'color' => 'text-red-400', 'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        @foreach($statCards as $s)
            <div class="glass rounded-2xl p-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl glass-light flex items-center justify-center {{ $s['color'] }} shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s['icon'] }}" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-400">{{ $s['label'] }}</p>
                    <p class="font-display text-2xl font-700 {{ $s['color'] }}">{{ $s['value'] }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ─────────────────────────────────────────────────────────────────────────
    Search / Filter Bar
    ──────────────────────────────────────────────────────────────────────────── --}}
    <form method="GET" action="{{ route('admin.medicines.index') }}"
        class="glass rounded-2xl p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name…"
            class="input-field flex-1">
        <select name="type" class="input-field sm:w-44">
            <option value="">All Types</option>
            @foreach(['Prescription', 'OTC', 'Vitamin', 'Supplement'] as $t)
                <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary px-5 py-2.5 text-white rounded-xl text-sm font-medium">Search</button>
        @if(request('search') || request('type'))
            <a href="{{ route('admin.medicines.index') }}"
                class="px-4 py-2.5 glass-light rounded-xl text-sm font-medium text-gray-400 hover:text-white transition-colors text-center">
                Clear
            </a>
        @endif
    </form>

    {{-- ─────────────────────────────────────────────────────────────────────────
    Table
    ──────────────────────────────────────────────────────────────────────────── --}}
    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-white/5 text-gray-400 uppercase text-xs tracking-wider">
                    <th class="text-left px-5 py-4">Medicine</th>
                    <th class="text-left px-4 py-4 hidden md:table-cell">Type</th>
                    <th class="text-right px-4 py-4 hidden sm:table-cell">Price</th>
                    <th class="text-right px-4 py-4 hidden lg:table-cell">Stock</th>
                    <th class="text-center px-4 py-4 hidden lg:table-cell">Rating</th>
                    <th class="text-center px-4 py-4 hidden xl:table-cell">Tag</th>
                    <th class="text-center px-4 py-4 hidden xl:table-cell">Rx</th>
                    <th class="text-center px-5 py-4">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($medicines as $med)
                    <tr class="hover:bg-white/3 transition-colors">
                        {{-- Name + description --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($med->image)
                                    <img src="{{ asset('storage/' . $med->image) }}" alt="{{ $med->name }}"
                                        class="w-9 h-9 rounded-lg object-cover shrink-0">
                                @else
                                    <div
                                        class="w-9 h-9 rounded-lg glass-light flex items-center justify-center text-gray-500 shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-medium">{{ $med->name }}</p>
                                    @if($med->description)
                                        <p class="text-gray-500 text-xs mt-0.5 line-clamp-1 max-w-[200px]">{{ $med->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        {{-- Type --}}
                        <td class="px-4 py-4 hidden md:table-cell">
                            @php
                                $typeColors = [
                                    'Prescription' => 'bg-purple-500/15 text-purple-300',
                                    'OTC' => 'bg-blue-500/15 text-blue-300',
                                    'Vitamin' => 'bg-green-500/15 text-green-300',
                                    'Supplement' => 'bg-yellow-500/15 text-yellow-300',
                                ];
                            @endphp
                            <span
                                class="text-xs font-medium px-2.5 py-1 rounded-xl {{ $typeColors[$med->type] ?? 'bg-gray-500/15 text-gray-300' }}">
                                {{ $med->type }}
                            </span>
                        </td>
                        {{-- Price --}}
                        <td class="px-4 py-4 text-right hidden sm:table-cell font-mono text-xs">
                            Rp {{ number_format($med->price, 0, ',', '.') }}
                        </td>
                        {{-- Stock --}}
                        <td class="px-4 py-4 text-right hidden lg:table-cell">
                            <span
                                class="font-mono text-xs {{ $med->stock === 0 ? 'text-red-400' : ($med->stock <= 10 ? 'text-yellow-400' : 'text-green-400') }}">
                                {{ $med->stock }}
                            </span>
                        </td>
                        {{-- Rating --}}
                        <td class="px-4 py-4 text-center hidden lg:table-cell">
                            <span class="text-yellow-400 text-xs font-medium">⭐ {{ number_format($med->rating, 1) }}</span>
                        </td>
                        {{-- Tag --}}
                        <td class="px-4 py-4 text-center hidden xl:table-cell">
                            @if($med->tag)
                                <span class="text-xs px-2 py-0.5 rounded-lg glass-light text-gray-300">{{ $med->tag }}</span>
                            @else
                                <span class="text-gray-600">—</span>
                            @endif
                        </td>
                        {{-- Rx --}}
                        <td class="px-4 py-4 text-center hidden xl:table-cell">
                            @if($med->requires_rx)
                                <span class="text-red-400 text-xs font-bold">Rx</span>
                            @else
                                <span class="text-gray-600 text-xs">No</span>
                            @endif
                        </td>
                        {{-- Actions --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Edit --}}
                                <button
                                    onclick="openEditModal({{ $med->id }}, {{ json_encode($med->only(['name', 'type', 'description', 'price', 'stock', 'rating', 'sales_count', 'requires_rx', 'tag'])) }})"
                                    class="w-8 h-8 rounded-xl glass-light flex items-center justify-center text-blue-400 hover:text-blue-300 hover:bg-blue-500/10 transition-colors"
                                    title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                {{-- Delete --}}
                                <button onclick="openDeleteModal({{ $med->id }}, '{{ addslashes($med->name) }}')"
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
                        <td colspan="8" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3 text-gray-500">
                                <svg class="w-12 h-12 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                </svg>
                                <p class="text-sm font-medium">No medicines found</p>
                                <button onclick="openCreateModal()" class="text-secondary text-xs hover:underline">Add your
                                    first medicine</button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if($medicines->hasPages())
            <div class="px-5 py-4 border-t border-white/5">
                {{ $medicines->links() }}
            </div>
        @endif
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════════
    MODALS
    All wrapped in a single overlay backdrop
    ══════════════════════════════════════════════════════════════════════════ --}}

    {{-- ─── Shared Backdrop ───────────────────────────────────────────────────── --}}
    <div id="modal-backdrop"
        class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm hidden flex items-center justify-center p-4"
        onclick="closeModals(event)">

        {{-- ─── CREATE Modal ─────────────────────────────────────────────────── --}}
        <div id="modal-create"
            class="hidden glass rounded-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto shadow-2xl border border-white/10"
            onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-6 py-5 border-b border-white/5">
                <h2 class="font-display text-xl font-700">Add New Medicine</h2>
                <button onclick="closeModals()"
                    class="w-8 h-8 rounded-lg glass-light flex items-center justify-center text-gray-400 hover:text-white transition-colors">✕</button>
            </div>
            <form method="POST" action="{{ route('admin.medicines.store') }}" enctype="multipart/form-data"
                class="px-6 py-5 space-y-4">
                @csrf
                @include('pages.admin-medicines-form')
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModals()"
                        class="px-4 py-2 glass-light rounded-xl text-sm text-gray-400 hover:text-white transition-colors">Cancel</button>
                    <button type="submit" class="btn-primary px-5 py-2 text-white rounded-xl text-sm font-medium">
                        <span class="relative z-10">Save Medicine</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- ─── EDIT Modal ───────────────────────────────────────────────────── --}}
        <div id="modal-edit"
            class="hidden glass rounded-2xl w-full max-w-xl max-h-[90vh] overflow-y-auto shadow-2xl border border-white/10"
            onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-6 py-5 border-b border-white/5">
                <h2 class="font-display text-xl font-700">Edit Medicine</h2>
                <button onclick="closeModals()"
                    class="w-8 h-8 rounded-lg glass-light flex items-center justify-center text-gray-400 hover:text-white transition-colors">✕</button>
            </div>
            <form id="edit-form" method="POST" action="" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                @csrf
                @method('PUT')
                @include('pages.admin-medicines-form', ['edit' => true])
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModals()"
                        class="px-4 py-2 glass-light rounded-xl text-sm text-gray-400 hover:text-white transition-colors">Cancel</button>
                    <button type="submit" class="btn-primary px-5 py-2 text-white rounded-xl text-sm font-medium">
                        <span class="relative z-10">Update Medicine</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- ─── DELETE Confirm Modal ─────────────────────────────────────────── --}}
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
                <h2 class="font-display text-xl font-700 mb-1">Delete Medicine?</h2>
                <p class="text-gray-400 text-sm mb-6">
                    Are you sure you want to delete <span id="delete-name" class="text-white font-medium"></span>?
                    This action cannot be undone.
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

    </div>{{-- /backdrop --}}

    {{-- ─────────────────────────────────────────────────────────────────────────
    Styles
    ──────────────────────────────────────────────────────────────────────────── --}}
    <style>
        @keyframes slide-in {
            from {
                opacity: 0;
                transform: translateX(1rem);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-slide-in {
            animation: slide-in .3s ease both;
        }

        .line-clamp-1 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
        }

        .hover\:bg-white\/3:hover {
            background: rgba(255, 255, 255, .03);
        }

        .hover\:bg-blue-500\/10:hover {
            background: rgba(59, 130, 246, .1);
        }

        .hover\:bg-red-500\/10:hover {
            background: rgba(239, 68, 68, .1);
        }
    </style>

    {{-- ─────────────────────────────────────────────────────────────────────────
    Script
    ──────────────────────────────────────────────────────────────────────────── --}}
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

        function openCreateModal() {
            hideAll();
            // reset create form
            document.getElementById('create-form-inner')?.reset?.();
            showBackdrop();
            modalCreate.classList.remove('hidden');
        }

        function openEditModal(id, data) {
            hideAll();
            const form = document.getElementById('edit-form');
            form.action = `/admin/medicines/${id}`;

            // Populate fields
            const set = (name, value) => {
                const el = form.querySelector(`[name="${name}"]`);
                if (!el) return;
                if (el.type === 'checkbox') el.checked = !!value;
                else el.value = value ?? '';
            };
            set('name', data.name);
            set('type', data.type);
            set('description', data.description);
            set('price', data.price);
            set('stock', data.stock);
            set('rating', data.rating);
            set('sales_count', data.sales_count);
            set('requires_rx', data.requires_rx);
            set('tag', data.tag);

            showBackdrop();
            modalEdit.classList.remove('hidden');
        }

        function openDeleteModal(id, name) {
            hideAll();
            document.getElementById('delete-name').textContent = name;
            document.getElementById('delete-form').action = `/admin/medicines/${id}`;
            showBackdrop();
            modalDelete.classList.remove('hidden');
        }

        function closeModals(e) {
            // Only close when clicking the backdrop itself, not its children
            if (e && e.target !== backdrop) return;
            hideAll();
        }

        // Close on Escape key
        document.addEventListener('keydown', e => { if (e.key === 'Escape') hideAll(); });
    </script>
@endsection