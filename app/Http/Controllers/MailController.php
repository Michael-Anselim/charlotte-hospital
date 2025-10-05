<?php
namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;  // Better to use Facades\Mail

class MailController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string'
        ]);

        Mail::to('mikhailkimaro99@gmail.com')->send(new ContactFormMail($validated));

        // Add this return statement
        return back()->with('success', 'Your message has been sent successfully!');
    }

    public function show()
    {
        return view('pages.contact');
    }
}