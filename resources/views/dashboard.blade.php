@extends('layouts.dashboard')

@section('content')
    <div class="space-y-6">
        @include('components.alert')

        <div class="grid gap-6 lg:grid-cols-2">
            <div id="userCard" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Usuario</h2>
                <div class="mt-4 space-y-2 text-slate-700">
                    <p><span class="font-semibold">Nombre:</span> {{ $user->name }}</p>
                    <p><span class="font-semibold">Email:</span> {{ $user->email }}</p>
                    <p><span class="font-semibold">Empresa:</span> {{ $company->business_name ?? 'Sin empresa' }}</p>
                </div>
            </div>

            <div id="companyCard" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Empresa</h2>
                <div class="mt-4 space-y-2 text-slate-700">
                    <p><span class="font-semibold">Razón social:</span> {{ $company->business_name ?? 'Sin datos' }}</p>
                    <p><span class="font-semibold">Email:</span> {{ $company->email ?? 'Sin datos' }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
