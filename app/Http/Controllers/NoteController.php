<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Note::class);

        $notes = Note::with('owner')
            ->when(!auth()->user()->can('notes.manage'), fn($q) => $q->where('owner_id', auth()->id()))
            ->when($request->title, fn($q) => $q->where('title', 'like', "%{$request->title}%"))
            ->when($request->content, fn($q) => $q->where('content', 'like', "%{$request->content}%"))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Notes/Index', [
            'notes' => NoteResource::collection($notes),
            'filters' => $request->only(['title', 'content']),
        ]);
    }

    public function store(StoreNoteRequest $request)
    {
        $this->authorize('create', Note::class);

        Note::create($request->validated() + ['owner_id' => auth()->id()]);

        return back()->with('success', 'Note created.');
    }

    public function show(Note $note)
    {
        $this->authorize('view', $note);

        return Inertia::render('Notes/Show', [
            'note' => new NoteResource($note->load('owner')),
        ]);
    }

    public function update(UpdateNoteRequest $request, Note $note)
    {
        $this->authorize('update', $note);

        $note->update($request->validated());

        return back()->with('success', 'Note updated.');
    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        $note->delete();

        return back()->with('success', 'Note deleted.');
    }
}
