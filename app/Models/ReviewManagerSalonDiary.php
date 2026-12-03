<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerSalonDiary extends Model
{
    protected $table = 'b0723_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'public_flag', 'next_step', 'happened_on', 'entry_body'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date'];
}
