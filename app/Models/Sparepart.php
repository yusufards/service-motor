<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    protected $primaryKey = 'sparepart_id';
    protected $fillable = ['kode_sparepart', 'nama_sparepart', 'kategori', 'harga_jual', 'stok'];

    public function orderLists()
    {
        return $this->hasMany(OrderList::class, 'sparepart_id');
    }
}
