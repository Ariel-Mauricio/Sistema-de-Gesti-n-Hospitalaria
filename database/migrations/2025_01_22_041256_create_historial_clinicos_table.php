<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('historial_clinicos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('nombre');
        $table->string('apellido');
        $table->string('tipo_documento');
        $table->string('numero_documento');
        $table->date('fecha_nacimiento');
        $table->string('sexo');
        $table->integer('edad');
        $table->string('ocupacion')->nullable();
        $table->string('pais')->nullable();
        $table->string('provincia')->nullable();
        $table->string('domicilio')->nullable();
        $table->string('telefono')->nullable();
        $table->string('telefono_familiares')->nullable();
        $table->text('enfermedades')->nullable();
        $table->text('alergias')->nullable();
        $table->text('cirugias')->nullable();
        $table->text('traumatismos')->nullable();
        $table->text('medicamentos')->nullable();
        $table->text('tabaquismo')->nullable();
        $table->text('alcoholismo')->nullable();
        $table->text('toxicomanias')->nullable();
        $table->text('actividad_fisica')->nullable();
        $table->text('alimentacion')->nullable();
        $table->text('padre')->nullable();
        $table->text('madre')->nullable();
        $table->text('hermanos')->nullable();
        $table->text('abuelos')->nullable();
        $table->text('otros')->nullable();
        $table->double('peso', 5, 2)->nullable();
        $table->double('altura', 5, 2)->nullable();
        $table->integer('presion_sistolica')->nullable();
        $table->integer('presion_diastolica')->nullable();
        $table->integer('frecuencia_cardiaca')->nullable();
        $table->integer('frecuencia_respiratoria')->nullable();
        $table->double('temperatura', 5, 2)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_clinicos');
    }
};
