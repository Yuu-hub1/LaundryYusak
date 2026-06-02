<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = ['nama_layanan', 'harga_persatuan'];

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'layanan_id');
    }
}
