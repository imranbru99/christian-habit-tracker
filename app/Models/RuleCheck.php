<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RuleCheck extends Model
{
    protected $table = 'rule_checks';

    protected $fillable = ['rule_name', 'checked_on', 'kept', 'slip', 'streak', 'sphere', 'examen'];

    protected $casts = ['checked_on' => 'date', 'kept' => 'boolean'];
}
