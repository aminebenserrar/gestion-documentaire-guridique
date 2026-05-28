<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\LogEvenement;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $role = $user->rolePrincipal();

        return match ($role) {
            'Administrateur'         => app(AdminUserController::class)->commandCenter(),
            'Gestionnaire de Saisie' => $this->saisieDashboard($user),
            'Responsable Juridique'  => $this->juridiqueDashboard($user),
            'Archiviste'             => app(ArchiveController::class)->vault($request),
            'Auditeur'               => app(AuditController::class)->security(),
            'Client'                 => app(ClientController::class)->index($request),
            default                  => view('dashboard', ['stats' => [], 'recentDocuments' => collect()]),
        };
    }

    private function saisieDashboard(Utilisateur $user): View
    {
        $base = Document::where('gestionnaire_id', $user->id);

        $counters = [
            'today'   => (clone $base)->whereDate('dateCreation', today())->count(),
            'week'    => (clone $base)->whereBetween('dateCreation', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'pending' => (clone $base)->where('statut', Document::STATUS_SAISI)->count(),
            'rejected'=> (clone $base)->where('statut', Document::STATUS_REJETE)->count(),
            'archived'=> (clone $base)->where('statut', Document::STATUS_ARCHIVE)->count(),
        ];

        $weekTarget = 50;
        $weekDone = $counters['week'];
        $weekPct = (int) min(100, $weekTarget ? round($weekDone / $weekTarget * 100) : 0);

        // 14 derniers jours
        $days = collect(range(13, 0))->map(function ($i) {
            $d = now()->subDays($i);
            return ['date' => $d->format('Y-m-d'), 'label' => $d->translatedFormat('D')];
        });
        $byDay = (clone $base)->where('dateCreation', '>=', now()->subDays(14))->get()
            ->groupBy(fn ($d) => optional($d->dateCreation)->format('Y-m-d'));
        $series = $days->map(fn ($d) => [
            'label'   => $d['label'],
            'saisis'  => isset($byDay[$d['date']]) ? $byDay[$d['date']]->count() : 0,
            'valides' => isset($byDay[$d['date']]) ? $byDay[$d['date']]->where('statut', Document::STATUS_VALIDE)->count() : 0,
        ]);

        $activities = LogEvenement::with(['document', 'utilisateur'])
            ->where('utilisateur_id', $user->id)
            ->orderByDesc('dateHeure')
            ->limit(10)
            ->get();

        return view('dashboards.saisie', compact('counters', 'weekTarget', 'weekDone', 'weekPct', 'series', 'activities'));
    }

    private function juridiqueDashboard(Utilisateur $user): View
    {
        // Same data set as kanban index — re-use ReviewController data.
        return app(ReviewController::class)->index(request());
    }
}
