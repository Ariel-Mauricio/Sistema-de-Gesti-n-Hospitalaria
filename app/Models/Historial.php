<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historial extends Model
{
    use HasFactory;

    protected $table = 'historial_clinicos'; // Specify the correct table name

    protected $fillable = [
        'user_id',
        'nombre',
        'apellido',
        'tipo_documento',
        'numero_documento',
        'fecha_nacimiento',
        'sexo',
        'edad',
        'ocupacion',
        'pais',
        'provincia',
        'domicilio',
        'telefono',
        'telefono_familiares',
        'enfermedades',
        'alergias',
        'cirugias',
        'traumatismos',
        'medicamentos',
        'tabaquismo',
        'alcoholismo',
        'toxicomanias',
        'actividad_fisica',
        'alimentacion',
        'padre',
        'madre',
        'hermanos',
        'abuelos',
        'otros',
        'peso',
        'altura',
        'presion_sistolica',
        'presion_diastolica',
        'frecuencia_cardiaca',
        'frecuencia_respiratoria',
        'temperatura'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
?>
