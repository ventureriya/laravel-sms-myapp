<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactUs;

class InboxController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inboxMsgs = ContactUs::all();
        return view('backend.inbox.index', compact('inboxMsgs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Example code to store a message

        // $filepath = null;
        // if ($request->hasFile('attachment')) {
        //     $file = $request->file('attachment');
        //     $filepath = $file->store('attachments', 'public');
        // }

        // ContactUs::create([
        //     'name' => $request->input('name'),
        //     'email' => $request->input('email'),
        //     'subject' => $request->input('subject'),
        //     'message' => $request->input('message'),
        //     'attachment' => $filepath,
        // ]);

        // return redirect()->back()->with('success', 'Message sent successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // You can fill this later as needed
        // Example:
        // $message = ContactUs::findOrFail($id);
        // return view('backend.inbox.show', compact('message'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
