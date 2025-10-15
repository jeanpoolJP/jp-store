<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->onDelete('set null');
            $table->foreignId('metodo_pago_id')->nullable()->constrained('metodos_pago')->onDelete('set null');
            $table->timestamp('fecha_venta')->useCurrent();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('igv', 10, 2);
            $table->decimal('total', 10, 2);
            $table->string('comprobante', 20)->nullable(); // boleta, factura
            $table->string('numero_comprobante', 30)->nullable();
            $table->enum('estado', ['REALIZADA', 'ANULADA'])->default('REALIZADA');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
