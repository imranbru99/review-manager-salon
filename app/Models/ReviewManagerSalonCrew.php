<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerSalonCrew extends Model
{
    protected $table = 'b0723_crew';

    protected $fillable = ['role_title', 'hired_on', 'active_crew', 'skill_name', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
