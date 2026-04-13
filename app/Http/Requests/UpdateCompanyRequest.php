<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'business_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'iban_para_aeat' => 'nullable|string|max:34',
            'swift_bic_para_aeat' => 'nullable|string|max:34',
            'inscrito_registro_devolucion_mensual' => 'boolean',
            'tributa_exclusivamente_regimen_simplificado' => 'boolean',
            'autoliquidacion_conjunta' => 'boolean',
            'declarado_concurso_acreedores' => 'boolean',
            'fecha_concurso_acreedores' => 'nullable|date|required_if:declarado_concurso_acreedores,1',
            'concurso_acreedores_autoliquidacion_preconcursal' => 'boolean',
            'concurso_acreedores_autoliquidacion_postconcursal' => 'boolean',
            'regimen_especial_criterio_caja' => 'boolean',
            'opcion_criterio_caja' => 'boolean',
            'destinatario_operaciones_regimen_especial_criterio_caja' => 'boolean',
            'aplicacion_prorrata_especial' => 'boolean',
            'revocacion_prorrata_especial' => 'boolean',
            'exonerado_modelo_390' => 'boolean',
            'volumen_operaciones_modelo_390' => 'nullable|numeric|min:0',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'inscrito_registro_devolucion_mensual' => $this->has('inscrito_registro_devolucion_mensual'),
            'tributa_exclusivamente_regimen_simplificado' => $this->has('tributa_exclusivamente_regimen_simplificado'),
            'autoliquidacion_conjunta' => $this->has('autoliquidacion_conjunta'),
            'declarado_concurso_acreedores' => $this->has('declarado_concurso_acreedores'),
            'concurso_acreedores_autoliquidacion_preconcursal' => $this->has('concurso_acreedores_autoliquidacion_preconcursal'),
            'concurso_acreedores_autoliquidacion_postconcursal' => $this->has('concurso_acreedores_autoliquidacion_postconcursal'),
            'regimen_especial_criterio_caja' => $this->has('regimen_especial_criterio_caja'),
            'opcion_criterio_caja' => $this->has('opcion_criterio_caja'),
            'destinatario_operaciones_regimen_especial_criterio_caja' => $this->has('destinatario_operaciones_regimen_especial_criterio_caja'),
            'aplicacion_prorrata_especial' => $this->has('aplicacion_prorrata_especial'),
            'revocacion_prorrata_especial' => $this->has('revocacion_prorrata_especial'),
            'exonerado_modelo_390' => $this->has('exonerado_modelo_390'),
        ]);
    }
}
