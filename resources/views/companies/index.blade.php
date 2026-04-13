@extends('layouts.dashboard')

@section('content')
    <div class="space-y-6">
        @include('components.alert')

        <div id="ajax-feedback" class="hidden rounded-lg border px-4 py-3 text-sm"></div>

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Empresas</h1>
                <p class="text-sm text-slate-600">Listado completo de empresas registradas.</p>
            </div>
            <button id="btn-create-company" class="inline-flex items-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-slate-700">Crear empresa</button>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-left text-sm uppercase tracking-[0.15em] text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Empresa</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Teléfono</th>
                        <th class="px-5 py-4">Usuarios</th>
                        <th class="px-5 py-4">Acciones</th>
                    </tr>
                </thead>
                <tbody id="companies-table-body" class="divide-y divide-slate-200 bg-white text-sm text-slate-700">
                    @forelse ($companies as $company)
                        <tr data-company-id="{{ $company->id }}">
                            <td class="px-5 py-4">{{ $company->business_name }}</td>
                            <td class="px-5 py-4">{{ $company->email }}</td>
                            <td class="px-5 py-4">{{ $company->phone }}</td>
                            <td class="px-5 py-4">{{ $company->users_count }}</td>
                            <td class="px-5 py-4 space-x-2">
                                <button
                                    class="btn-edit-company rounded-full bg-slate-100 px-3 py-1 text-sm text-slate-700 hover:bg-slate-200"
                                    data-id="{{ $company->id }}"
                                    data-edit-url="{{ route('companies.edit', $company) }}"
                                    data-update-url="{{ route('companies.update', $company) }}"
                                >
                                    Editar
                                </button>
                                <button
                                    class="btn-delete-company rounded-full bg-rose-100 px-3 py-1 text-sm text-rose-700 hover:bg-rose-200"
                                    data-delete-url="{{ route('companies.destroy', $company) }}"
                                >
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">No hay empresas registradas aún.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $companies->links() }}
        </div>
    </div>

    <div id="company-modal" class="modal-overlay">
        <div class="modal-panel">
            <div class="mb-6 flex items-center justify-between">
                <h2 id="company-modal-title" class="text-xl font-semibold text-slate-900">Crear empresa</h2>
                <button type="button" id="btn-close-company-modal" class="rounded-full bg-slate-100 px-3 py-1 text-slate-700 hover:bg-slate-200">Cerrar</button>
            </div>

            <form id="company-form" class="space-y-5">
                @csrf
                <input type="hidden" id="company-form-method" value="POST">
                <input type="hidden" id="company-form-action" value="{{ route('companies.store') }}">

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Razón social *</label>
                        <input type="text" name="business_name" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3" required>
                        <p class="validation-error mt-1 text-xs text-rose-600" data-field="business_name"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="validation-error mt-1 text-xs text-rose-600" data-field="email"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Teléfono</label>
                        <input type="text" name="phone" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="validation-error mt-1 text-xs text-rose-600" data-field="phone"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">IBAN</label>
                        <input type="text" name="iban_para_aeat" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="validation-error mt-1 text-xs text-rose-600" data-field="iban_para_aeat"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">SWIFT / BIC</label>
                        <input type="text" name="swift_bic_para_aeat" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="validation-error mt-1 text-xs text-rose-600" data-field="swift_bic_para_aeat"></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Volumen Modelo 390</label>
                        <input type="number" step="0.01" name="volumen_operaciones_modelo_390" class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="validation-error mt-1 text-xs text-rose-600" data-field="volumen_operaciones_modelo_390"></p>
                    </div>
                </div>

                <div class="grid gap-3 md:grid-cols-2">
                    <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                        <input type="checkbox" name="inscrito_registro_devolucion_mensual" value="1">
                        <span class="text-sm text-slate-700">Inscrito devolución mensual</span>
                    </label>
                    <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                        <input type="checkbox" name="tributa_exclusivamente_regimen_simplificado" value="1">
                        <span class="text-sm text-slate-700">Tributa régimen simplificado</span>
                    </label>
                    <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                        <input type="checkbox" name="autoliquidacion_conjunta" value="1">
                        <span class="text-sm text-slate-700">Autoliquidación conjunta</span>
                    </label>
                    <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
                        <input type="checkbox" name="exonerado_modelo_390" value="1">
                        <span class="text-sm text-slate-700">Exonerado modelo 390</span>
                    </label>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" id="btn-cancel-company" class="rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancelar</button>
                    <button type="submit" id="btn-save-company" class="rounded-full bg-slate-900 px-6 py-2 text-sm font-semibold text-white hover:bg-slate-700">Guardar</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
        const $modal = $('#company-modal');
        const $form = $('#company-form');
        const $feedback = $('#ajax-feedback');
        const $tableBody = $('#companies-table-body');
        const editUrlTemplate = @json(route('companies.edit', '__ID__'));
        const updateUrlTemplate = @json(route('companies.update', '__ID__'));
        const deleteUrlTemplate = @json(route('companies.destroy', '__ID__'));

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        });

        function resetValidationErrors() {
            $('.validation-error').text('');
        }

        function showFeedback(type, message) {
            const classes = type === 'success'
                ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                : 'border-rose-200 bg-rose-50 text-rose-800';

            $feedback.removeClass('hidden border-emerald-200 bg-emerald-50 text-emerald-800 border-rose-200 bg-rose-50 text-rose-800')
                .addClass(classes)
                .text(message);
        }

        function openCreateModal() {
            resetValidationErrors();
            $form.trigger('reset');
            $('#company-form-method').val('POST');
            $('#company-form-action').val("{{ route('companies.store') }}");
            $('#company-modal-title').text('Crear empresa');
            $modal.fadeIn(120).addClass('flex');
        }

        function openEditModal(editUrl, updateUrl) {
            resetValidationErrors();
            $form.trigger('reset');
            $('#company-form-method').val('PUT');
            $('#company-form-action').val(updateUrl);
            $('#company-modal-title').text('Editar empresa');

            $.get(editUrl)
                .done(function (company) {
                    Object.keys(company).forEach(function (key) {
                        const $field = $form.find('[name="' + key + '"]');
                        if (!$field.length) return;
                        if ($field.attr('type') === 'checkbox') {
                            $field.prop('checked', !!company[key]);
                        } else {
                            $field.val(company[key] ?? '');
                        }
                    });

                    $modal.fadeIn(120).addClass('flex');
                })
                .fail(function () {
                    showFeedback('error', 'No se pudo cargar la empresa para editar.');
                });
        }

        function closeModal() {
            $modal.fadeOut(120).removeClass('flex');
        }

        function companyActionUrls(id) {
            return {
                edit: editUrlTemplate.replace('__ID__', id),
                update: updateUrlTemplate.replace('__ID__', id),
                destroy: deleteUrlTemplate.replace('__ID__', id)
            };
        }

        function rowHtml(company) {
            const urls = companyActionUrls(company.id);
            const email = company.email ?? '';
            const phone = company.phone ?? '';
            const usersCount = company.users_count ?? 0;

            return `
                <tr data-company-id="${company.id}">
                    <td class="px-5 py-4">${company.business_name ?? ''}</td>
                    <td class="px-5 py-4">${email}</td>
                    <td class="px-5 py-4">${phone}</td>
                    <td class="px-5 py-4">${usersCount}</td>
                    <td class="px-5 py-4 space-x-2">
                        <button
                            class="btn-edit-company rounded-full bg-slate-100 px-3 py-1 text-sm text-slate-700 hover:bg-slate-200"
                            data-id="${company.id}"
                            data-edit-url="${urls.edit}"
                            data-update-url="${urls.update}"
                        >
                            Editar
                        </button>
                        <button
                            class="btn-delete-company rounded-full bg-rose-100 px-3 py-1 text-sm text-rose-700 hover:bg-rose-200"
                            data-delete-url="${urls.destroy}"
                        >
                            Eliminar
                        </button>
                    </td>
                </tr>
            `;
        }

        function upsertCompanyRow(company) {
            const $existing = $tableBody.find(`tr[data-company-id="${company.id}"]`);
            const html = rowHtml(company);

            if ($existing.length) {
                $existing.replaceWith(html);
            } else {
                const $empty = $tableBody.find('td[colspan="5"]');
                if ($empty.length) {
                    $empty.closest('tr').remove();
                }
                $tableBody.prepend(html);
            }
        }

        $('#btn-create-company').on('click', openCreateModal);
        $('#btn-close-company-modal, #btn-cancel-company').on('click', closeModal);

        $(document).on('click', '.btn-edit-company', function () {
            openEditModal($(this).data('edit-url'), $(this).data('update-url'));
        });

        $(document).on('click', '.btn-delete-company', function () {
            const deleteUrl = $(this).data('delete-url');
            if (!confirm('¿Eliminar esta empresa?')) return;

            $.ajax({
                url: deleteUrl,
                method: 'DELETE'
            }).done(function (response) {
                showFeedback('success', response.message || 'Empresa eliminada correctamente.');
                $("button[data-delete-url='" + deleteUrl + "']").closest('tr').remove();

                if (!$tableBody.find('tr').length) {
                    $tableBody.html('<tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">No hay empresas registradas aún.</td></tr>');
                }
            }).fail(function (xhr) {
                const msg = xhr.responseJSON?.message || 'No se pudo eliminar la empresa.';
                showFeedback('error', msg);
            });
        });

        $form.on('submit', function (e) {
            e.preventDefault();
            resetValidationErrors();

            const method = $('#company-form-method').val();
            const action = $('#company-form-action').val();
            const formData = $form.serializeArray();

            $.ajax({
                url: action,
                method: method,
                data: formData
            }).done(function (response) {
                closeModal();
                showFeedback('success', response.message || 'Operación completada.');
                if (response.company) {
                    upsertCompanyRow(response.company);
                }
            }).fail(function (xhr) {
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    Object.entries(xhr.responseJSON.errors).forEach(function ([field, messages]) {
                        $('.validation-error[data-field="' + field + '"]').text(messages[0]);
                    });
                    return;
                }

                const msg = xhr.responseJSON?.message || 'Ocurrió un error inesperado.';
                showFeedback('error', msg);
            });
        });
    });
</script>
@endpush
