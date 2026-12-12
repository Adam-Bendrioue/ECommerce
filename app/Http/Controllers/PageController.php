<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'name.required' => 'Indiquez votre nom.',
            'email.required' => 'Indiquez votre email.',
            'email.email' => 'Cet email n\'est pas valide.',
            'message.required' => 'Écrivez votre message.',
            'message.min' => 'Le message doit contenir au moins 10 caractères.',
        ]);
        $data['user_id'] = $request->user()?->id;
        ContactMessage::create($data);
        return back()->with('success', 'Votre message a été envoyé.');
    }
}
