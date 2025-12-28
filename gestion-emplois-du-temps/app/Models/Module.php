<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['nom', 'volume_horaire'];

    public function seances()
    {
        return $this->hasMany(Seance::class);
    }
}