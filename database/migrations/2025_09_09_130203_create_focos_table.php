<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('focos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('ubicacion_aula');
            $table->string('tipo');
            $table->integer('potencia_w');
            $table->integer('intensidad')->default(100);
            $table->string('color_temperatura')->nullable();
            $table->string('estado')->default('apagado');
            $table->boolean('sensor_movimiento')->default(false);
            $table->boolean('control_voz')->default(false);
            $table->text('configuracion')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('focos');
    }
};