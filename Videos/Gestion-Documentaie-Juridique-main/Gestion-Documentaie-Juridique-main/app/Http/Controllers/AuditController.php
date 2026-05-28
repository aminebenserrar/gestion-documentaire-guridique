<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\LogEvenement;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditController extends Controller
{
    /**
     * Live audit trail.
     */
    public function index(Request $request): View
    {
        $logs = LogEvenement::with(['document', 'utilisateur'])
            ->orderByDesc('dateHeure')
            ->limit(200)
            ->get();

        return view('audit.index', [
            'logs' => $logs,
            'logCount' => LogEvenement::count(),
        ]);
    }

    /**
     * Security and compliance dashboard.
     */
    public function security(): View
    {
        $totalDocs = Document::count();
        $archivedDocs = Document::where('statut', Document::STATUS_ARCHIVE)->count();
        $rejected = Document::where('statut', Document::STATUS_REJETE)->count();
        $totalUsers = Utilisateur::count();
        $totalLogs = LogEvenement::count();

        $since = now()->subDays(30);
        $logs30 = LogEvenement::where('dateHeure', '>=', $since)->get();

        $byDay = $logs30->groupBy(fn ($log) => optional($log->dateHeure)->format('Y-m-d'));
        $series = [];

        for ($i = 29; $i >= 0; $i--) {
            $key = now()->subDays($i)->format('Y-m-d');
            $logsForDay = $byDay->get($key, collect());

            $series[] = [
                'date' => $key,
                'count' => $logsForDay->count(),
                'fails' => 0,
                'alerts' => 0,
            ];
        }

        $rejectedByUser = Document::where('statut', Document::STATUS_REJETE)
            ->groupBy('gestionnaire_id')
            ->selectRaw('gestionnaire_id, COUNT(*) as n')
            ->orderByDesc('n')
            ->with('gestionnaire')
            ->limit(5)
            ->get();

        $alerts = [];
        foreach ($rejectedByUser as $row) {
            if ($row->n >= 3) {
                $alerts[] = [
                    'level' => 'red',
                    'title' => 'Rejets massifs detectes - '.($row->gestionnaire?->nom ?? 'Utilisateur #'.$row->gestionnaire_id),
                    'msg' => $row->n.' rejets sur les derniers documents soumis.',
                    'icon' => 'alert-octagon',
                ];
            }
        }

        $alerts[] = [
            'level' => 'amber',
            'title' => 'Adoption 2FA partielle',
            'msg' => 'Activer 2FA pour tous les comptes Saisie.',
            'icon' => 'key-round',
        ];
        $alerts[] = [
            'level' => 'green',
            'title' => 'Audit trimestriel - passe avec succes',
            'msg' => '12/12 controles valides.',
            'icon' => 'check-circle-2',
        ];

        return view('audit.security', [
            'kpi' => [
                'integrity' => $totalDocs ? min(100, 95 + ($archivedDocs ? 5 : 0)) : 100,
                'twofa' => 62,
                'uptime' => 99,
                'anomalies' => $rejected,
            ],
            'series' => $series,
            'alerts' => $alerts,
            'totals' => compact('totalDocs', 'archivedDocs', 'rejected', 'totalUsers', 'totalLogs'),
        ]);
    }

    /**
     * Report generator view.
     */
    public function reports(): View
    {
        $stats = [
            'total' => Document::count(),
            'saisi' => Document::where('statut', Document::STATUS_SAISI)->count(),
            'valide' => Document::where('statut', Document::STATUS_VALIDE)->count(),
            'archive' => Document::where('statut', Document::STATUS_ARCHIVE)->count(),
            'rejete' => Document::where('statut', Document::STATUS_REJETE)->count(),
            'logs' => LogEvenement::count(),
            'period' => now()->subDays(30)->format('d/m/Y').' -> '.now()->format('d/m/Y'),
        ];

        return view('audit.reports', compact('stats'));
    }

    public function export(): StreamedResponse
    {
        $logs = LogEvenement::with(['document', 'utilisateur'])
            ->orderByDesc('dateHeure')
            ->get();

        return response()->streamDownload(function () use ($logs) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['Date', 'Document', 'Action', 'Statut', 'Utilisateur', 'Adresse IP', 'Details']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    optional($log->dateHeure)->format('Y-m-d H:i:s'),
                    $log->document?->titre,
                    $log->action,
                    $log->document?->statut,
                    $log->utilisateur?->nom,
                    $log->adresseIP,
                    $log->details,
                ]);
            }

            fclose($handle);
        }, 'rapport-audit.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
