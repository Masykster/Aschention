<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $companies = Company::with(['owner'])
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Companies/Index', [
            'companies' => $companies,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Companies/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'domain'          => 'nullable|string|max:255',
            'industry'        => 'nullable|string|max:255',
            'phone'           => 'nullable|string|max:50',
            'country'         => 'nullable|string|max:255',
            'city'            => 'nullable|string|max:255',
            'employee_count'  => 'nullable|integer',
            'annual_revenue'  => 'nullable|numeric',
            'description'     => 'nullable|string',
        ]);

        $company = Company::create($data + ['owner_id' => auth()->id()]);

        return redirect()->route('app.companies.show', $company)->with('success', 'Company created.');
    }

    public function show(Company $company)
    {
        $company->load(['owner', 'contacts', 'deals.stage', 'activities.owner']);

        return Inertia::render('Companies/Show', ['company' => $company]);
    }

    public function edit(Company $company)
    {
        return Inertia::render('Companies/Edit', ['company' => $company]);
    }

    public function update(Request $request, Company $company)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'domain'         => 'nullable|string|max:255',
            'industry'       => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:50',
            'country'        => 'nullable|string|max:255',
            'city'           => 'nullable|string|max:255',
            'employee_count' => 'nullable|integer',
            'annual_revenue' => 'nullable|numeric',
            'description'    => 'nullable|string',
        ]);

        $company->update($data);

        return back()->with('success', 'Company updated.');
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return redirect()->route('app.companies.index')->with('success', 'Company deleted.');
    }
}
