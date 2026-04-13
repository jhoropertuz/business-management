<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition()
    {
        return [
            'business_name' => $this->faker->company,
            'phone' => $this->faker->phoneNumber,
            'email' => $this->faker->companyEmail,
            'iban_para_aeat' => strtoupper($this->faker->bothify('ES## #### #### #### ####')),
            'swift_bic_para_aeat' => strtoupper($this->faker->bothify('????ES??')),
            'inscrito_registro_devolucion_mensual' => $this->faker->boolean(20),
            'tributa_exclusivamente_regimen_simplificado' => $this->faker->boolean(15),
            'autoliquidacion_conjunta' => $this->faker->boolean(10),
            'declarado_concurso_acreedores' => $this->faker->boolean(5),
            'fecha_concurso_acreedores' => null,
            'concurso_acreedores_autoliquidacion_preconcursal' => false,
            'concurso_acreedores_autoliquidacion_postconcursal' => false,
            'regimen_especial_criterio_caja' => $this->faker->boolean(10),
            'opcion_criterio_caja' => $this->faker->boolean(10),
            'destinatario_operaciones_regimen_especial_criterio_caja' => $this->faker->boolean(10),
            'aplicacion_prorrata_especial' => $this->faker->boolean(10),
            'revocacion_prorrata_especial' => $this->faker->boolean(5),
            'exonerado_modelo_390' => $this->faker->boolean(20),
            'volumen_operaciones_modelo_390' => $this->faker->randomFloat(2, 0, 999999),
        ];
    }
}
