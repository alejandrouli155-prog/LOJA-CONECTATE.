<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('codigo', 20)->unique();
            $table->string('titulo', 150);
            $table->string('categoria', 40)->index();
            $table->string('estado', 30)->default('pendiente')->index();
            $table->string('prioridad', 20)->default('media');
            $table->text('descripcion');
            $table->string('barrio', 100)->index();
            $table->string('direccion', 200);
            $table->string('referencia', 200)->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->string('foto')->nullable();
            $table->timestamp('resuelto_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};
