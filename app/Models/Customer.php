<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $primaryKey = 'customer_id';
    protected $fillable = ['nama', 'alamat', 'no_telepon'];

    public function motors()
    {
        return $this->hasMany(Motor::class, 'customer_id');
    }

    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class, 'customer_id');
    }
}
