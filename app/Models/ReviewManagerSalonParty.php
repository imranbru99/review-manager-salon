<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerSalonParty extends Model
{
    protected $table = 'b0723_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'handler_name', 'window_start', 'window_end'];

    protected $casts = ['opened_on' => 'date', 'window_start' => 'datetime', 'window_end' => 'datetime'];
}
