<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['name', 'base_url', 'prefix', 'is_active'];

    public function instances()
    {
        return $this->hasMany(ServiceInstance::class);
    }

    public function getActiveInstances()
    {
        return $this->instances()->where('is_active', true)->get();
    }
}
