<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialClinico extends Model
{
    protected $fillable = [
        // Ficha de Identificación
        'nombre', 'apellido', 'tipo_documento', 'numero_documento', 
        'fecha_nacimiento', 'sexo', 'edad', 'ocupacion', 'pais', 
        'provincia', 'domicilio', 'telefono', 'telefono_familiares',

        // Antecedentes Patológicos
        'enfermedades', 'alergias', 'cirugias', 'traumatismos', 'medicamentos',

        // Antecedentes No Patológicos
        'tabaquismo', 'alcoholismo', 'toxicomanias', 'actividad_fisica', 'alimentacion',

        // Antecedentes Familiares
        'padre', 'madre', 'hermanos', 'abuelos', 'otros',

        // Signos Vitales
        'peso', 'altura', 'presion_sistolica', 'presion_diastolica',
        'frecuencia_cardiaca', 'frecuencia_respiratoria', 'temperatura',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

