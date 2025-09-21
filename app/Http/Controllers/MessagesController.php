<?php

namespace App\Http\Controllers;

use App\Jobs\SendMessage;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessagesController extends Controller
{
    public function index()
    {
        $user = User::where('id', auth()->id())->first();

        return view('messages.index', compact('user'));
    }

    public function messages()
    {
        $messages = Message::with('user')->get()->append('time');
        return response()->json($messages);
    }

    public function message(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:255',
            'user_id' => 'required|integer',
        ]);

        $message = Message::create($validated);

        SendMessage::dispatch($message);

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);

    }

}
