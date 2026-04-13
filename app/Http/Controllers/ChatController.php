<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Display the chat interface and the list of available contacts.
     */
    public function index()
    {
        $user = Auth::user();

        // If user is a patient, they can chat with doctors.
        // If user is a doctor, they can chat with patients.
        // For simplicity, let's just fetch admins and doctors if patient, or patients if doctor.

        if ($user->isDoctor()) {
            $contactsQuery = User::where('role', User::ROLE_USER);
        } else {
            $contactsQuery = User::where('role', User::ROLE_DOCTOR);
        }

        // Fetch contacts and load their latest message with the current user
        $contacts = $contactsQuery->get()->map(function ($contact) use ($user) {
            $latestMessage = Message::where(function ($q) use ($user, $contact) {
                $q->where('sender_id', $user->id)->where('receiver_id', $contact->id);
            })->orWhere(function ($q) use ($user, $contact) {
                $q->where('sender_id', $contact->id)->where('receiver_id', $user->id);
            })->latest()->first();

            $contact->latest_message_at = $latestMessage ? $latestMessage->created_at : null;
            return $contact;
        })->sortByDesc('latest_message_at')->values();

        // We can pass the most recently messaged person as the default active chat, or null
        $activeContact = null;

        return view('pages.chat', compact('contacts', 'activeContact'));
    }

    /**
     * Fetch conversation with a specific user and display the chat window.
     */
    public function show(User $contact)
    {
        $user = Auth::user();

        // Determine contact list based on role
        if ($user->isDoctor()) {
            $contactsQuery = User::where('role', User::ROLE_USER);
        } else {
            $contactsQuery = User::where('role', User::ROLE_DOCTOR);
        }

        $contacts = $contactsQuery->get()->map(function ($c) use ($user) {
            $latestMessage = Message::where(function ($q) use ($user, $c) {
                $q->where('sender_id', $user->id)->where('receiver_id', $c->id);
            })->orWhere(function ($q) use ($user, $c) {
                $q->where('sender_id', $c->id)->where('receiver_id', $user->id);
            })->latest()->first();

            $c->latest_message_at = $latestMessage ? $latestMessage->created_at : null;
            return $c;
        })->sortByDesc('latest_message_at')->values();

        // Mark all messages from this contact as read
        Message::where('sender_id', $contact->id)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Fetch message history between Auth user and Contact
        $messages = Message::where(function ($query) use ($user, $contact) {
            $query->where('sender_id', $user->id)
                ->where('receiver_id', $contact->id);
        })
            ->orWhere(function ($query) use ($user, $contact) {
                $query->where('sender_id', $contact->id)
                    ->where('receiver_id', $user->id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $activeContact = $contact;

        return view('pages.chat', compact('contacts', 'activeContact', 'messages'));
    }

    /**
     * Store a new message in the database.
     */
    public function store(Request $request, User $contact)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $contact->id,
            'content' => $request->input('content'),
        ]);

        // If it's an AJAX request, return JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
            ]);
        }

        // Otherwise redirect back to the chat view
        return redirect()->route('chat.show', $contact->id);
    }
}
