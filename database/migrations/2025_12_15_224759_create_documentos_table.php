<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id('idDocumento');
            $table->string('titulo');
            $table->text('resumen');
            $table->string('archivo_pdf');
            $table->integer('anio');
            $table->timestamp('fecha_subida')->useCurrent();
            $table->boolean('estado')->default(true);
            
            $table->unsignedBigInteger('idCarrera');
            $table->foreign('idCarrera')->references('idCarrera')->on('carreras')->onDelete('cascade');
            
            $table->unsignedBigInteger('idModalidad');
            $table->foreign('idModalidad')->references('idModalidad')->on('modalidades')->onDelete('cascade');
            $table->unsignedBigInteger('idArea');
            $table->foreign('idArea')->references('idArea')->on('areas')->onDelete('cascade');
            $table->unsignedBigInteger('idUsuario');
            $table->foreign('idUsuario')->references('idUsuario')->on('users')->onDelete('cascade');
        
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
