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
        Schema::table('stok_barang', function (Blueprint $table) {
            $table->string('nama_barang');
            $table->integer('jumlah')->default(0);
            $table->decimal('harga', 12, 2)->default(0);
            $table->date('tanggal_masuk')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stok_barang', function (Blueprint $table) {
            $table->dropColumn([
                'nama_barang',
                'jumlah',
                'harga',
                'tanggal_masuk'
            ]);
        });
    }
};
