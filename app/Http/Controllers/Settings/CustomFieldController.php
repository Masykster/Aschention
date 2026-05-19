<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\CustomField;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CustomFieldController extends Controller
{
    public function index()
    {
        $fields = CustomField::where('team_id', auth()->user()->team_id)->orderBy('entity_type')->orderBy('order')->get();
        return Inertia::render('Settings/CustomFields', ['fields' => $fields]);
    }

    public function create() { return redirect()->route('app.custom-fields.index'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'entity_type' => 'required|in:contact,company,deal',
            'name'        => 'required|string|max:255',
            'key'         => 'required|string|max:255',
            'type'        => 'required|in:text,number,date,select,checkbox,url',
            'options'     => 'nullable|array',
            'is_required' => 'boolean',
            'order'       => 'nullable|integer',
        ]);

        CustomField::create($data + ['team_id' => auth()->user()->team_id]);
        return back()->with('success', 'Field created.');
    }

    public function show(CustomField $customField) { return redirect()->route('app.custom-fields.index'); }
    public function edit(CustomField $customField) { return redirect()->route('app.custom-fields.index'); }

    public function update(Request $request, CustomField $customField)
    {
        $customField->update($request->validate(['name' => 'required|string|max:255', 'is_required' => 'boolean']));
        return back()->with('success', 'Field updated.');
    }

    public function destroy(CustomField $customField)
    {
        $customField->delete();
        return back()->with('success', 'Field deleted.');
    }
}
