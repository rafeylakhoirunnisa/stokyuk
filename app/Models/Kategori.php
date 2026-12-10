<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];
    public function stokBarang()
{
    return $this->hasMany(StokBarang::class, 'kategori_id');
}
}
