@extends('layouts.authenticated')

@section('title', 'Messages')

@section('page-content')
    <div class="h-[calc(100vh-8rem)] min-h-[500px] flex gap-4 scroll-fade">

        <!-- ── Sidebar: Contacts List ── -->
        <div
            class="w-full md:w-80 flex flex-col glass rounded-2xl overflow-hidden {{ $activeContact ? 'hidden md:flex' : 'flex' }}">

            <!-- Header -->
            <div class="p-5 border-b border-white/5 flex-shrink-0">
                <h2 class="font-display text-xl font-700 text-white mb-4">Messages</h2>
                <div class="relative">
                    <input type="text" placeholder="Search..."
                        class="input-field w-full pl-10 pr-4 py-2.5 rounded-xl text-sm" />
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>

            <!-- Contact List -->
            <div class="overflow-y-auto flex-1 p-3 space-y-1 custom-scrollbar">
                @forelse($contacts as $contact)
                    @php
                        $isActive = $activeContact && $activeContact->id === $contact->id;
                    @endphp
                    <a href="{{ route('chat.show', $contact->id) }}"
                        class="flex items-center gap-3 p-3 rounded-xl transition-colors
                                                                                                                                                  {{ $isActive ? 'bg-white/10' : 'hover:bg-white/5' }}">
                        <div class="relative">
                            <img src="{{ $contact->avatar_url }}" alt="{{ $contact->name }}"
                                class="w-10 h-10 rounded-full object-cover shrink-0">
                            <!-- Active indicator (mock) -->
                            <span
                                class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-[#1E1E2E] rounded-full"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-0.5">
                                <h3 class="font-medium text-white text-sm truncate">{{ $contact->name }}</h3>
                            </div>
                            <p class="text-xs text-gray-400 truncate">Tap to chat</p>
                        </div>
                    </a>
                @empty
                    <div class="p-4 text-center text-gray-500 text-sm">No contacts available.</div>
                @endforelse
            </div>
        </div>

        <!-- ── Main Chat Area ── -->
        <div
            class="flex-1 glass rounded-2xl flex flex-col overflow-hidden relative {{ !$activeContact ? 'hidden md:flex' : 'flex' }}">

            @if($activeContact)
                <!-- Chat Header -->
                <div class="p-4 border-b border-white/5 flex items-center gap-4 flex-shrink-0 bg-white/5 backdrop-blur-md">
                    <a href="{{ route('chat.index') }}" class="md:hidden p-2 -ml-2 text-gray-400 hover:text-white rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <img src="{{ $activeContact->avatar_url }}" alt="{{ $activeContact->name }}"
                        class="w-10 h-10 rounded-full object-cover border border-white/10 shadow-sm">
                    <div>
                        <h3 class="font-display font-600 text-white">{{ $activeContact->name }}</h3>
                        <p class="text-xs text-green-500 font-medium flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span> Online
                        </p>
                    </div>
                </div>

                <!-- Messages Stream -->
                <div id="chat-messages" class="flex-1 overflow-y-auto p-5 space-y-4 custom-scrollbar flex flex-col">
                    @php /** @var \App\Models\Message $message */ @endphp
                    @forelse($messages ?? [] as $message)
                        @if($message->sender_id === auth()->id())
                            <!-- Outgoing Message -->
                            <div class="flex justify-end gap-3 max-w-[85%] self-end">
                                <div class="flex flex-col items-end">
                                    <div class="bg-gradient-to-br from-primary to-secondary px-4 py-2.5 rounded-2xl rounded-tr-sm shadow-sm"
                                        style="color: #ffffff;">
                                        <p class="text-sm leading-relaxed">{{ $message->content }}</p>
                                    </div>
                                    <span class="text-[10px] text-gray-500 mt-1">{{ $message->created_at->format('H:i') }}</span>
                                </div>
                            </div>
                        @else
                            <!-- Incoming Message -->
                            <div class="flex justify-start gap-3 max-w-[85%] self-start">
                                <img src="{{ $activeContact->avatar_url }}" alt="Avatar"
                                    class="w-8 h-8 rounded-full object-cover mt-1 shrink-0">
                                <div class="flex flex-col items-start">
                                    <div
                                        class="glass-light text-white px-4 py-2.5 rounded-2xl rounded-tl-sm border border-white/5 shadow-sm">
                                        <p class="text-sm leading-relaxed">{{ $message->content }}</p>
                                    </div>
                                    <span class="text-[10px] text-gray-500 mt-1">{{ $message->created_at->format('H:i') }}</span>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="flex-1 flex flex-col items-center justify-center text-center pb-10">
                            <div class="w-16 h-16 rounded-full glass-light flex items-center justify-center mb-4 text-secondary">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </div>
                            <h4 class="font-medium text-white">No messages yet</h4>
                            <p class="text-sm text-gray-500 mt-1">Send a message to start the conversation.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Chat Input form -->
                <div class="p-4 border-t border-white/5 bg-white/[0.02]">
                    <form id="chat-form" onsubmit="sendMessage(event)" class="flex gap-2">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="button"
                            class="p-3 glass-light rounded-xl text-gray-400 hover:text-white transition-colors shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                            </svg>
                        </button>
                        <input type="text" id="chat-input" name="content" autocomplete="off" placeholder="Type a message..."
                            required class="flex-1 input-field rounded-xl px-4 text-sm focus:ring-0">
                        <button type="submit" id="chat-submit"
                            class="p-3 btn-primary rounded-xl text-white transition-shadow hover:shadow-lg shadow-primary/30 shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                style="transform: rotate(90deg)">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </button>
                    </form>
                </div>

                <script>
                    const chatMessages = document.getElementById('chat-messages');

                    // Auto-scroll to bottom on load
                    function scrollToBottom() {
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                    }
                    scrollToBottom();

                    // Handle sending messages via AJAX to prevent full page reload
                    async function sendMessage(e) {
                        e.preventDefault();
                        const input = document.getElementById('chat-input');
                        const content = input.value.trim();
                        if (!content) return;

                        const token = document.querySelector('input[name="_token"]').value;
                        const submitBtn = document.getElementById('chat-submit');

                        // Simple optimistic UI: We can append the message immediately, 
                        // but for simplicity here we just wait for the request and reload or append securely.

                        submitBtn.disabled = true;
                        submitBtn.style.opacity = '0.5';

                        try {
                            const response = await fetch("{{ route('chat.store', $activeContact->id) }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": token,
                                    "Accept": "application/json"
                                },
                                body: JSON.stringify({ content: content })
                            });

                            if (response.ok) {
                                input.value = '';
                                // To keep it simple, reload to see the message. In a complex SPA we'd append the DOM node.
                                window.location.reload();
                            } else {
                                console.error("Failed to send message");
                            }
                        } catch (error) {
                            console.error(error);
                        } finally {
                            submitBtn.disabled = false;
                            submitBtn.style.opacity = '1';
                        }
                    }
                </script>
            @else
                <!-- Empty State (No contact selected) -->
                <div class="flex-1 flex flex-col items-center justify-center p-8 text-center text-gray-500">
                    <div
                        class="w-20 h-20 rounded-2xl glass-light flex items-center justify-center mb-6 shadow-inner text-gray-400">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                        </svg>
                    </div>
                    <h3 class="font-display text-xl font-600 text-white mb-2">Your Messages</h3>
                    <p class="text-sm max-w-sm text-gray-500">Select a conversation from the sidebar to view chat history and
                        send messages.
                    </p>
                </div>
            @endif
        </div>
    </div>

    <style>
        /* Custom thin scrollbar for chat areas to match theme */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
@endsection