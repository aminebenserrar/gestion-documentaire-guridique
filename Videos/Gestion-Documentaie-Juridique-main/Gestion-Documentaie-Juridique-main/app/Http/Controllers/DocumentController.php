<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\Document;
use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $base = Document::with(['responsable', 'archiviste', 'client'])
            ->where('gestionnaire_id', $request->user()->id);

        $allDocuments = (clone $base)->orderByDesc('dateCreation')->get();

        $counters = [
            'total'   => $allDocuments->count(),
            'saisi'   => $allDocuments->where('statut', Document::STATUS_SAISI)->count(),
            'valide'  => $allDocuments->where('statut', Document::STATUS_VALIDE)->count(),
            'archive' => $allDocuments->where('statut', Document::STATUS_ARCHIVE)->count(),
            'rejete'  => $allDocuments->where('statut', Document::STATUS_REJETE)->count(),
        ];

        $allowedStatuses = [
            Document::STATUS_SAISI,
            Document::STATUS_VALIDE,
            Document::STATUS_ARCHIVE,
            Document::STATUS_REJETE,
        ];

        $activeStatus = $request->query('status');

        if (! in_array($activeStatus, $allowedStatuses, true)) {
            $activeStatus = null;
        }

        $documents = $activeStatus === null
            ? $allDocuments
            : $allDocuments->where('statut', $activeStatus)->values();

        return view('documents.index', [
            'documents' => $documents,
            'counters'  => $counters,
            'activeStatus' => $activeStatus,
        ]);
    }

    public function upload(Request $request): View
    {
        return view('documents.upload', [
            'clients'   => Utilisateur::role('Client')->orderBy('nom')->get(),
            'auditeurs' => Utilisateur::role('Auditeur')->orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('documents.create', [
            'clients' => Utilisateur::role('Client')->orderBy('nom')->get(),
            'auditeurs' => Utilisateur::role('Auditeur')->orderBy('nom')->get(),
        ]);
    }

    public function store(StoreDocumentRequest $request): RedirectResponse
    {
        $document = Document::createForWorkflow(
            $request->validated(),
            $request->file('fichier'),
            $request->user(),
            $request->ip(),
        );

        return redirect()
            ->route('documents.show', $document)
            ->with('success', 'Document créé avec succès.');
    }

    public function show(Document $document): View
    {
        $this->authorize('view', $document);

        $document->load([
            'gestionnaire',
            'responsable',
            'archiviste',
            'auditeur',
            'client',
            'historique.utilisateur',
        ]);

        return view('documents.show', [
            'document' => $document,
        ]);
    }

    public function download(Document $document)
    {
        $this->authorize('view', $document);

        if ($document->cheminFichier === null || ! Storage::disk('local')->exists($document->cheminFichier)) {
            return back()->withErrors([
                'fichier' => 'Aucun fichier n est disponible pour ce document.',
            ]);
        }

        $extension = pathinfo($document->cheminFichier, PATHINFO_EXTENSION);
        $filename = Str::slug($document->titre);

        if ($extension !== '') {
            $filename .= ".{$extension}";
        }

        return Storage::disk('local')->download($document->cheminFichier, $filename);
    }

    public function edit(Document $document): View
    {
        $this->authorize('update', $document);

        return view('documents.edit', [
            'document' => $document,
            'clients' => Utilisateur::role('Client')->orderBy('nom')->get(),
            'auditeurs' => Utilisateur::role('Auditeur')->orderBy('nom')->get(),
        ]);
    }

    public function update(UpdateDocumentRequest $request, Document $document): RedirectResponse
    {
        $this->authorize('update', $document);

        $document = $document->updateForWorkflow(
            $request->validated(),
            $request->file('fichier'),
            $request->user(),
            $request->ip(),
        );

        return redirect()
            ->route('documents.show', $document)
            ->with('success', 'Document mis à jour.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $this->authorize('delete', $document);

        $document->deleteWithFile();

        return redirect()
            ->route('documents.index')
            ->with('success', 'Document supprimé.');
    }
}
