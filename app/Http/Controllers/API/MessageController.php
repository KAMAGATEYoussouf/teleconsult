<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Utilisateur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    // GET /api/messages — liste des conversations
    public function conversations(Request $request): JsonResponse
    {
        $moi = $request->user()->id;

        $messages = Message::where('expediteur_id', $moi)
            ->orWhere('destinataire_id', $moi)
            ->with('expediteur:id,nom,prenom,photo_profil,role', 'destinataire:id,nom,prenom,photo_profil,role')
            ->orderByDesc('date_envoi')
            ->get()
            ->unique(function ($m) use ($moi) {
                $ids = [$m->expediteur_id, $m->destinataire_id];
                sort($ids);
                return implode('-', $ids);
            })
            ->values();

        return response()->json($messages);
    }

    // GET /api/messages/{utilisateur} — fil de discussion
    public function thread(Request $request, Utilisateur $utilisateur): JsonResponse
    {
        $moi = $request->user()->id;

        $messages = Message::where(function ($q) use ($moi, $utilisateur) {
                $q->where('expediteur_id', $moi)->where('destinataire_id', $utilisateur->id);
            })
            ->orWhere(function ($q) use ($moi, $utilisateur) {
                $q->where('expediteur_id', $utilisateur->id)->where('destinataire_id', $moi);
            })
            ->with('expediteur:id,nom,prenom,photo_profil')
            ->orderBy('date_envoi')
            ->get();

        // Marquer les messages reçus comme lus
        Message::where('expediteur_id', $utilisateur->id)
               ->where('destinataire_id', $moi)
               ->where('est_lu', false)
               ->update(['est_lu' => true]);

        return response()->json($messages);
    }

    // POST /api/messages
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'destinataire_id' => 'required|exists:utilisateurs,id',
            'contenu'         => 'required|string|max:2000',
        ]);

        abort_if($request->destinataire_id === $request->user()->id, 422, 'Impossible de s\'envoyer un message à soi-même.');

        $message = Message::create([
            'expediteur_id'   => $request->user()->id,
            'destinataire_id' => $request->destinataire_id,
            'contenu'         => $request->contenu,
            'date_envoi'      => now(),
        ]);

        return response()->json(
            $message->load('expediteur:id,nom,prenom,photo_profil'),
            201
        );
    }

    // GET /api/messages/non-lus — nombre de messages non lus
    public function nonLus(Request $request): JsonResponse
    {
        $count = Message::where('destinataire_id', $request->user()->id)
            ->where('est_lu', false)
            ->count();

        return response()->json(['non_lus' => $count]);
    }
}
