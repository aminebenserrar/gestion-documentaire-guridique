<?php

namespace App\Models;

use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Document extends Model
{
    public const STATUS_SAISI = 'SAISI';
    public const STATUS_VALIDE = 'VALIDE';
    public const STATUS_ARCHIVE = 'ARCHIVE';
    public const STATUS_REJETE = 'REJETE';

    public $timestamps = false;

    protected $fillable = [
        'titre',
        'description',
        'cheminFichier',
        'dateCreation',
        'statut',
        'type',
        'gestionnaire_id',
        'responsable_id',
        'archiviste_id',
        'auditeur_id',
        'client_id',
    ];

    protected function casts(): array
    {
        return [
            'dateCreation' => 'datetime',
            'gestionnaire_id' => 'integer',
            'responsable_id' => 'integer',
            'archiviste_id' => 'integer',
            'auditeur_id' => 'integer',
            'client_id' => 'integer',
        ];
    }

    public function historique()
    {
        return $this->hasMany(LogEvenement::class, 'document_id');
    }

    public function gestionnaire()
    {
        return $this->belongsTo(Utilisateur::class, 'gestionnaire_id');
    }

    public function responsable()
    {
        return $this->belongsTo(Utilisateur::class, 'responsable_id');
    }

    public function archiviste()
    {
        return $this->belongsTo(Utilisateur::class, 'archiviste_id');
    }

    public function auditeur()
    {
        return $this->belongsTo(Utilisateur::class, 'auditeur_id');
    }

    public function client()
    {
        return $this->belongsTo(Utilisateur::class, 'client_id');
    }

    public function canBeEdited(): bool
    {
        return in_array($this->statut, [self::STATUS_SAISI, self::STATUS_REJETE], true);
    }

    public function canBeDeleted(): bool
    {
        return $this->canBeEdited();
    }

    public function canBeReviewed(): bool
    {
        return $this->statut === self::STATUS_SAISI;
    }

    public function canBeArchived(): bool
    {
        return $this->statut === self::STATUS_VALIDE;
    }

    public static function createForWorkflow(array $data, ?UploadedFile $file, Utilisateur $gestionnaire, ?string $ipAddress): self
    {
        return DB::transaction(function () use ($data, $file, $gestionnaire, $ipAddress) {
            $document = self::create([
                'titre' => $data['titre'],
                'description' => $data['description'],
                'cheminFichier' => $file ? self::storeDocumentFile($file, $data['titre']) : null,
                'dateCreation' => now(),
                'statut' => self::STATUS_SAISI,
                'type' => $data['type'],
                'gestionnaire_id' => $gestionnaire->id,
                'responsable_id' => null,
                'archiviste_id' => null,
                'auditeur_id' => $data['auditeur_id'] ?? null,
                'client_id' => $data['client_id'] ?? null,
            ]);

            $document->createLogEntry(
                $gestionnaire,
                'Creation',
                'Document cree et place en attente de revue.',
                $ipAddress,
            );

            return $document->fresh();
        });
    }

    public function updateForWorkflow(array $data, ?UploadedFile $file, Utilisateur $gestionnaire, ?string $ipAddress): self
    {
        return DB::transaction(function () use ($data, $file, $gestionnaire, $ipAddress) {
            if ($file !== null) {
                $this->deleteStoredFile($this->cheminFichier);
                $this->cheminFichier = self::storeDocumentFile($file, $data['titre']);
            }

            $this->fill([
                'titre' => $data['titre'],
                'description' => $data['description'],
                'type' => $data['type'],
                'statut' => self::STATUS_SAISI,
                'responsable_id' => null,
                'archiviste_id' => null,
                'auditeur_id' => $data['auditeur_id'] ?? null,
                'client_id' => $data['client_id'] ?? null,
            ]);

            $this->save();

            $this->createLogEntry(
                $gestionnaire,
                'Modification',
                'Document mis a jour et renvoye en revue.',
                $ipAddress,
            );

            return $this->fresh();
        });
    }

    public function deleteWithFile(): void
    {
        DB::transaction(function () {
            $this->deleteStoredFile($this->cheminFichier);
            $this->delete();
        });
    }

    public function approveBy(Utilisateur $responsable, ?string $ipAddress, ?string $commentaire = null): void
    {
        DB::transaction(function () use ($responsable, $ipAddress, $commentaire) {
            $this->update([
                'statut' => self::STATUS_VALIDE,
                'responsable_id' => $responsable->id,
            ]);

            $this->createLogEntry(
                $responsable,
                'Validation',
                $commentaire ?: 'Document valide par le responsable juridique.',
                $ipAddress,
            );
        });
    }

    public function rejectBy(Utilisateur $responsable, ?string $ipAddress, ?string $commentaire = null): void
    {
        DB::transaction(function () use ($responsable, $ipAddress, $commentaire) {
            $this->update([
                'statut' => self::STATUS_REJETE,
                'responsable_id' => $responsable->id,
                'archiviste_id' => null,
            ]);

            $this->createLogEntry(
                $responsable,
                'Rejet',
                $commentaire ?: 'Document rejete pour corrections.',
                $ipAddress,
            );
        });
    }

    public function archiveBy(Utilisateur $archiviste, ?string $ipAddress): void
    {
        DB::transaction(function () use ($archiviste, $ipAddress) {
            $hash = $this->computeHash($this->cheminFichier);

            $this->update([
                'statut' => self::STATUS_ARCHIVE,
                'archiviste_id' => $archiviste->id,
            ]);

            $details = $hash === null
                ? 'Document archive. Hash non disponible car le fichier est introuvable.'
                : "Document archive definitivement. Hash SHA-256: {$hash}.";

            $this->createLogEntry($archiviste, 'Archivage Definitif', $details, $ipAddress);
        });
    }

    private function createLogEntry(Utilisateur $user, string $action, string $details, ?string $ipAddress): void
    {
        LogEvenement::create([
            'action' => $action,
            'dateHeure' => now(),
            'details' => $details,
            'adresseIP' => $ipAddress ?: '127.0.0.1',
            'utilisateur_id' => $user->id,
            'document_id' => $this->id,
        ]);
    }

    private function computeHash(?string $path): ?string
    {
        if ($path === null || ! Storage::disk('local')->exists($path)) {
            return null;
        }

        return hash_file('sha256', Storage::disk('local')->path($path));
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path !== null && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }

    private static function storeDocumentFile(UploadedFile $file, string $title): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = Str::slug($title).'-'.now()->format('YmdHis').'.'.$extension;

        return $file->storeAs('documents', $filename);
    }
}
