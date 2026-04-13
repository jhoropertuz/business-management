<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::withCount('users')->latest()->paginate(10);

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(StoreCompanyRequest $request)
    {
        $company = Company::create($request->validated());

        if ($request->expectsJson()) {
            $company->loadCount('users');

            return response()->json([
                'message' => 'Empresa creada correctamente.',
                'company' => $company,
            ]);
        }

        return to_route('companies.index')->with('success', 'Empresa creada correctamente.');
    }

    public function edit(Company $company)
    {
        $this->authorize('update', $company);

        if (request()->expectsJson()) {
            return response()->json($company);
        }

        return view('companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $this->authorize('update', $company);

        $company->update($request->validated());

        if ($request->expectsJson()) {
            $company->loadCount('users');

            return response()->json([
                'message' => 'Empresa actualizada correctamente.',
                'company' => $company,
            ]);
        }

        return to_route('companies.index')->with('success', 'Empresa actualizada correctamente.');
    }

    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);

        $company->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'message' => 'Empresa eliminada correctamente.',
            ]);
        }

        return back()->with('success', 'Empresa eliminada correctamente.');
    }
}
