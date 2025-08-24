<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $table = 'agent';
    protected $primaryKey = 'ID_AGENT';

    protected $fillable = [
        'MATRICULE_AGENT',
        'NOM_AGENT',
        'PRENOMS_AGENT',
        'TEL_AGENT',
        'EMAIL_AGENT',
        'ADRESSE_AGENT',
        'POSTE_AGENT',
        'DATE_PRISE_SERVICE',
        'STATUT_AGENT',
    ];

    public function listeQrs()
    {
        return $this->hasMany(ListeQr::class, 'ID_AGENT');
    }


    public function presences()
    {
        return $this->hasMany(Presence::class, 'ID_AGENT', 'ID_AGENT');
    }
}
