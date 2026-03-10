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
        Schema::create('documento_autores', function (Blueprint $table) {
            $table->unsignedBigInteger('idDocumento');
            $table->foreign('idDocumento')->references('idDocumento')->on('documentos')->onDelete('cascade');
            
            $table->unsignedBigInteger('idAutor');
            $table->foreign('idAutor')->references('idAutor')->on('autores')->onDelete('cascade');
            
            $table->timestamps();
            // Optional: PK composite
            $table->primary(['idDocumento', 'idAutor']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documento_autores');
    }
};
