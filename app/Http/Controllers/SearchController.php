<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Company;
use App\Models\Deal;
use App\Models\Note;
use App\Models\Task;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        if (!$query || strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $results = [];

        // Contacts
        if (auth()->user()->can('contacts.view_all')) {
            $contacts = Contact::where('first_name', 'like', "%{$query}%")
                ->orWhere('last_name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->take(5)->get()->map(fn($c) => [
                    'id' => $c->id,
                    'type' => 'Contact',
                    'title' => trim("{$c->first_name} {$c->last_name}"),
                    'subtitle' => $c->email,
                    'url' => route('app.contacts.show', $c->id)
                ]);
            $results = array_merge($results, $contacts->toArray());
        }

        // Companies
        if (auth()->user()->can('companies.view_all') || true) {
            $companies = Company::where('name', 'like', "%{$query}%")
                ->orWhere('domain', 'like', "%{$query}%")
                ->take(5)->get()->map(fn($c) => [
                    'id' => $c->id,
                    'type' => 'Company',
                    'title' => $c->name,
                    'subtitle' => $c->domain,
                    'url' => route('app.companies.show', $c->id)
                ]);
            $results = array_merge($results, $companies->toArray());
        }

        // Deals
        if (auth()->user()->can('deals.view_all')) {
            $deals = Deal::where('name', 'like', "%{$query}%")
                ->take(5)->get()->map(fn($d) => [
                    'id' => $d->id,
                    'type' => 'Deal',
                    'title' => $d->name,
                    'subtitle' => $d->amount ? number_format($d->amount, 2) . ' ' . $d->currency : 'No value',
                    'url' => route('app.deals.show', $d->id)
                ]);
            $results = array_merge($results, $deals->toArray());
        }

        // Notes
        if (auth()->user()->can('notes.manage')) {
            $notes = Note::where('title', 'like', "%{$query}%")
                ->take(5)->get()->map(fn($n) => [
                    'id' => $n->id,
                    'type' => 'Note',
                    'title' => $n->title,
                    'subtitle' => strip_tags(substr($n->content, 0, 50)) . '...',
                    'url' => route('app.notes.index', ['title' => $n->title])
                ]);
            $results = array_merge($results, $notes->toArray());
        }

        // Tasks
        if (auth()->user()->can('tasks.manage')) {
            $tasks = Task::where('title', 'like', "%{$query}%")
                ->take(5)->get()->map(fn($t) => [
                    'id' => $t->id,
                    'type' => 'Task',
                    'title' => $t->title,
                    'subtitle' => str_replace('_', ' ', ucwords($t->status, '_')),
                    'url' => route('app.tasks.index', ['title' => $t->title])
                ]);
            $results = array_merge($results, $tasks->toArray());
        }

        return response()->json(['results' => $results]);
    }
}
