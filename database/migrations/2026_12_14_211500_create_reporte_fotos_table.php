<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reportes', function (Blueprint $table) {
            $table->boolean('tiene_foto')->default(false)->after('longitud');
        });

        Schema::table('reportes', function (Blueprint $table) {
            $table->dropColumn('foto');
        });

        Schema::create('reporte_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporte_id')->unique()->constrained('reportes')->cascadeOnDelete();
            $table->string('mime', 60);
            $table->longText('contenido');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reporte_fotos');

        Schema::table('reportes', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('longitud');
            $table->dropColumn('tiene_foto');
        });
    }
};
