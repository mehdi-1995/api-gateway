<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceInstance extends Model
{
    protected $fillable = ['service_id', 'url', 'is_active', 'weight', 'current_connections'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
