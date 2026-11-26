<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Affiche le formulaire de contact et les messages envoyés par l'utilisateur.
     */
    public function index()
    {
        $messages = Message::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('contact', compact('messages'));
    }

    /**
     * Enregistre un nouveau message de contact.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        Message::create([
            'user_id' => auth()->id(),
            'subject' => $validated['subject'],
            'body' => $validated['body'],
        ]);

        return redirect()->route('contact.index')
            ->with('status', 'Votre message a été envoyé. Je vous répondrai dès que possible.');
    }
}
