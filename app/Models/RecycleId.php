<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecycleId extends Model
{
    use HasFactory;

    protected $table = 'recycle_ids';

    protected $casts = [
        'slave_ids' => 'array',
        'completed_at' => 'datetime',
    ];
}

