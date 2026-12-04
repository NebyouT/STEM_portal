<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $conversations = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender', 'receiver'])
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(function ($msg) use ($user) {
                return $msg->sender_id === $user->id ? $msg->receiver_id : $msg->sender_id;
            });

        $otherUsers = User::whereIn('role', ['lecturer', 'admin'])
            ->where('id', '!=', $user->id)
            ->get();

        return view('student.messages.index', compact('conversations', 'otherUsers'));
    }

    public function show(int $userId)
    {
        $user = auth()->user();
        $otherUser = User::findOrFail($userId);

        // Mark messages as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', $user->id)
            ->where('read', false)
            ->update(['read' => true]);

        $messages = Message::where(function ($q) use ($user, $userId) {
            $q->where('sender_id', $user->id)->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($user, $userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $user->id);
        })->orderBy('created_at')->get();

        $conversations = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->get()
            ->groupBy(function ($msg) use ($user) {
                return $msg->sender_id === $user->id ? $msg->receiver_id : $msg->sender_id;
            });

        $otherUsers = User::whereIn('role', ['lecturer', 'admin'])
            ->where('id', '!=', $user->id)
            ->get();

        return view('student.messages.show', compact('messages', 'otherUser', 'conversations', 'otherUsers'));
    }

    public function send(Request $request, int $userId)
    {
        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $userId,
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Message sent!');
    }
}
