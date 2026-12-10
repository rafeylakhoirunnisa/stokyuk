<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiBarang extends Model
{
    protected $table = 'transaksi_barang';

    protected $fillable = [
        'stok_barang_id',
        'jenis_transaksi',
        'jumlah',
        'tanggal_transaksi',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
    ];

    public function stokBarang(): BelongsTo
    {
        return $this->belongsTo(StokBarang::class, 'stok_barang_id');
    }
}
