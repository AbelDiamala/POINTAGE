<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agent;
use App\Models\Qr;
use App\Models\Rfid;
use App\Models\Pointage;
use App\Models\ListeQR;
use App\Models\Presence;
use Carbon\Carbon;

class PointeurController extends Controller
{
    public function index()
    {
        return view('pointage.pointeur');
    }




   

public function verifierQR(Request $request)
{
    $code = $request->query('code');

    // Recherche le QR et l'agent associé
    $qr = ListeQR::with('agent')->where('CODE_QR', $code)->first();

    if (!$qr || !$qr->agent) {
        // QR inconnu
        return response()->json([
            'status' => 'inconnu',
            'message' => 'QR code inconnu'
        ]);
    }

    $agent = $qr->agent;

    // Vérifier si l'agent a déjà pointé aujourd'hui
    $today = Carbon::today()->toDateString();

    $dejaPointé = Presence::where('ID_AGENT', $agent->ID_AGENT)
                    ->whereDate('DATE_PRESENCE', $today)
                    ->exists();

    if ($dejaPointé) {
    $presence = Presence::where('ID_AGENT', $agent->ID_AGENT)
                        ->whereDate('DATE_PRESENCE', $today)
                        ->first();

    return response()->json([
        'status' => 'deja_pointé',
        'message' => 'Vous avez déjà pointé aujourd\'hui',
        'agent' => [
            'matricule'      => $agent->MATRICULE_AGENT,
            'nom'            => $agent->NOM_AGENT,
            'prenoms'        => $agent->PRENOMS_AGENT,
            'poste'          => $agent->POSTE_AGENT ?? '',
            'heure_arrivee'  => $presence->HEURE_ARRIVEE ?? ''
        ]
    ]);
}


    // Enregistrer la présence
    Presence::create([
        'ID_AGENT'      => $agent->ID_AGENT,
        'DATE_PRESENCE' => Carbon::now()->format('Y-m-d'),
        'HEURE_ARRIVEE' => Carbon::now()->format('H:i:s'),
        'STATUT'        => 'PRÉSENT'
    ]);

    // Retourner les infos de l'agent
    return response()->json([
        'status' => 'present',
        'agent' => [
            'matricule' => $agent->MATRICULE_AGENT,
            'nom'       => $agent->NOM_AGENT,
            'prenoms'   => $agent->PRENOMS_AGENT,
            'poste'     => $agent->POSTE_AGENT ?? '',
            'tel'       => $agent->TEL_AGENT ?? '',
            'email'     => $agent->EMAIL_AGENT ?? ''
        ]
    ]);
}






    public function store(Request $request)
    {
        $request->validate([
            'method' => 'required|in:qr,rfid',
            'code'   => 'required'
        ]);

        $agent = null;

        if ($request->method === 'qr') {
            $qr = Qr::where('code_qr', $request->code)->first();
            $agent = $qr?->agent;
        } elseif ($request->method === 'rfid') {
            $rfid = Rfid::where('code_rfid', $request->code)->first();
            $agent = $rfid?->agent;
        }

        if (!$agent) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Aucun agent trouvé pour ce code'
            ]);
        }

        $pointage = Pointage::create([
            'agent_id'     => $agent->id,
            'date_pointage'=> now(),
            'type'         => 'entrée', // tu peux gérer entrée/sortie dynamiquement
            'methode'      => $request->method
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => "Pointage enregistré",
            'agent'   => $agent->nom . " " . $agent->prenom,
            'heure'   => $pointage->date_pointage->format('H:i:s')
        ]);
    }







}
