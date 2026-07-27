<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventosTable extends Migration
{
    public function up()
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned();
            $table->date('fecha_evento');
            $table->time('hora_evento');
            $table->enum('tipo_evento', [
                'ingreso',
                'egreso',
                'novedad',
                'incidente',
                'ronda',
                'otro',
            ]);
            $table->enum('turno', ['mañana', 'tarde', 'noche'])->nullable();
            $table->text('descripcion');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('eventos', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::drop('eventos');
    }
}