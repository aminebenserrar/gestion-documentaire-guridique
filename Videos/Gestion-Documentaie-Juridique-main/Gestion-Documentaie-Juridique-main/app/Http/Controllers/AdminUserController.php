<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreManagedUserRequest;
use App\Http\Requests\UpdateManagedUserRequest;
use App\Models\Document;
use App\Models\LogEvenement;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminUserController extends Controller
{
    /**
     * System Command Center.
     */
    public function commandCenter(): View
    {
        $totalUsers   = Utilisateur::count();
        $totalDocs    = Document::count();
        $archivedDocs = Document::where('statut', Document::STATUS_ARCHIVE)->count();
        $totalLogs    = LogEvenement::count();

        // 12 derniers mois
        $months = collect(range(11, 0))->map(function ($i) {
            $d = now()->subMonths($i);
            return ['key' => $d->format('Y-m'), 'label' => $d->translatedFormat('M')];
        });

        $byStatus = [
            'SAISI'   => Document::where('statut', Document::STATUS_SAISI)->count(),
            'VALIDE'  => Document::where('statut', Document::STATUS_VALIDE)->count(),
            'ARCHIVE' => $archivedDocs,
            'REJETE'  => Document::where('statut', Document::STATUS_REJETE)->count(),
        ];

        $monthlyArchive = Document::where('statut', Document::STATUS_ARCHIVE)
            ->get()
            ->groupBy(fn ($d) => optional($d->dateCreation)->format('Y-m') ?? '—');

        $series = $months->map(fn ($m) => [
            'label' => $m['label'],
            'count' => isset($monthlyArchive[$m['key']]) ? $monthlyArchive[$m['key']]->count() : 0,
        ]);

        // Heatmap : 7×26 cells (random fallback if low data)
        $heat = [];
        $logsByDay = LogEvenement::where('dateHeure', '>=', now()->subDays(182))
            ->get()
            ->groupBy(fn ($l) => optional($l->dateHeure)->format('Y-m-d'));
        for ($w = 25; $w >= 0; $w--) {
            for ($d = 0; $d < 7; $d++) {
                $date = now()->subWeeks($w)->startOfWeek()->addDays($d)->format('Y-m-d');
                $n = isset($logsByDay[$date]) ? $logsByDay[$date]->count() : 0;
                $level = $n === 0 ? 0 : ($n < 5 ? 1 : ($n < 15 ? 2 : ($n < 30 ? 3 : 4)));
                $heat[] = $level;
            }
        }

        return view('admin.command-center', compact(
            'totalUsers', 'totalDocs', 'archivedDocs', 'totalLogs',
            'series', 'byStatus', 'heat'
        ));
    }

    /**
     * Explorateur global des archives.
     */
    public function explorer(Request $request): View
    {
        $q = $this->explorerQuery($request);

        $documents = $q->orderByDesc('dateCreation')->limit(50)->get();
        $types     = Document::query()->select('type')->distinct()->pluck('type')->filter()->values();

        return view('admin.explorer', compact('documents', 'types'));
    }

    public function exportExplorer(Request $request): StreamedResponse
    {
        $documents = $this->explorerQuery($request)
            ->orderByDesc('dateCreation')
            ->get();

        return response()->streamDownload(function () use ($documents) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['ID', 'Titre', 'Description', 'Type', 'Statut', 'Gestionnaire', 'Client', 'Date creation']);

            foreach ($documents as $document) {
                fputcsv($handle, [
                    $document->id,
                    $document->titre,
                    $document->description,
                    $document->type,
                    $document->statut,
                    $document->gestionnaire?->nom,
                    $document->client?->nom,
                    optional($document->dateCreation)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, 'explorateur-documents.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function index(): View
    {
        $users = Utilisateur::with('roles')->orderBy('nom')->get();

        return view('admin.users.index', [
            'users' => $users,
            'counts' => [
                'total' => $users->count(),
                'roles' => $users->groupBy(fn ($u) => $u->getRoleNames()->first() ?? '—')->map->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => Utilisateur::availableRoles(),
        ]);
    }

    public function store(StoreManagedUserRequest $request): RedirectResponse
    {
        Utilisateur::createManagedUser($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur cree.');
    }

    public function edit(Utilisateur $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => Utilisateur::availableRoles(),
        ]);
    }

    public function update(UpdateManagedUserRequest $request, Utilisateur $user): RedirectResponse
    {
        if ($request->user()->is($user) && $request->input('role') !== 'Administrateur') {
            return back()
                ->withErrors(['role' => 'Vous ne pouvez pas retirer votre propre role administrateur.'])
                ->withInput();
        }

        $user->updateManagedUser($request->validated());

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Utilisateur mis a jour.');
    }

    private function explorerQuery(Request $request)
    {
        $q = Document::with(['gestionnaire', 'responsable', 'archiviste', 'client']);

        if ($request->filled('statut')) {
            $q->where('statut', $request->statut);
        }

        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }

        if ($request->filled('from')) {
            $q->whereDate('dateCreation', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $q->whereDate('dateCreation', '<=', $request->to);
        }

        if ($request->filled('search')) {
            $q->where('titre', 'like', '%'.$request->search.'%');
        }

        return $q;
    }
}
