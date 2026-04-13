<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCompanyRequest;
use Illuminate\Support\Facades\Auth;

class ProfileCompanyController extends Controller
{
    public function edit()
    {
        $company = Auth::user()->company;

        if (! $company) {
            return to_route('companies.index')->with('warning', 'No tienes una empresa asociada.');
        }

        return view('companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request)
    {
        $company = Auth::user()->company;

        if (! $company) {
            return to_route('companies.index')->with('warning', 'No tienes una empresa asociada.');
        }

        $company->update($request->validated());

        return to_route('dashboard')->with('success', 'Empresa asociada actualizada correctamente.');
    }
}
