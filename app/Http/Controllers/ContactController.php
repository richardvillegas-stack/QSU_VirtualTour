<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Feedback;

class ContactController extends Controller
{
    // Display all contacts (SuperAdmin/Admin)
    public function index()
    {
        $contacts = Contact::all();
        $feedbackCount = Feedback::count();
        return view('superadmin.contact.index', compact('contacts', 'feedbackCount'));
    }

    // Show the form to create a new contact
    public function create()
    {
        $feedbackCount = Feedback::count();
        return view('superadmin.contact.create', compact('feedbackCount'));
    }

    // Store new contact info
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255|in:Facebook,Email,Mobile,Telephone,Location,Other',
            'value' => 'required|string|max:255',
        ]);

        Contact::create($validated);

        return redirect()->route('superadmin.contacts.index')
                         ->with('success', 'Contact added successfully. Changes are now live on the user contact page.');
    }

    // Show a single contact (SuperAdmin view)
    public function show($id)
    {
        $contact = Contact::findOrFail($id);
        $feedbackCount = Feedback::count();
        return view('superadmin.contact.show', compact('contact', 'feedbackCount'));
    }

    // Edit contact
    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        $feedbackCount = Feedback::count();
        return view('superadmin.contact.edit', compact('contact', 'feedbackCount'));
    }

    // Update contact info
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:255|in:Facebook,Email,Mobile,Telephone,Location,Other',
            'value' => 'required|string|max:255',
        ]);

        $contact = Contact::findOrFail($id);
        $contact->update($validated);

        return redirect()->route('superadmin.contacts.index')
                         ->with('success', 'Contact updated successfully. Changes are now live on the user contact page.');
    }

    // Delete contact
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('superadmin.contacts.index')
                         ->with('success', 'Contact deleted successfully. Changes are now live on the user contact page.');
    }

    // User dashboard view for contacts
    public function userIndex()
    {
        $contacts = Contact::all();
        
        return view('user.CabContact', compact('contacts'));
    }
}