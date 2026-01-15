<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderList extends Model
{
    protected $primaryKey = 'order_item_id';
    protected $fillable = [
        'service_order_id',
        'package_id',
        'sparepart_id',
        'no_unit',
        'tipe_item',
        'order_no',
        'nama_item',
        'discount',
        'qty',
        'total'
    ];

    public function serviceOrder()
    {
        return $this->belongsTo(ServiceOrder::class, 'service_order_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'sparepart_id');
    }
}
