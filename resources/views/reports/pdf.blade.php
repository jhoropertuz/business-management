@extends('layouts.dashboard')

@section('content')
    <div class="space-y-6">
        @include('components.alert')

        <div class="grid gap-6 lg:grid-cols-2">
            <div id="user-card" class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Datos del usuario</h2>
                <div class="mt-4 space-y-3 text-slate-700">
                    <p><span class="font-semibold text-slate-900">Nombre:</span> {{ $user->name }}</p>
                    <p><span class="font-semibold text-slate-900">Email:</span> {{ $user->email }}</p>
                    <p><span class="font-semibold text-slate-900">Empresa:</span> {{ optional($user->company)->business_name ?? 'No asignada' }}</p>
                </div>
            </div>

            <div id="company-card" class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Datos de la empresa</h2>
                <div class="mt-4 space-y-3 text-slate-700">
                    @if ($user->company)
                        <p><span class="font-semibold text-slate-900">Razón social:</span> {{ $user->company->business_name }}</p>
                        <p><span class="font-semibold text-slate-900">Email:</span> {{ $user->company->email }}</p>
                        <p><span class="font-semibold text-slate-900">Teléfono:</span> {{ $user->company->phone }}</p>
                        <p><span class="font-semibold text-slate-900">IBAN:</span> {{ $user->company->iban_para_aeat }}</p>
                        <p><span class="font-semibold text-slate-900">SWIFT/BIC:</span> {{ $user->company->swift_bic_para_aeat }}</p>
                    @else
                        <p class="text-slate-600">No hay empresa asociada al usuario actualmente.</p>
                    @endif
                </div>
            </div>
        </div>

        <button id="downloadPdf" class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700">Descargar PDF</button>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        document.getElementById('downloadPdf').addEventListener('click', async function () {
            try {
                if (typeof window.html2canvas === 'undefined' || typeof window.jspdf === 'undefined') {
                    alert('No se pudieron cargar las librerías para generar el PDF. Recarga la página e inténtalo de nuevo.');
                    return;
                }

                const { jsPDF } = window.jspdf;
                const elements = [document.getElementById('user-card'), document.getElementById('company-card')];
                const doc = new jsPDF({ unit: 'px', format: 'a4' });
                const pageHeight = doc.internal.pageSize.getHeight();
                let currentY = 20;

                for (const element of elements) {
                    if (!element) {
                        continue;
                    }

                    const canvas = await html2canvas(element, { scale: 2, backgroundColor: '#ffffff' });
                    const imgData = canvas.toDataURL('image/png');
                    const imgProps = doc.getImageProperties(imgData);
                    const pdfWidth = doc.internal.pageSize.getWidth() - 40;
                    const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

                    if (currentY + pdfHeight > pageHeight - 20) {
                        doc.addPage();
                        currentY = 20;
                    }

                    doc.addImage(imgData, 'PNG', 20, currentY, pdfWidth, pdfHeight);
                    currentY += pdfHeight + 20;
                }

                doc.save('usuario-empresa.pdf');
            } catch (error) {
                console.error('PDF generation error:', error);
                alert('Ocurrió un error al generar el PDF. Revisa la consola del navegador para más detalle.');
            }
        });
    </script>
@endpush
