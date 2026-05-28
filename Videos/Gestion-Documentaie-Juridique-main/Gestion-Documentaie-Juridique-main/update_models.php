<?php
$classes = ['Administrateur', 'Archiviste', 'ResponsableJuridique', 'GestionnaireDeSaisie', 'Auditeur', 'ConsultantClient'];
foreach ($classes as $c) {
    file_put_contents(__DIR__ . "/app/Models/$c.php", "<?php\n\nnamespace App\Models;\n\nclass $c extends Utilisateur\n{\n    // Méthodes spécifiques à l'acteur selon le diagramme\n}\n");
}
echo "Done";
