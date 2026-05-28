<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Kanban view : 3 columns (À RÉVISER / EN COURS D'ANALYSE / DÉCISION PRISE)
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $toReview = Document::with(['gestionnaire', 'client'])
            ->where('statut', Document::STATUS_SAISI)
            ->whereNull('responsable_id')
            ->orderByDesc('dateCreation')
            ->get();

        $inAnalysis = Document::with(['gestionnaire', 'client'])
            ->where('statut', Document::STATUS_SAISI)
            ->where('responsable_id', $user->id)
            ->orderByDesc('dateCreation')
            ->get();

        $decided = Document::with(['gestionnaire', 'client'])
            ->whereIn('statut', [Document::STATUS_VALIDE, Document::STATUS_REJETE, Document::STATUS_ARCHIVE])
            ->where('responsable_id', $user->id)
            ->orderByDesc('dateCreation')
            ->limit(20)
            ->get();

        return view('reviews.index', compact('toReview', 'inAnalysis', 'decided'));
    }

    /**
     * Split-screen revision lab for a single document.
     */
    public function lab(Document $document): View
    {
        $this->authorize('review', $document);

        $document->load(['gestionnaire', 'client', 'auditeur', 'historique.utilisateur']);

        return view('reviews.lab', compact('document'));
    }

    /**
     * Calendrier juridique - synthetic events from documents + log activity.
     */
    public function calendar(Request $request): View
    {
        $month = (int) $request->query('m', now()->month);
        $year  = (int) $request->query('y', now()->year);

        $start = now()->setDate($year, $month, 1)->startOfMonth();
        $end   = (clone $start)->endOfMonth();

        $documents = Document::with(['gestionnaire', 'client'])
            ->whereBetween('dateCreation', [$start, $end])
            ->orderBy('dateCreation')
            ->get();

        // Synthetic events keyed by day
        $events = [];
        foreach ($documents as $d) {
            $day = (int) $d->dateCreation->format('j');
            $cls = match ($d->statut) {
                Document::STATUS_SAISI   => 'b-amber',
                Document::STATUS_VALIDE  => 'b-green',
                Document::STATUS_REJETE  => 'b-red',
                Document::STATUS_ARCHIVE => 'b-navy',
                default                  => 'b-gold',
            };
            $events[$day][] = [
                'cls'   => $cls,
                'title' => mb_strimwidth($d->titre, 0, 24, '…'),
                'id'    => $d->id,
            ];
        }

        return view('reviews.calendar', [
            'events' => $events,
            'monthLabel' => $start->translatedFormat('F Y'),
            'month' => $month,
            'year'  => $year,
            'daysInMonth' => $start->daysInMonth,
            'startOffset' => (((int) $start->dayOfWeekIso) - 1), // Mon = 0
        ]);
    }

    public function approve(Request $request, Document $document): RedirectResponse
    {
        $this->authorize('review', $document);

        $data = $request->validate([
            'commentaire' => ['nullable', 'string', 'max:255'],
        ]);

        $document->approveBy($request->user(), $request->ip(), $data['commentaire'] ?? null);

        return redirect()->route('reviews.index')->with('success', 'Document validé.');
    }

    public function reject(Request $request, Document $document): RedirectResponse
    {
        $this->authorize('review', $document);

        $data = $request->validate([
            'commentaire' => ['nullable', 'string', 'max:255'],
        ]);

        $document->rejectBy($request->user(), $request->ip(), $data['commentaire'] ?? null);

        return redirect()->route('reviews.index')->with('success', 'Document rejeté.');
    }
}
