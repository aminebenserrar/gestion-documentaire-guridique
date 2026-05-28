<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    /**
     * Galerie des dossiers : grandes cartes en lecture seule.
     */
    public function index(Request $request): View
    {
        $documents = Document::with(['gestionnaire', 'responsable', 'archiviste'])
            ->where('client_id', $request->user()->id)
            ->whereIn('statut', [Document::STATUS_VALIDE, Document::STATUS_ARCHIVE])
            ->orderByDesc('dateCreation')
            ->get();

        return view('clients.index', [
            'documents' => $documents,
            'counters'  => [
                'total'   => $documents->count(),
                'valide'  => $documents->where('statut', Document::STATUS_VALIDE)->count(),
                'archive' => $documents->where('statut', Document::STATUS_ARCHIVE)->count(),
            ],
        ]);
    }

    /**
     * Timeline d'un dossier client.
     */
    public function timeline(Request $request, ?Document $document = null): View
    {
        // Par défaut : prendre le document le plus récent du client
        if (!$document || !$document->exists) {
            $document = Document::with(['gestionnaire', 'responsable', 'archiviste', 'historique.utilisateur'])
                ->where('client_id', $request->user()->id)
                ->orderByDesc('dateCreation')
                ->first();
        } else {
            abort_unless($document->client_id === $request->user()->id, 403);
            $document->load(['gestionnaire', 'responsable', 'archiviste', 'historique.utilisateur']);
        }

        return view('clients.timeline', [
            'document' => $document,
        ]);
    }
}
