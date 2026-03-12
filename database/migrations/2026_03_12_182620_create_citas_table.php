<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCitasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('citas', function (Blueprint $table) {

        $table->id();

        $table->foreignId('paciente_id')
              ->constrained('pacientes')
              ->onDelete('cascade');

        $table->date('fecha');

        $table->time('hora');

        $table->text('motivo')->nullable();

        $table->enum('estado',['pendiente','atendida','cancelada'])
              ->default('pendiente');

        $table->timestamps();
    });
}
}
