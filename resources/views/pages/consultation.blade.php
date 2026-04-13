@extends('layouts.authenticated')

@section('title', 'Consultation')

@section('page-content')
    <div class="space-y-8 scroll-fade">

        <h1 class="font-display text-3xl font-700 text-white">Doctor <span class="gradient-text">Consultation</span></h1>

        <!-- Recent Doctors -->
        <section>
            <h2 class="font-display text-lg font-600 text-gray-300 mb-4">Recent Consultations</h2>
            <div class="flex gap-4 overflow-x-auto pb-2 stagger" style="-webkit-overflow-scrolling: touch;">
                @forelse($recentDoctors as $doc)
                    <div class="glass rounded-2xl p-5 flex-shrink-0 w-64 card-hover group cursor-pointer">
                        <div class="flex items-center gap-3 mb-4">
                            <div
                                class="w-14 h-14 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center flex-shrink-0 overflow-hidden">
                                <img src="{{ $doc->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($doc->name) }}"
                                    alt="Doctor profile" class="w-full h-full object-cover" />
                            </div>
                            <div>
                                <p class="font-display font-600 text-white text-sm">{{ $doc->name }}</p>
                                <p class="text-secondary text-xs">{{ $doc->medical_field }}</p>
                            </div>
                        </div>
                        <p class="text-gray-500 text-xs mb-4">{{ $doc->description }}</p>
                        @if($doc->user_id)
                            <a href="{{ route('chat.show', $doc->user_id) }}"
                                class="btn-primary w-full py-2 rounded-xl text-white text-sm font-medium relative z-10 group-hover:shadow-lg transition-shadow text-center block">
                                Message
                            </a>
                        @else
                            <a href="#"
                                class="glass-light w-full py-2 rounded-xl text-gray-400 text-sm font-medium relative z-10 text-center block cursor-not-allowed">
                                Unavailable
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="text-gray-400">No recent consultations found.</div>
                @endforelse
            </div>
        </section>

        <!-- Advanced Search -->
        <section>
            <h2 class="font-display text-lg font-600 text-gray-300 mb-4">Advanced Search</h2>

            <!-- Search Bar -->
            <div class="relative mb-4">
                <input type="text" placeholder="Search doctors by name, field, or condition..."
                    class="input-field w-full pl-12 pr-4 py-3.5 rounded-xl text-sm" />
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <!-- Filters -->
            <div class="flex items-center gap-3 mb-6 flex-wrap">
                <select class="input-field px-4 py-2.5 rounded-xl text-sm appearance-none cursor-pointer">
                    <option>All Medical Fields</option>
                    <option>Cardiologist</option>
                    <option>Psychiatrist</option>
                    <option>Neurologist</option>
                    <option>General Practice</option>
                    <option>Dermatologist</option>
                </select>
                <select class="input-field px-4 py-2.5 rounded-xl text-sm appearance-none cursor-pointer">
                    <option>Sort By: Rating</option>
                    <option>Sort By: Experience</option>
                    <option>Sort By: Availability</option>
                    <option>Sort By: Price</option>
                </select>
                <button
                    class="glass-light px-4 py-2.5 rounded-xl text-sm text-gray-400 hover:text-white transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    More Filters
                </button>
            </div>

            <!-- Doctor Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 stagger">
                @forelse($doctors as $doc)
                    <div class="glass rounded-2xl p-5 card-hover group cursor-pointer">
                        <div class="flex gap-4">
                            <div
                                class="w-16 h-16 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center flex-shrink-0 overflow-hidden">
                                <img src="{{ $doc->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($doc->name) }}"
                                    alt="Doctor profile" class="w-full h-full object-cover" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="font-display font-600 text-white">{{ $doc->name }}</p>
                                        <p class="text-secondary text-xs mt-0.5">{{ $doc->medical_field }}</p>
                                    </div>
                                    <div class="flex items-center gap-1 flex-shrink-0">
                                        <svg class="w-3.5 h-3.5 text-accent-amber" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <span class="text-xs text-gray-400">{{ $doc->rating }}</span>
                                    </div>
                                </div>
                                <p class="text-gray-500 text-xs mt-2 leading-relaxed">{{ $doc->description }}</p>
                                <div class="flex items-center justify-between mt-3">
                                    <span
                                        class="flex items-center gap-1 text-xs {{ $doc->is_available ? 'text-green-400' : 'text-gray-500' }}">
                                        <span
                                            class="w-1.5 h-1.5 rounded-full {{ $doc->is_available ? 'bg-green-400' : 'bg-gray-500' }}"></span>
                                        {{ $doc->is_available ? 'Available Now' : 'Busy' }}
                                    </span>
                                    @if($doc->user_id)
                                        <a href="{{ route('chat.show', $doc->user_id) }}"
                                            class="btn-primary text-white text-xs px-4 py-2 rounded-lg relative z-10 text-center block">
                                            Message
                                        </a>
                                    @else
                                        <span
                                            class="glass-light text-gray-500 text-xs px-4 py-2 rounded-lg relative z-10 text-center block cursor-not-allowed">
                                            Unavailable
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-gray-400">No doctors found.</div>
                @endforelse
            </div>
        </section>
    </div>
@endsection