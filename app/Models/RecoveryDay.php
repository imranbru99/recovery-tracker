<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecoveryDay extends Model
{
    protected $table = 'recovery_days';

    protected $fillable = ['for_date', 'soreness', 'slept', 'train', 'note'];

    protected $casts = ['for_date' => 'date', 'slept' => 'boolean', 'train' => 'boolean'];
}
