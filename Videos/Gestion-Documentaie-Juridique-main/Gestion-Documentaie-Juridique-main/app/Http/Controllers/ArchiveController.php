<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArchiveController extends Controller
{
    /**
     * Salle de scellement numerique - documents valides en attente d'archivage.
     */
    public function index(): View
    {
        $documents = Document::with(['gestionnaire', 'responsable', 'client'])
            ->where('statut', Document::STATUS_VALIDE)
            ->orderByDesc('dateCreation')
            ->get();

        $sealedRecently = Document::with(['responsable', 'archiviste'])
            ->where('statut', Document::STATUS_ARCHIVE)
            ->orderByDesc('dateCreation')
            ->limit(8)
            ->get();

        return view('archives.index', compact('documents', 'sealedRecently'));
    }

    /**
     * Vue drive : dossiers par annee puis par categorie.
     */
    public function vault(Request $request): View
    {
        $year = $request->query('year');

        $base = Document::query()->where('statut', Document::STATUS_ARCHIVE);
        $yearExpression = $this->yearExtractionExpression($base->getConnection()->getDriverName());

        $years = (clone $base)
            ->selectRaw("{$yearExpression} as y, COUNT(*) as n")
            ->groupByRaw($yearExpression)
            ->orderByRaw("{$yearExpression} desc")
            ->get();

        $query = (clone $base);
        if ($year) {
            $query->whereYear('dateCreation', $year);
        }

        $byType = (clone $query)->get()
            ->groupBy(fn ($document) => $document->type ?? 'Divers')
            ->map(fn ($documents) => $documents->count());

        $recent = (clone $query)
            ->with(['gestionnaire', 'archiviste'])
            ->orderByDesc('dateCreation')
            ->limit(20)
            ->get();

        return view('archives.vault', compact('years', 'byType', 'recent', 'year'));
    }

    /**
     * Plan de retention : timeline + table des documents proches de l'expiration.
     */
    public function retention(): View
    {
        $archived = Document::with('archiviste')
            ->where('statut', Document::STATUS_ARCHIVE)
            ->get();

        $rule = function (?string $type): int {
            $normalizedType = strtolower($type ?? '');

            if (str_contains($normalizedType, 'note') || str_contains($normalizedType, 'corresp')) {
                return 1;
            }

            if (
                str_contains($normalizedType, 'contrat')
                || str_contains($normalizedType, 'avenant')
                || str_contains($normalizedType, 'cdi')
            ) {
                return 5;
            }

            return 10;
        };

        $now = now();

        $bucketed = ['1' => 0, '5' => 0, '10' => 0];
        $upcoming = [];

        foreach ($archived as $document) {
            $years = $rule($document->type);
            $bucketed[(string) $years]++;

            $expires = optional($document->dateCreation)->copy()?->addYears($years);
            if ($expires && $expires->diffInDays($now, false) <= 90 && $expires->isAfter($now)) {
                $upcoming[] = [
                    'doc' => $document,
                    'rule' => $years,
                    'expires' => $expires,
                    'days' => (int) $now->diffInDays($expires),
                ];
            }
        }

        return view('archives.retention', [
            'bucketed' => $bucketed,
            'upcoming' => collect($upcoming)->sortBy('days')->take(20)->values(),
            'total' => $archived->count(),
        ]);
    }

    public function store(Request $request, Document $document): RedirectResponse
    {
        $this->authorize('archive', $document);

        $document->archiveBy($request->user(), $request->ip());

        return back()->with('success', 'Document archive definitivement.');
    }

    private function yearExtractionExpression(string $driver): string
    {
        return match ($driver) {
            'sqlsrv', 'mysql', 'mariadb' => 'YEAR(dateCreation)',
            'pgsql' => 'EXTRACT(YEAR FROM "dateCreation")',
            default => "strftime('%Y', dateCreation)",
        };
    }
}
