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
    Schema::table('users', function (Blueprint $table) {
        $table->string('bank_type')->nullable(); // Columna para el tipo de banco
        $table->string('comprobante')->nullable(); // Columna para la imagen del comprobante
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['bank_type', 'comprobante']);
    });
}

};
