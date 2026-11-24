<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $guarded = [];

    protected $casts = ['is_custom' => 'boolean', 'is_active' => 'boolean', 'fee' => 'decimal:2'];
}
