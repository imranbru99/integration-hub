<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    protected $table = 'integrations';

    protected $fillable = ['service', 'status', 'last_sync', 'note'];

    protected $casts = ['last_sync' => 'datetime'];
}
