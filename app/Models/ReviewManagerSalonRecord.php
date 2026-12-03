<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerSalonRecord extends Model
{
    protected $table = 'b0723_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'channel_name', 'quantity_count', 'sequence_no'];

    protected $casts = ['retail_added' => 'boolean'];
}
