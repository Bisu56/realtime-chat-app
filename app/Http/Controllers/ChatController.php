<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
   public function index()
    {
        $messages = Message::with('user')->latest()->take(50)->get()->reverse(); // Last 50 messages
        return view('chat', compact('messages'));
    }

    public function send(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $message = Message::create([
            'user_id' => Auth::id(),
            'message' => $request->message,
        ]);
    
        $message->load('user'); // Eager load the user relationship

        broadcast(new MessageSent($message)); // Broadcast to all

        return response()->json(['success' => true]);
    }
}
