<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ListeQR extends Model
{
     use HasFactory;

    protected $table = 'liste_qr'; // Nom exact de ta table

    protected $primaryKey = 'ID_QR'; // Ta clé primaire personnalisée


    protected $fillable = [
        'CODE_QR',
        'DATE',
    ];




      public function agent()
    {
        return $this->belongsTo(Agent::class, 'ID_AGENT');
    }
}
