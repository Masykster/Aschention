<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use App\Models\Company;
use App\Models\User;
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
            'owners' => User::select('id', 'name')->get(),
        ]);
    }

    public function create()
    {
        $this->authorize('create', Contact::class);

        return Inertia::render('Contacts/Create', [
            'companies' => Company::select('id', 'name')->get(),
        ]);
    }

    public function store(StoreContactRequest $request)
    {
        $contact = Contact::create($request->validated() + ['owner_id' => auth()->id()]);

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

    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $contact->update($request->validated());

        return back()->with('success', 'Contact updated.');
    }

    public function destroy(Contact $contact)
    {
        $this->authorize('delete', $contact);

        $contact->delete();
        return redirect()->route('app.contacts.index')->with('success', 'Contact deleted.');
    }
}
