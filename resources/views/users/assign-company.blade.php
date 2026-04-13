@extends('layouts.dashboard')

@section('content')
    <div class="space-y-6">
        @include('components.alert')
        <div id="assign-feedback" class="hidden rounded-lg border px-4 py-3 text-sm"></div>

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Asignación de empresa</h1>
                <p class="text-sm text-slate-600">Selecciona un usuario y asigna la empresa correspondiente.</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-left text-sm uppercase tracking-[0.15em] text-slate-500">
                    <tr>
                        <th class="px-5 py-4">Usuario</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Empresa actual</th>
                        <th class="px-5 py-4">Asignar empresa</th>
                        <th class="px-5 py-4">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white text-sm text-slate-700">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-5 py-4">{{ $user->name }}</td>
                            <td class="px-5 py-4">{{ $user->email }}</td>
                            <td class="px-5 py-4">{{ optional($user->company)->business_name ?? 'Sin empresa' }}</td>
                            <td class="px-5 py-4">
                                <form action="{{ route('users.assign-company.update', $user) }}" method="POST" class="assign-company-form flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="company_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-slate-400 focus:outline-none">
                                        <option value="">Sin empresa</option>
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->id }}" {{ optional($user->company)->id == $company->id ? 'selected' : '' }}>{{ $company->business_name }}</option>
                                        @endforeach
                                    </select>
                            </td>
                            <td class="px-5 py-4">
                                    <button type="submit" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">No hay usuarios para asignar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
        const $feedback = $('#assign-feedback');

        function showFeedback(type, message) {
            const classes = type === 'success'
                ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                : 'border-rose-200 bg-rose-50 text-rose-800';

            $feedback.removeClass('hidden border-emerald-200 bg-emerald-50 text-emerald-800 border-rose-200 bg-rose-50 text-rose-800')
                .addClass(classes)
                .text(message);
        }

        $('.assign-company-form').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);

            $.ajax({
                url: $form.attr('action'),
                method: 'PUT',
                data: $form.serialize(),
                headers: {
                    'Accept': 'application/json'
                }
            }).done(function (response) {
                showFeedback('success', response.message || 'Asignación guardada.');
            }).fail(function (xhr) {
                const msg = xhr.responseJSON?.message || 'No se pudo guardar la asignación.';
                showFeedback('error', msg);
            });
        });
    });
</script>
@endpush
