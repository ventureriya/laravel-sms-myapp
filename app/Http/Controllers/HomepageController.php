<?php

namespace App\Http\Controllers;

use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminContactNotification;

class HomepageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('frontend.home.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validate input (adjust rules as needed)
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'message'   => 'required|string',
            'attachment'=> 'nullable|file|max:10240' // max 10MB
        ]);

        // handle file upload if present
        $filepath = null;
        if ($request->hasFile('attachment')) {
            $filepath = $request->file('attachment')->store('attachments', 'public');
        }

        // prepare data and create model once
        $data = [
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'subject'    => $request->input('subject', null),
            'message'    => $validated['message'],
            'attachment' => $filepath,
        ];

        $contactUs = ContactUs::create($data);

        // optional: Mail::to('admin@example.com')->send(new AdminContactNotification($contactUs));

        return redirect()->route('home')->with('success', 'Message sent successfully.');
    }

    // ... other methods unchanged ...
    public function show(string $id) { }
    public function edit(string $id) { }
    public function update(Request $request, string $id) { }
    public function destroy(string $id) { }
}
