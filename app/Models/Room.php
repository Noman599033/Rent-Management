<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['property_id', 'tenant_id', 'room_name', 'rent_amount', 'utility_bill', 'internet_bill', 'active_yn'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function activeTenant()
    {
        return $this->tenant()->where('is_active', true);
    }
}
