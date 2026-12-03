<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerSalonCash extends Model
{
    protected $table = 'b0723_cash';

    protected $fillable = ['payer_name', 'net_amount', 'chase_on', 'receipt_sent', 'currency_code', 'late_fee'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
