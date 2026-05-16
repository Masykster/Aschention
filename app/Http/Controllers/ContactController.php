<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Contact::class);

        $contacts = Contact::with(['company', 'owner'])
            ->when(!auth()->user()->hasPermissionTo('contacts.view_all'), fn($q) => $q->where('owner_id', auth()->id()))
            ->when($request->search, fn($q) => $q->where(fn($q) =>
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
            ))
            ->when($request->stage, fn($q) => $q->where('lifecycle_stage', $request->stage))
            ->when($request->owner_id, fn($q) => $q->where('owner_id', $request->owner_id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Contacts/Index', [
            'contacts' => $contacts,
            'filters' => $request->only(['search', 'stage', 'owner_id']),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Contact::class);

        return Inertia::render('Contacts/Create', [
            'companies' => Company::select('id', 'name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Contact::class);

        $data = $request->validate([
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'nullable|string|max:255',
            'email'           => 'nullable|email|max:255',
            'phone'           => 'nullable|string|max:50',
            'mobile'          => 'nullable|string|max:50',
            'job_title'       => 'nullable|string|max:255',
            'company_id'      => 'nullable|exists:companies,id',
            'lifecycle_stage' => 'nullable|string',
            'source'          => 'nullable|string|max:255',
            'country'         => 'nullable|string|max:255',
            'city'            => 'nullable|string|max:255',
            'address'         => 'nullable|string',
            'website'         => 'nullable|url|max:255',
        ]);

        $contact = Contact::create($data + ['owner_id' => auth()->id()]);

        return redirect()->route('app.contacts.show', $contact)->with('success', 'Contact created.');
    }

    public function show(Contact $contact)
    {
        $this->authorize('view', $contact);

        $contact->load(['company', 'owner', 'activities.owner', 'deals.stage']);

        return Inertia::render('Contacts/Show', [
            'contact' => $contact,
            'companies' => Company::select('id', 'name')->get(),
        ]);
    }

    public function edit(Contact $contact)
    {
        $this->authorize('update', $contact);

        return Inertia::render('Contacts/Edit', [
            'contact' => $contact,
            'companies' => Company::select('id', 'name')->get(),
        ]);
    }

    public function update(Request $request, Contact $contact)
    {
        $this->authorize('update', $contact);

        $data = $request->validate([
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'nullable|string|max:255',
            'email'           => 'nullable|email|max:255',
            'phone'           => 'nullable|string|max:50',
            'mobile'          => 'nullable|string|max:50',
            'job_title'       => 'nullable|string|max:255',
            'company_id'      => 'nullable|exists:companies,id',
            'lifecycle_stage' => 'nullable|string',
            'source'          => 'nullable|string|max:255',
            'country'         => 'nullable|string|max:255',
            'city'            => 'nullable|string|max:255',
            'address'         => 'nullable|string',
            'website'         => 'nullable|url|max:255',
        ]);

        $contact->update($data);

        return back()->with('success', 'Contact updated.');
    }

    public function destroy(Contact $contact)
    {
        $this->authorize('delete', $contact);

        $contact->delete();
        return redirect()->route('app.contacts.index')->with('success', 'Contact deleted.');
    }
}
