<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold">Editar Empresa</h2>
    </x-slot>

    <div class="p-6 max-w-4xl mx-auto">

        <form method="POST" action="/company/update">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div class="mb-4">
                <label class="block">Nombre Empresa</label>
                <input type="text" name="business_name"
                    value="{{ old('business_name', $company->business_name ?? '') }}"
                    class="border p-2 w-full">
                @error('business_name') <p class="text-red-500">{{ $message }}</p> @enderror
            </div>

            <!-- Teléfono -->
            <div class="mb-4">
                <label class="block">Teléfono</label>
                <input type="text" name="phone"
                    value="{{ old('phone', $company->phone ?? '') }}"
                    class="border p-2 w-full">
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block">Email</label>
                <input type="email" name="email"
                    value="{{ old('email', $company->email ?? '') }}"
                    class="border p-2 w-full">
            </div>

            <!-- IBAN -->
            <div class="mb-4">
                <label class="block">IBAN</label>
                <input type="text" name="iban_para_aeat"
                    value="{{ old('iban_para_aeat', $company->iban_para_aeat ?? '') }}"
                    class="border p-2 w-full">
            </div>

            <!-- SWIFT -->
            <div class="mb-4">
                <label class="block">SWIFT/BIC</label>
                <input type="text" name="swift_bic_para_aeat"
                    value="{{ old('swift_bic_para_aeat', $company->swift_bic_para_aeat ?? '') }}"
                    class="border p-2 w-full">
            </div>

            <!-- Fecha concurso -->
            <div class="mb-4">
                <label class="block">Fecha Concurso Acreedores</label>
                <input type="date" name="fecha_concurso_acreedores"
                    value="{{ old('fecha_concurso_acreedores', $company->fecha_concurso_acreedores ?? '') }}"
                    class="border p-2 w-full">
            </div>

            <!-- Volumen operaciones -->
            <div class="mb-4">
                <label class="block">Volumen Operaciones Modelo 390</label>
                <input type="number" step="0.01" name="volumen_operaciones_modelo_390"
                    value="{{ old('volumen_operaciones_modelo_390', $company->volumen_operaciones_modelo_390 ?? '') }}"
                    class="border p-2 w-full">
            </div>

            <!-- CHECKBOXES -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                @php
                    $checkboxes = [
                        'inscrito_registro_devolucion_mensual' => 'Inscrito devolución mensual',
                        'tributa_exclusivamente_regimen_simplificado' => 'Tributa régimen simplificado',
                        'autoliquidacion_conjunta' => 'Autoliquidación conjunta',
                        'declarado_concurso_acreedores' => 'Concurso acreedores',
                        'concurso_acreedores_autoliquidacion_preconcursal' => 'Autoliquidación preconcursal',
                        'concurso_acreedores_autoliquidacion_postconcursal' => 'Autoliquidación postconcursal',
                        'regimen_especial_criterio_caja' => 'Régimen criterio caja',
                        'opcion_criterio_caja' => 'Opción criterio caja',
                        'destinatario_operaciones_regimen_especial_criterio_caja' => 'Destinatario criterio caja',
                        'aplicacion_prorrata_especial' => 'Aplicación prorrata especial',
                        'revocacion_prorrata_especial' => 'Revocación prorrata especial',
                        'exonerado_modelo_390' => 'Exonerado modelo 390',
                    ];
                @endphp

                @foreach ($checkboxes as $name => $label)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" name="{{ $name }}" value="1"
                            {{ old($name, $company->$name ?? false) ? 'checked' : '' }}>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach

            </div>

            <button class="mt-6 bg-blue-500 text-white px-6 py-2 rounded">
                Guardar
            </button>

        </form>
    </div>
</x-app-layout>
