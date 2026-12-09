<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index() 
    {
        return view('contact');
    }

    public function store() 
    {
        $validated = request()->validate([
            'nom' => 'required|min:2',
            'email' => 'required|email|unique:users,email_address',
            'message' => 'required|min:10',
        ]);

        Contact::create($validated);

        return redirect('/contact')->with('status', 'Votre message a bien été envoyé !');
    }
}
