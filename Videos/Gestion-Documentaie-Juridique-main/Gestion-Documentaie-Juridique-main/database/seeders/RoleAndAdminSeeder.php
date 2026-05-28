<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\LogEvenement;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndAdminSeeder extends Seeder
{
    private const USERS = [
        [
            'nom' => 'Admin Systeme',
            'email' => 'admin@ged-juridique.com',
            'password' => 'password',
            'role' => 'Administrateur',
        ],
        [
            'nom' => 'Gestionnaire Demo',
            'email' => 'gestionnaire@ged-juridique.com',
            'password' => 'password',
            'role' => 'Gestionnaire de Saisie',
        ],
        [
            'nom' => 'Responsable Demo',
            'email' => 'responsable@ged-juridique.com',
            'password' => 'password',
            'role' => 'Responsable Juridique',
        ],
        [
            'nom' => 'Archiviste Demo',
            'email' => 'archiviste@ged-juridique.com',
            'password' => 'password',
            'role' => 'Archiviste',
        ],
        [
            'nom' => 'Auditeur Demo',
            'email' => 'auditeur@ged-juridique.com',
            'password' => 'password',
            'role' => 'Auditeur',
        ],
        [
            'nom' => 'Client Demo',
            'email' => 'client@ged-juridique.com',
            'password' => 'password',
            'role' => 'Client',
        ],
    ];

    private const ROLE_TABLES = [
        'Administrateur' => 'administrateurs',
        'Gestionnaire de Saisie' => 'gestionnaire_de_saisies',
        'Responsable Juridique' => 'responsable_juridiques',
        'Archiviste' => 'archivistes',
        'Auditeur' => 'auditeurs',
        'Client' => 'consultant_clients',
    ];

    private const DEMO_DOCUMENTS = [
        'Contrat de prestation - Brouillon' => [
            'description' => 'Document en attente de revue juridique.',
            'path' => 'documents/contrat-prestation-brouillon.pdf',
            'statut' => Document::STATUS_SAISI,
            'type' => 'Contrat',
            'date_offset' => '-2 days',
            'responsable' => false,
            'archiviste' => false,
            'logs' => [
                [
                    'role' => 'Gestionnaire de Saisie',
                    'action' => 'Creation',
                    'details' => 'Document cree et transmis pour revue.',
                    'date_offset' => '-2 days',
                ],
            ],
        ],
        'Convention de service - Validee' => [
            'description' => 'Document pret pour archivage.',
            'path' => 'documents/convention-service-validee.pdf',
            'statut' => Document::STATUS_VALIDE,
            'type' => 'Convention',
            'date_offset' => '-1 day',
            'responsable' => true,
            'archiviste' => false,
            'logs' => [
                [
                    'role' => 'Gestionnaire de Saisie',
                    'action' => 'Creation',
                    'details' => 'Document cree par le gestionnaire.',
                    'date_offset' => '-28 hours',
                ],
                [
                    'role' => 'Responsable Juridique',
                    'action' => 'Validation',
                    'details' => 'Document valide par le responsable juridique.',
                    'date_offset' => '-1 day',
                ],
            ],
        ],
        'Accord cadre - Archive' => [
            'description' => 'Document deja archive avec son historique.',
            'path' => 'documents/accord-cadre-archive.pdf',
            'statut' => Document::STATUS_ARCHIVE,
            'type' => 'Accord',
            'date_offset' => '-4 days',
            'responsable' => true,
            'archiviste' => true,
            'logs' => [
                [
                    'role' => 'Gestionnaire de Saisie',
                    'action' => 'Creation',
                    'details' => 'Document cree par le gestionnaire.',
                    'date_offset' => '-4 days',
                ],
                [
                    'role' => 'Responsable Juridique',
                    'action' => 'Validation',
                    'details' => 'Document valide avant archivage.',
                    'date_offset' => '-3 days',
                ],
                [
                    'role' => 'Archiviste',
                    'action' => 'Archivage Definitif',
                    'details' => 'Document archive definitivement.',
                    'date_offset' => '-2 days',
                ],
            ],
        ],
        'Avenant maintenance - Brouillon' => [
            'description' => 'Avenant prepare pour un contrat de maintenance annuel.',
            'path' => 'documents/avenant-maintenance-brouillon.pdf',
            'statut' => Document::STATUS_SAISI,
            'type' => 'Avenant',
            'date_offset' => '-6 hours',
            'responsable' => false,
            'archiviste' => false,
            'logs' => [
                [
                    'role' => 'Gestionnaire de Saisie',
                    'action' => 'Creation',
                    'details' => 'Avenant depose pour revue.',
                    'date_offset' => '-6 hours',
                ],
            ],
        ],
        'Note de conformite - Brouillon' => [
            'description' => 'Synthese des points de conformite a verifier avant signature.',
            'path' => 'documents/note-conformite-brouillon.pdf',
            'statut' => Document::STATUS_SAISI,
            'type' => 'Note',
            'date_offset' => '-3 hours',
            'responsable' => false,
            'archiviste' => false,
            'logs' => [
                [
                    'role' => 'Gestionnaire de Saisie',
                    'action' => 'Creation',
                    'details' => 'Note preparee pour revue interne.',
                    'date_offset' => '-3 hours',
                ],
            ],
        ],
        'Contrat cadre IT - Valide' => [
            'description' => 'Contrat valide et en attente de scellement.',
            'path' => 'documents/contrat-cadre-it-valide.pdf',
            'statut' => Document::STATUS_VALIDE,
            'type' => 'Contrat',
            'date_offset' => '-5 days',
            'responsable' => true,
            'archiviste' => false,
            'logs' => [
                [
                    'role' => 'Gestionnaire de Saisie',
                    'action' => 'Creation',
                    'details' => 'Version finale soumise.',
                    'date_offset' => '-5 days -4 hours',
                ],
                [
                    'role' => 'Responsable Juridique',
                    'action' => 'Validation',
                    'details' => 'Contrat valide sans reserve.',
                    'date_offset' => '-5 days',
                ],
            ],
        ],
        'Protocole de partenariat - Rejete' => [
            'description' => 'Document retourne pour correction sur les clauses de responsabilite.',
            'path' => 'documents/protocole-partenariat-rejete.pdf',
            'statut' => Document::STATUS_REJETE,
            'type' => 'Protocole',
            'date_offset' => '-7 days',
            'responsable' => true,
            'archiviste' => false,
            'logs' => [
                [
                    'role' => 'Gestionnaire de Saisie',
                    'action' => 'Creation',
                    'details' => 'Protocole transmis pour revue.',
                    'date_offset' => '-7 days -2 hours',
                ],
                [
                    'role' => 'Responsable Juridique',
                    'action' => 'Rejet',
                    'details' => 'Corrections requises sur les clauses de responsabilite.',
                    'date_offset' => '-7 days',
                ],
            ],
        ],
        'Convention fournisseur - Validee' => [
            'description' => 'Convention fournisseur approuvee pour la prochaine phase d achat.',
            'path' => 'documents/convention-fournisseur-validee.pdf',
            'statut' => Document::STATUS_VALIDE,
            'type' => 'Convention',
            'date_offset' => '-8 days',
            'responsable' => true,
            'archiviste' => false,
            'logs' => [
                [
                    'role' => 'Gestionnaire de Saisie',
                    'action' => 'Creation',
                    'details' => 'Convention consolidee puis soumise.',
                    'date_offset' => '-8 days -3 hours',
                ],
                [
                    'role' => 'Responsable Juridique',
                    'action' => 'Validation',
                    'details' => 'Convention validee apres verification.',
                    'date_offset' => '-8 days',
                ],
            ],
        ],
        'PV conseil - Archive' => [
            'description' => 'Proces-verbal archive avec historique complet.',
            'path' => 'documents/pv-conseil-archive.pdf',
            'statut' => Document::STATUS_ARCHIVE,
            'type' => 'Proces-verbal',
            'date_offset' => '-12 days',
            'responsable' => true,
            'archiviste' => true,
            'logs' => [
                [
                    'role' => 'Gestionnaire de Saisie',
                    'action' => 'Creation',
                    'details' => 'Proces-verbal saisi et consolide.',
                    'date_offset' => '-12 days -6 hours',
                ],
                [
                    'role' => 'Responsable Juridique',
                    'action' => 'Validation',
                    'details' => 'Proces-verbal valide pour archive.',
                    'date_offset' => '-12 days',
                ],
                [
                    'role' => 'Archiviste',
                    'action' => 'Archivage Definitif',
                    'details' => 'Proces-verbal verse au coffre-fort.',
                    'date_offset' => '-11 days',
                ],
            ],
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (array_keys(self::ROLE_TABLES) as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);
        }

        $users = [];

        foreach (self::USERS as $definition) {
            $user = Utilisateur::updateOrCreate(
                ['email' => $definition['email']],
                [
                    'nom' => $definition['nom'],
                    'motDePasse' => Hash::make($definition['password']),
                ],
            );

            $user->syncRoles([$definition['role']]);
            $this->syncRoleTable($user->id, $definition['role']);

            $users[$definition['role']] = $user;
        }

        $this->seedSampleDocuments($users);
    }

    private function syncRoleTable(int $userId, string $role): void
    {
        foreach (self::ROLE_TABLES as $roleName => $table) {
            DB::table($table)->where('utilisateur_id', $userId)->delete();

            if ($roleName === $role) {
                DB::table($table)->updateOrInsert(
                    ['utilisateur_id' => $userId],
                    ['utilisateur_id' => $userId],
                );
            }
        }
    }

    private function seedSampleDocuments(array $users): void
    {
        foreach (self::DEMO_DOCUMENTS as $title => $definition) {
            $document = $this->upsertDemoDocument($title, $definition, $users);

            LogEvenement::where('document_id', $document->id)->delete();

            foreach ($definition['logs'] as $entry) {
                $this->createLog(
                    $document,
                    $users[$entry['role']],
                    $entry['action'],
                    $entry['details'],
                    now()->modify($entry['date_offset']),
                );
            }
        }
    }

    private function createLog(Document $document, Utilisateur $user, string $action, string $details, $date): void
    {
        LogEvenement::create([
            'action' => $action,
            'dateHeure' => $date,
            'details' => $details,
            'adresseIP' => '127.0.0.1',
            'utilisateur_id' => $user->id,
            'document_id' => $document->id,
        ]);
    }

    private function upsertDemoDocument(string $title, array $definition, array $users): Document
    {
        Storage::disk('local')->put($definition['path'], $this->demoPdf($title, $definition['description']));

        return Document::updateOrCreate(
            ['titre' => $title],
            [
                'description' => $definition['description'],
                'cheminFichier' => $definition['path'],
                'dateCreation' => now()->modify($definition['date_offset']),
                'statut' => $definition['statut'],
                'type' => $definition['type'],
                'gestionnaire_id' => $users['Gestionnaire de Saisie']->id,
                'responsable_id' => $definition['responsable'] ? $users['Responsable Juridique']->id : null,
                'archiviste_id' => $definition['archiviste'] ? $users['Archiviste']->id : null,
                'auditeur_id' => $users['Auditeur']->id,
                'client_id' => $users['Client']->id,
            ],
        );
    }

    private function demoPdf(string $title, string $description): string
    {
        $title = $this->escapePdfText($title);
        $description = $this->escapePdfText($description);

        return "%PDF-1.4\n"
            ."1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n"
            ."2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj\n"
            ."3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources<< /Font<< /F1 5 0 R >> >> >>endobj\n"
            ."4 0 obj<< /Length 121 >>stream\n"
            ."BT\n/F1 18 Tf\n50 780 Td\n({$title}) Tj\n0 -28 Td\n/F1 12 Tf\n({$description}) Tj\nET\n"
            ."endstream\nendobj\n"
            ."5 0 obj<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>endobj\n"
            ."xref\n0 6\n0000000000 65535 f \n"
            ."0000000010 00000 n \n0000000063 00000 n \n0000000122 00000 n \n0000000248 00000 n \n0000000419 00000 n \n"
            ."trailer<< /Root 1 0 R /Size 6 >>\nstartxref\n489\n%%EOF";
    }

    private function escapePdfText(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }
}
