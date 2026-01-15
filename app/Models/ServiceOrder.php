<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOrder extends Model
{
    protected $primaryKey = 'service_order_id';
    protected $fillable = [
        'customer_id',
        'motor_id',
        'service_advisor_id',
        'tanggal',
        'waktu_order',
        'nama_perusahaan',
        'total_service',
        'total_sparepart',
        'total_bayar',
        'create_at'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function motor()
    {
        return $this->belongsTo(Motor::class, 'motor_id');
    }

    public function serviceAdvisor()
    {
        return $this->belongsTo(ServiceAdvisor::class, 'service_advisor_id');
    }

    public function orderLists()
    {
        return $this->hasMany(OrderList::class, 'service_order_id');
    }
}
