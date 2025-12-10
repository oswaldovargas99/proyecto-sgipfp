<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pfp_otros_rubros', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('rubro', 100);     // Ejemplo: "Material didáctico", "Impresión", etc.
            $table->string('concepto')->nullable(); // descripción breve del concepto (nullable opcional)
            $table->decimal('monto', 10, 2);

            // 🔹 Agregar timestamps
            $table->timestamps(); // crea columnas created_at y updated_at
        });
    }

    public function down(): void {
        Schema::dropIfExists('pfp_otros_rubros');
    }
};
