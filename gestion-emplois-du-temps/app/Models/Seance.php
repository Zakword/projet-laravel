<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    protected $fillable = [
        'module_id', 'professeur_id', 'groupe_id', 'salle_id',
        'date', 'heure_debut', 'heure_fin'
    ];

    public function module() { return $this->belongsTo(Module::class); }
    public function professeur() { return $this->belongsTo(Professeur::class); }
    public function groupe() { return $this->belongsTo(Groupe::class); }
    public function salle() { return $this->belongsTo(Salle::class); }
}