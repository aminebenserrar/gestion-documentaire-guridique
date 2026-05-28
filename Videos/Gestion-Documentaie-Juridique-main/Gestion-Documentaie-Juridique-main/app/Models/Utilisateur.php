<?php

namespace App\Models;

use Database\Factories\UtilisateurFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Traits\HasRoles;

class Utilisateur extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    public const ROLE_TABLES = [
        'Administrateur' => 'administrateurs',
        'Gestionnaire de Saisie' => 'gestionnaire_de_saisies',
        'Responsable Juridique' => 'responsable_juridiques',
        'Archiviste' => 'archivistes',
        'Auditeur' => 'auditeurs',
        'Client' => 'consultant_clients',
    ];

    protected $table = 'utilisateurs';

    protected $guard_name = 'web';

    public $timestamps = false;

    protected $fillable = [
        'nom',
        'email',
        'motDePasse',
    ];

    protected $hidden = ['motDePasse'];

    protected function casts(): array
    {
        return [
            'motDePasse' => 'hashed',
        ];
    }

    protected static function newFactory(): UtilisateurFactory
    {
        return UtilisateurFactory::new();
    }

    public function getAuthPasswordName(): string
    {
        return 'motDePasse';
    }

    public function getAuthPassword(): string
    {
        return $this->motDePasse;
    }

    public function logEvenements()
    {
        return $this->hasMany(LogEvenement::class, 'utilisateur_id');
    }

    public function documentsCrees()
    {
        return $this->hasMany(Document::class, 'gestionnaire_id');
    }

    public function documentsValides()
    {
        return $this->hasMany(Document::class, 'responsable_id');
    }

    public function documentsArchives()
    {
        return $this->hasMany(Document::class, 'archiviste_id');
    }

    public function documentsAudites()
    {
        return $this->hasMany(Document::class, 'auditeur_id');
    }

    public function documentsConsultables()
    {
        return $this->hasMany(Document::class, 'client_id');
    }

    public function rolePrincipal(): ?string
    {
        return $this->getRoleNames()->first();
    }

    public static function availableRoles(): array
    {
        return array_keys(self::ROLE_TABLES);
    }

    public static function createManagedUser(array $data): self
    {
        return DB::transaction(function () use ($data) {
            $user = self::create([
                'nom' => $data['nom'],
                'email' => $data['email'],
                'motDePasse' => Hash::make($data['password']),
            ]);

            $user->syncManagedRole($data['role']);

            return $user->fresh();
        });
    }

    public function updateManagedUser(array $data): self
    {
        return DB::transaction(function () use ($data) {
            $payload = [
                'nom' => $data['nom'],
                'email' => $data['email'],
            ];

            if (! empty($data['password'])) {
                $payload['motDePasse'] = Hash::make($data['password']);
            }

            $this->update($payload);
            $this->syncManagedRole($data['role']);

            return $this->fresh();
        });
    }

    public function syncManagedRole(string $role): void
    {
        foreach (self::ROLE_TABLES as $availableRole => $table) {
            DB::table($table)->where('utilisateur_id', $this->id)->delete();

            if ($availableRole === $role) {
                DB::table($table)->updateOrInsert(
                    ['utilisateur_id' => $this->id],
                    ['utilisateur_id' => $this->id],
                );
            }
        }

        $this->syncRoles([$role]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
