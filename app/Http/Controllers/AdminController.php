<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Product;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Tableau de bord administrateur : statistiques globales.
     */
    public function dashboard()
    {
        $stats = [
            'products' => Product::count(),
            'users' => User::count(),
            'messages' => Message::count(),
            'unread' => Message::where('is_read', false)->count(),
        ];

        $recentProducts = Product::latest()->take(5)->get();
        $recentMessages = Message::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProducts', 'recentMessages'));
    }

    /**
     * Affiche tous les messages reçus (admin).
     */
    public function messages()
    {
        $messages = Message::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.messages.index', compact('messages'));
    }

    /**
     * Affiche un message en détail et le marque comme lu.
     */
    public function showMessage(Message $message)
    {
        if (!$message->is_read) {
            $message->markAsRead();
        }

        return view('admin.messages.show', compact('message'));
    }

    /**
     * Supprime un message.
     */
    public function destroyMessage(Message $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('status', 'Message supprimé.');
    }
}
