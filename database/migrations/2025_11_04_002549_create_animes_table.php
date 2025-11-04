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
        Schema::create('animes', function (Blueprint $table) {
            $table->id();

            // --- Información Básica (Requerida en la solicitud original) ---
            $table->string('titulo', 255); 
            $table->text('sinopsis')->nullable(); 
            $table->string('url_imagen', 500)->nullable(); 

            // --- Metadatos de Producción y Clasificación ---
            
            // Tipo: Movie, TV, OVA, etc.
            $table->string('tipo', 50)->nullable(); 
            
            // Número de episodios
            $table->unsignedSmallInteger('episodios')->nullable(); 
            
            // Géneros (Action, Fantasy, etc.)
            $table->string('generos', 255)->nullable(); 

            // Estado: Finished Airing, Currently Airing, Not yet aired
            $table->string('estado', 50)->nullable(); 
            
            // Estreno
            $table->string('estreno')->nullable(); 
                        
            // Temas (Theme: Isekai, Military, etc.)
            $table->string('tema', 255)->nullable(); 
            
            // Duración (e.g., 1 hr. 34 min.)
            $table->string('duracion', 50)->nullable(); 
            
            // Clasificación por edad (Rating: PG-13, R, etc.)
            $table->string('rating', 50)->nullable(); 

            $table->timestamps();

            // Se podría añadir un índice único si el título es único
            // $table->unique('titulo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animes');
    }
};
