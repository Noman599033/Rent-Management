<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id', 'bill_id', 'amount', 'payment_date', 'payment_method', 'note'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }
}
