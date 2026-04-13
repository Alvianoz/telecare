@extends('layouts.authenticated')

@section('title', 'Call Doctor')

@section('page-content')
<div class="w-full min-h-[80vh] flex flex-col items-center justify-center  from-primary/5 to-accent-pink/10 py-10">
    <h1 class="font-display text-3xl font-700 text-white mb-8">Live Doctor <span class="gradient-text">Consultation</span></h1>
    <div class="w-full max-w-5xl flex gap-8">
        <!-- Sidebar: Chat History -->
        <aside class="w-80 bg-white/10 rounded-2xl p-5 flex flex-col gap-4 shadow-lg border border-white/10">
            <h2 class="font-display text-lg font-700 text-gray-200 mb-2">Chat History</h2>
            <div class="flex flex-col gap-3 overflow-y-auto max-h-96">
                <a href="#" class="flex items-center gap-3 p-3 rounded-xl bg-primary/10 hover:bg-primary/20 transition group">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="w-10 h-10 rounded-full object-cover border-2 border-primary/40" />
                    <div class="flex-1 min-w-0">
                        <p class="font-display font-600 text-white truncate">Dr. James Reeves</p>
                        <p class="text-xs text-gray-400 truncate">"Take paracetamol for fever."</p>
                    </div>
                    <span class="text-xs text-gray-400">Today</span>
                </a>
                <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-primary/10 transition group">
                    <img src="https://randomuser.me/api/portraits/women/65.jpg" class="w-10 h-10 rounded-full object-cover border-2 border-secondary/40" />
                    <div class="flex-1 min-w-0">
                        <p class="font-display font-600 text-white truncate">Dr. Amelia Hart</p>
                        <p class="text-xs text-gray-400 truncate">"Monitor your blood pressure."</p>
                    </div>
                    <span class="text-xs text-gray-400">Yesterday</span>
                </a>
                <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-primary/10 transition group">
                    <img src="https://randomuser.me/api/portraits/men/45.jpg" class="w-10 h-10 rounded-full object-cover border-2 border-accent-pink/40" />
                    <div class="flex-1 min-w-0">
                        <p class="font-display font-600 text-white truncate">Dr. Marcus Webb</p>
                        <p class="text-xs text-gray-400 truncate">"Continue your medication."</p>
                    </div>
                    <span class="text-xs text-gray-400">2 days ago</span>
                </a>
                <a href="#" class="flex items-center gap-3 p-3 rounded-xl hover:bg-primary/10 transition group">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-10 h-10 rounded-full object-cover border-2 border-accent-amber/40" />
                    <div class="flex-1 min-w-0">
                        <p class="font-display font-600 text-white truncate">Dr. Sofia Chen</p>
                        <p class="text-xs text-gray-400 truncate">"Schedule a follow-up visit."</p>
                    </div>
                    <span class="text-xs text-gray-400">3 days ago</span>
                </a>
            </div>
        </aside>
        <!-- Main Chat Area -->
        <div class="flex-1 flex flex-col gap-6">
            <div class="glass rounded-2xl p-6 flex flex-col gap-6 min-h-[32rem]">
                <!-- Status Bar -->
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></span>
                    <span class="text-sm text-green-400 font-medium">Doctor is online</span>
                    <span class="ml-auto text-xs text-gray-400">Session ID: #123456</span>
                </div>
                <!-- Chatbox -->
                <div class="flex flex-col h-96 bg-white/5 rounded-xl overflow-hidden border border-white/10">
                    <div class="flex-1 overflow-y-auto p-4 space-y-3" id="chat-messages">
                        <div class="flex gap-2 items-start">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Doctor" class="w-full h-full object-cover rounded-full" />
                            </div>
                            <div>
                                <div class="bg-primary/20 text-white rounded-xl px-4 py-2 text-sm mb-1">Hello, how can I help you today?</div>
                                <span class="text-xs text-gray-400">Dr. James Reeves • 09:00</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 border-t border-white/10 bg-white/5 flex items-center gap-2">
                        <input id="chatInput" type="text" class="input-field flex-1 rounded-xl text-sm" placeholder="Type your message..." />
                        <button id="sendBtn" class="btn-primary px-4 py-2 rounded-xl text-white text-sm font-medium">Send</button>
                    </div>
                </div>
                <!-- Call Controls -->
                <div class="flex items-center gap-4 justify-end">
                    <button class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl font-medium flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6.5 8.5l11 7m0-7l-11 7" />
                        </svg>
                        End Call
                    </button>
                    <button class="glass-light px-5 py-2 rounded-xl text-gray-400 hover:text-white font-medium flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A2 2 0 0021 6.382V5a2 2 0 00-2-2H5a2 2 0 00-2 2v1.382a2 2 0 001.447 1.904L9 10m6 0v4m0 0l-6 3m6-3l-6-3" />
                        </svg>
                        Share Files
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
