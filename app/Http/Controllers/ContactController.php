<?php

namespace App\Http\Controllers;
use App\Models\ContactMessage;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
  
    /**
     * Store a new contact message.
     */
    public function store(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:10|min:10',
            'message' => 'required|string|min:5',
        ]);

        if ($validator->fails()) {
            return redirect()->route('contact')
                ->withErrors($validator)
                ->withInput();
        }

        // Store the contact message
        $contactMessage = ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'status' => 'unread',
        ]);

        //  Mail::to('admin@example.com')->send(new ContactFormSubmitted($contactMessage));

         return redirect()->route('contact')
            ->with('success', 'Thank you for contacting us! We will get back to you soon.')
            ->with('form_submitted', true);
    }
}
