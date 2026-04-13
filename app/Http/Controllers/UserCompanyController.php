<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignCompanyRequest;
use App\Models\Company;
use App\Models\User;

class UserCompanyController extends Controller
{
    public function index()
    {
        $users = User::with('company')->paginate(10);
        $companies = Company::orderBy('business_name')->get();

        return view('users.assign-company', compact('users', 'companies'));
    }

    public function update(AssignCompanyRequest $request, User $user)
    {
        $user->update([ 'company_id' => $request->company_id ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Empresa asignada correctamente al usuario.',
            ]);
        }

        return back()->with('success', 'Empresa asignada correctamente al usuario.');
    }
}
