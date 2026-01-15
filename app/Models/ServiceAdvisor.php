<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceAdvisor extends Model
{
    protected $primaryKey = 'service_advisor_id';
    protected $fillable = ['nama_advisor', 'nip', 'no_telepon'];

    public function serviceOrders()
    {
        return $this->hasMany(ServiceOrder::class, 'service_advisor_id');
    }
}
