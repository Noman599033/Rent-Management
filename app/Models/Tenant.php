<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone', 'nid_path', 'use_internet', 'internet_bill',
        'advance_amount', 'previous_due', 'move_in_date', 'is_active'
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
