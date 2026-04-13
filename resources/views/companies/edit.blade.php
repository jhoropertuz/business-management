@extends('layouts.dashboard')

@section('content')
    <div class="space-y-6">
        @include('components.alert')

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold text-slate-900">Editar empresa</h1>
            <p class="mt-2 text-sm text-slate-600">Actualiza los datos de la empresa.</p>

            <form action="{{ route('companies.update', $company) }}" method="POST" class="mt-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid gap-6 lg:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Razón social</label>
                        <input type="text" name="business_name" value="{{ old('business_name', $company->business_name) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-slate-400 focus:outline-none" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $company->email) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-slate-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Teléfono</label>
                        <input type="text" name="phone" value="{{ old('phone', $company->phone) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-slate-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">IBAN para AEAT</label>
                        <input type="text" name="iban_para_aeat" value="{{ old('iban_para_aeat', $company->iban_para_aeat) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-slate-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">SWIFT/BIC para AEAT</label>
                        <input type="text" name="swift_bic_para_aeat" value="{{ old('swift_bic_para_aeat', $company->swift_bic_para_aeat) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-slate-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Volumen operaciones modelo 390</label>
                        <input type="number" step="0.01" name="volumen_operaciones_modelo_390" value="{{ old('volumen_operaciones_modelo_390', $company->volumen_operaciones_modelo_390) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-slate-400 focus:outline-none">
                    </div>
                </div>

                <div class="grid gap-4 lg:grid-cols-2">
                    @foreach ([
                        'inscrito_registro_devolucion_mensual' => 'Inscrito en el registro de devolución mensual',
                        'tributa_exclusivamente_regimen_simplificado' => 'Tributa exclusivamente en régimen simplificado',
                        'autoliquidacion_conjunta' => 'Autoliquidación conjunta',
                        'declarado_concurso_acreedores' => 'Declarado concurso de acreedores',
                        'concurso_acreedores_autoliquidacion_preconcursal' => 'Autoliquidación preconcursal',
                        'concurso_acreedores_autoliquidacion_postconcursal' => 'Autoliquidación postconcursal',
                        'regimen_especial_criterio_caja' => 'Régimen especial criterio de caja',
                        'opcion_criterio_caja' => 'Opción criterio de caja',
                        'destinatario_operaciones_regimen_especial_criterio_caja' => 'Destinatario operaciones régimen especial criterio caja',
                        'aplicacion_prorrata_especial' => 'Aplicación prorrata especial',
                        'revocacion_prorrata_especial' => 'Revocación prorrata especial',
                        'exonerado_modelo_390' => 'Exonerado modelo 390',
                    ] as $field => $label)
                        <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4">
                            <input type="checkbox" name="{{ $field }}" value="1" {{ old($field, $company->$field) ? 'checked' : '' }} class="h-4 w-4 text-slate-900 focus:ring-slate-900">
                            <span class="text-sm text-slate-700">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>

                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <a href="{{ route('companies.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancelar</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
@endsection
