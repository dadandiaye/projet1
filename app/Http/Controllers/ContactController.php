<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;


class ContactController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total' => Contact::count(),
            'clients' => Contact::where('type', 'Client')->count(),
            'vips' => Contact::where('type', 'VIP')->count(),
            'leads' => Contact::where('status', 'Lead')->count(),
        ];
        $recentContacts = Contact::latest()->take(5)->get();
        
        // VIPs to contact (not contacted in last 30 days or never contacted)
        $reminders = Contact::where('type', 'VIP')
            ->where(function($query) {
                $query->whereNull('last_contacted_at')
                      ->orWhere('last_contacted_at', '<', now()->subDays(30));
            })
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentContacts', 'reminders'));
    }

    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'type' => 'required|string',
            'status' => 'required|string',
            'preferred_brands' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        Contact::create($validated);

        return redirect()->route('contacts.index')->with('success', 'Contact ajouté avec succès.');
    }

    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email,' . $contact->id,
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'type' => 'required|string',
            'status' => 'required|string',
            'preferred_brands' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $contact->update($validated);

        return redirect()->route('contacts.index')->with('success', 'Contact mis à jour avec succès.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Contact supprimé.');
    }
}
