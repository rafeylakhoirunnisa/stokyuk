
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_barang', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stok_barang_id')
                  ->constrained('stok_barang')
                  ->cascadeOnDelete();

            $table->enum('jenis_transaksi', ['masuk', 'keluar']);

            $table->integer('jumlah');

            $table->date('tanggal_transaksi');

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_barang');
    }
};
