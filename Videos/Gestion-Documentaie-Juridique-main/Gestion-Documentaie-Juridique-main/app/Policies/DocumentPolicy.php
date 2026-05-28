<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\Utilisateur;

class DocumentPolicy
{
    public function before(Utilisateur $user, string $ability): ?bool
    {
        return $user->hasRole('Administrateur') ? true : null;
    }

    public function view(Utilisateur $user, Document $document): bool
    {
        if ($user->hasRole('Gestionnaire de Saisie')) {
            return $document->gestionnaire_id === $user->id;
        }

        if ($user->hasRole('Responsable Juridique')) {
            return true;
        }

        if ($user->hasRole('Archiviste')) {
            return in_array($document->statut, [Document::STATUS_VALIDE, Document::STATUS_ARCHIVE], true);
        }

        if ($user->hasRole('Auditeur')) {
            return $document->statut === Document::STATUS_ARCHIVE;
        }

        if ($user->hasRole('Client')) {
            return $document->client_id === $user->id
                && in_array($document->statut, [Document::STATUS_VALIDE, Document::STATUS_ARCHIVE], true);
        }

        return false;
    }

    public function update(Utilisateur $user, Document $document): bool
    {
        return $user->hasRole('Gestionnaire de Saisie')
            && $document->gestionnaire_id === $user->id
            && $document->canBeEdited();
    }

    public function delete(Utilisateur $user, Document $document): bool
    {
        return $user->hasRole('Gestionnaire de Saisie')
            && $document->gestionnaire_id === $user->id
            && $document->canBeDeleted();
    }

    public function review(Utilisateur $user, Document $document): bool
    {
        return $user->hasRole('Responsable Juridique') && $document->canBeReviewed();
    }

    public function archive(Utilisateur $user, Document $document): bool
    {
        return $user->hasRole('Archiviste') && $document->canBeArchived();
    }
}
