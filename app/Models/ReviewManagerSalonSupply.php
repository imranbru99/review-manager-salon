<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerSalonSupply extends Model
{
    protected $table = 'b0723_supply';

    protected $fillable = ['item_name', 'next_delivery', 'preferred', 'contract_until', 'quality_ok', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
