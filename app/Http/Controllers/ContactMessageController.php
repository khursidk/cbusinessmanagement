<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactMessageController extends Controller
{
     public function index()
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->get();
        return view('admin.contact-messages.index', compact('messages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Not needed - contact messages come from contact form
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        // This would handle contact form submissions from frontend
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $message = ContactMessage::findOrFail($id);
        
        // Mark as read if currently unread
        if ($message->status === 'unread') {
            $message->update(['status' => 'read']);
        }
        
        return view('admin.contact-messages.show', compact('message'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $message = ContactMessage::findOrFail($id);
        $statuses = ['unread', 'read', 'contacted', 'follow_up', 'completed', 'spam', 'archived'];
        
        return view('admin.contact-messages.edit', compact('message', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:unread,read,contacted,follow_up,completed,spam,archived'
        ]);

        $message = ContactMessage::findOrFail($id);
        $message->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return redirect()->route('contact-messages.index')
            ->with('success', 'Message status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->delete();

        return redirect()->route('contact-messages.index')
            ->with('success', 'Message deleted successfully.');
    }

    /**
     * Quick update status via AJAX
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:unread,read,contacted,follow_up,completed,spam,archived'
        ]);

        $message = ContactMessage::findOrFail($id);
        $message->update([
            'status' => $request->status,
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'new_status' => $request->status
        ]);
    }
}
