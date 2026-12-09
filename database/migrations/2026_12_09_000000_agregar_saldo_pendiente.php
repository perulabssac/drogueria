<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Venta con saldo pendiente: el cliente paga una parte al recibir el comprobante y el resto después
 * (por ejemplo, al llegarle la mercadería).
 * - clientes.permite_saldo: el administrador autoriza a qué clientes se les puede dejar saldo.
 * - comprobantes.pago_parcial: la venta se registró así (en boletas y notas de venta el saldo
 *   se controla solo en el sistema; la factura va a SUNAT como crédito por lo pendiente).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->boolean('permite_saldo')->default(false)->after('limite_credito');
        });

        Schema::table('comprobantes', function (Blueprint $table) {
            $table->boolean('pago_parcial')->default(false)->after('forma_pago');
        });
    }

    public function down(): void
    {
        Schema::table('clientes', fn (Blueprint $table) => $table->dropColumn('permite_saldo'));
        Schema::table('comprobantes', fn (Blueprint $table) => $table->dropColumn('pago_parcial'));
    }
};
