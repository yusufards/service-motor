<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    protected $primaryKey = 'motor_id';
    protected $fillable = ['customer_id', 'no_polisi', 'no_rangka', 'no_mesin', 'tipe_motor'];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class, 'motor_id');
    }
}
