<?php

namespace App\Support;

use App\Models\Document;
use App\Models\LogEvenement;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class WorkspaceUi
{
    public function notifications(Utilisateur $user): Collection
    {
        $items = collect();

        if ($user->hasRole('Administrateur')) {
            $pending = Document::where('statut', Document::STATUS_SAISI)->count();
            $logsToday = LogEvenement::whereDate('dateHeure', today())->count();

            if ($pending > 0) {
                $items->push($this->summaryItem(
                    'Revue en attente',
                    $pending.' document(s) attendent une revue juridique.',
                    route('reviews.index'),
                    'scale',
                    'amber'
                ));
            }

            if ($logsToday > 0) {
                $items->push($this->summaryItem(
                    'Activite du jour',
                    $logsToday.' evenement(s) ont ete journalises aujourd hui.',
                    route('audit.index'),
                    'activity',
                    'blue'
                ));
            }
        }

        if ($user->hasRole('Gestionnaire de Saisie')) {
            $rejected = Document::where('gestionnaire_id', $user->id)
                ->where('statut', Document::STATUS_REJETE)
                ->count();
            $validated = Document::where('gestionnaire_id', $user->id)
                ->where('statut', Document::STATUS_VALIDE)
                ->count();

            if ($rejected > 0) {
                $items->push($this->summaryItem(
                    'Corrections requises',
                    $rejected.' document(s) ont ete rejetes et doivent etre corriges.',
                    route('documents.index'),
                    'alert-triangle',
                    'red'
                ));
            }

            if ($validated > 0) {
                $items->push($this->summaryItem(
                    'Documents valides',
                    $validated.' document(s) sont prets pour archivage.',
                    route('documents.index'),
                    'badge-check',
                    'green'
                ));
            }
        }

        if ($user->hasRole('Responsable Juridique')) {
            $toReview = Document::where('statut', Document::STATUS_SAISI)
                ->whereNull('responsable_id')
                ->count();

            if ($toReview > 0) {
                $items->push($this->summaryItem(
                    'A analyser',
                    $toReview.' document(s) attendent une prise en charge.',
                    route('reviews.index'),
                    'kanban-square',
                    'amber'
                ));
            }
        }

        if ($user->hasRole('Archiviste')) {
            $toArchive = Document::where('statut', Document::STATUS_VALIDE)->count();

            if ($toArchive > 0) {
                $items->push($this->summaryItem(
                    'Scellement requis',
                    $toArchive.' document(s) valides attendent l archivage definitif.',
                    route('archives.index'),
                    'shield-plus',
                    'blue'
                ));
            }
        }

        if ($user->hasRole('Auditeur')) {
            $rejected = Document::where('statut', Document::STATUS_REJETE)->count();

            if ($rejected > 0) {
                $items->push($this->summaryItem(
                    'Points de controle',
                    $rejected.' document(s) rejetes meritent une verification.',
                    route('audit.security'),
                    'scan-search',
                    'red'
                ));
            }
        }

        if ($user->hasRole('Client')) {
            $ready = Document::where('client_id', $user->id)
                ->whereIn('statut', [Document::STATUS_VALIDE, Document::STATUS_ARCHIVE])
                ->count();

            if ($ready > 0) {
                $items->push($this->summaryItem(
                    'Dossiers disponibles',
                    $ready.' dossier(s) peuvent etre consultes dans votre espace.',
                    route('client.documents.index'),
                    'gallery-vertical-end',
                    'green'
                ));
            }
        }

        $recentLogs = LogEvenement::with(['document', 'utilisateur'])
            ->whereHas('document', function (Builder $query) use ($user) {
                $this->constrainDocuments($query, $user);
            })
            ->orderByDesc('dateHeure')
            ->limit(4)
            ->get()
            ->map(function (LogEvenement $log) {
                $document = $log->document;

                return [
                    'title' => $log->action,
                    'body' => ($document ? 'DOC-'.str_pad((string) $document->id, 5, '0', STR_PAD_LEFT).' - '.$document->titre : 'Document indisponible'),
                    'href' => $document ? route('documents.show', $document) : route('dashboard'),
                    'icon' => 'history',
                    'tone' => 'slate',
                    'time' => optional($log->dateHeure)?->diffForHumans(),
                ];
            });

        return $items
            ->merge($recentLogs)
            ->unique(fn (array $item) => $item['title'].'|'.$item['body'].'|'.$item['href'])
            ->take(8)
            ->values();
    }

    public function helpLinks(Utilisateur $user): array
    {
        $links = [
            [
                'title' => 'Rechercher rapidement',
                'copy' => 'Utilisez Ctrl + K pour focaliser la recherche globale.',
                'href' => route('workspace.search'),
            ],
            [
                'title' => 'Mettre a jour mon profil',
                'copy' => 'Nom, email et mot de passe sont accessibles depuis le profil.',
                'href' => route('profile.edit'),
            ],
        ];

        if ($user->hasRole('Gestionnaire de Saisie')) {
            $links[] = [
                'title' => 'Creer un document',
                'copy' => 'Saisie unitaire avec client, auditeur et piece jointe.',
                'href' => route('documents.create'),
            ];
        }

        if ($user->hasRole('Responsable Juridique')) {
            $links[] = [
                'title' => 'Ouvrir le kanban',
                'copy' => 'Prenez en charge les documents en attente de revue.',
                'href' => route('reviews.index'),
            ];
        }

        if ($user->hasRole('Archiviste')) {
            $links[] = [
                'title' => 'Consulter le vault',
                'copy' => 'Parcourez les archives scellees et le plan de retention.',
                'href' => route('archives.vault'),
            ];
        }

        if ($user->hasRole('Auditeur')) {
            $links[] = [
                'title' => 'Voir le journal d audit',
                'copy' => 'Accedez au flux des evenements et a l export CSV.',
                'href' => route('audit.index'),
            ];
        }

        if ($user->hasRole('Client')) {
            $links[] = [
                'title' => 'Suivre mes dossiers',
                'copy' => 'Ouvrez la galerie et la timeline client.',
                'href' => route('client.documents.index'),
            ];
        }

        if ($user->hasRole('Administrateur')) {
            $links[] = [
                'title' => 'Explorer les archives',
                'copy' => 'Utilisez les filtres et l export CSV de l explorateur global.',
                'href' => route('admin.explorer'),
            ];
        }

        return $links;
    }

    public function searchDocuments(Utilisateur $user, string $term): Collection
    {
        $term = trim($term);

        if ($term === '') {
            return collect();
        }

        $query = Document::with(['gestionnaire', 'client', 'responsable', 'archiviste']);
        $this->constrainDocuments($query, $user);

        $query->where(function (Builder $builder) use ($term) {
            $builder
                ->where('titre', 'like', '%'.$term.'%')
                ->orWhere('description', 'like', '%'.$term.'%')
                ->orWhere('type', 'like', '%'.$term.'%');

            if (is_numeric($term)) {
                $builder->orWhere('id', (int) $term);
            }
        });

        return $query
            ->orderByDesc('dateCreation')
            ->limit(25)
            ->get();
    }

    public function constrainDocuments(Builder $query, Utilisateur $user): Builder
    {
        if ($user->hasRole('Administrateur') || $user->hasRole('Responsable Juridique')) {
            return $query;
        }

        if ($user->hasRole('Gestionnaire de Saisie')) {
            return $query->where('gestionnaire_id', $user->id);
        }

        if ($user->hasRole('Archiviste')) {
            return $query->whereIn('statut', [Document::STATUS_VALIDE, Document::STATUS_ARCHIVE]);
        }

        if ($user->hasRole('Auditeur')) {
            return $query->where('statut', Document::STATUS_ARCHIVE);
        }

        if ($user->hasRole('Client')) {
            return $query
                ->where('client_id', $user->id)
                ->whereIn('statut', [Document::STATUS_VALIDE, Document::STATUS_ARCHIVE]);
        }

        return $query->whereRaw('1 = 0');
    }

    private function summaryItem(string $title, string $body, string $href, string $icon, string $tone): array
    {
        return [
            'title' => $title,
            'body' => $body,
            'href' => $href,
            'icon' => $icon,
            'tone' => $tone,
            'time' => 'Maintenant',
        ];
    }
}
