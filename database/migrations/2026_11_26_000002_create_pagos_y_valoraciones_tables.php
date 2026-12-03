<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->unique()->constrained('pedidos')->onDelete('cascade');
            $table->enum('metodo_pago', ['Yape', 'Plin', 'Tarjeta de Crédito/Débito', 'Transferencia Bancaria']);
            $table->string('codigo_operacion', 40)->unique();
            $table->decimal('monto', 8, 2);
            $table->string('estado', 30)->default('Aprobado');
            $table->timestamps();
        });

        Schema::create('valoraciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comprador_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->unsignedTinyInteger('calificacion');
            $table->text('comentario');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('valoraciones');
        Schema::dropIfExists('pagos');
    }
};
