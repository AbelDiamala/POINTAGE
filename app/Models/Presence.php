<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Presence extends Model
{
    use HasFactory;

    protected $table = 'presence';  // Nom exact de la table

    protected $primaryKey = 'ID_PRESENCE'; // Clé primaire personnalisée

    protected $fillable = [
        'ID_AGENT',
        'DATE_PRESENCE',
        'HEURE_ARRIVEE',
        'HEURE_DEPART',
        'TERMINAL',
        'STATUT',
    ];

    // Relation avec l'agent
    public function agent()
    {
        return $this->belongsTo(Agent::class, 'ID_AGENT', 'ID_AGENT');
    }
}
