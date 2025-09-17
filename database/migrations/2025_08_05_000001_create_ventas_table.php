<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id(); // Clave primaria autoincremental (equivale a 'pk' o 'id')
            $table->unsignedBigInteger('idpedidos')->nullable();
            $table->unsignedBigInteger('idcuenta')->nullable();
            $table->dateTime('fecha')->nullable();
            $table->unsignedBigInteger('idcomandas')->nullable();
            $table->unsignedBigInteger('idcliente')->nullable();
            $table->string('nombreCliente', 255)->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->decimal('totalgrabado', 10, 2)->nullable();
            $table->string('Campo', 255)->nullable(); // Este campo parece genérico, puedes renombrarlo si tiene un propósito específico
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ventas');
    }
};