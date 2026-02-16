<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = ['property_type_id', 'property_code', 'address'];

    public function propertyType()
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
