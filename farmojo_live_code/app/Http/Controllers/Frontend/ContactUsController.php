<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class ContactUsController extends Controller
{
    public function index()
    {
        return view('frontend.contact-us');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|numeric|digits_between:10,15',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'g-recaptcha-response' => 'required',
        ]);

        $linkPattern = '/\b(?:https?:\/\/|www\.|[a-z0-9-]+\.[a-z]{2,})(?:\/\S*)?/i';

        if (preg_match($linkPattern, $request->subject) || preg_match($linkPattern, $request->message)) {
            // Pretend success but skip DB + Email
            return redirect()->route('contact.us')->with('success', 'Your message has been sent successfully!');
        }

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        if (!$response->json('success')) {
            return back()->withErrors(['captcha' => 'reCAPTCHA verification failed.'])->withInput();
        }

        $contact = Contact::create($request->only('name', 'email', 'phone', 'subject', 'message'));

        session([
            'contact_data' => $request->only('name', 'email', 'phone', 'subject', 'message')
        ]);

        Mail::to('support@farmojo.com')->send(new ContactFormMail($contact));

        return redirect()->route('contact.us')->with('success', 'Your message has been sent successfully!');
    }
}
