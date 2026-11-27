<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor');
            $table->string('isbn', 20)->unique();
            $table->string('editorial')->nullable();
            $table->unsignedSmallInteger('anio_publicacion')->nullable();
            $table->string('categoria', 60);
            $table->unsignedInteger('ejemplares_totales')->default(1);
            $table->unsignedInteger('ejemplares_disponibles')->default(1);
            $table->timestamps();
        });

        Schema::create('socios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('apellidos', 150);
            $table->string('matricula', 20)->unique();
            $table->string('email')->unique();
            $table->string('telefono', 20)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('libro_id')->constrained('libros')->restrictOnDelete();
            $table->foreignId('socio_id')->constrained('socios')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('fecha_prestamo');
            $table->date('fecha_limite');
            $table->date('fecha_devolucion')->nullable();
            $table->string('observaciones', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
        Schema::dropIfExists('socios');
        Schema::dropIfExists('libros');
    }
};
