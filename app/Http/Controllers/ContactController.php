<?php

namespace App\Http\Controllers;

use App\Mail\ContactGmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required'
        ]);

        $data = [
            'title' => 'Pesan baru dari contact form',
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message
        ];

        Mail::to('taupikalmuzaki404@gmail.com')->send(new ContactGmail($data));

        return back()->with('success', 'Pesan berhasil dikirim');
    }
}
