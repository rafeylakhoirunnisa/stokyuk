<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class StokBarang extends Model
{
    protected $table = 'stok_barang';

    protected $fillable = [
        'nama_barang',
        'jumlah',
        'harga',
        'tanggal_masuk',
        'kategori_id'
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
public function transaksi(): HasMany
{
    return $this->hasMany(TransaksiBarang::class, 'stok_barang_id');
}
    }
