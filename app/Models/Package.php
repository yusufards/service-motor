<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $primaryKey = 'package_id';
    protected $fillable = ['kode_package', 'nama_package', 'deskripsi', 'harga_package'];

    public function orderLists()
    {
        return $this->hasMany(OrderList::class, 'package_id');
    }
}
