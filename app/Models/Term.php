<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    public function generation()
    {
        return $this->belongsTo(Generation::class);
    }
}
