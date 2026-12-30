<?php
define('DB_FILE', sys_get_temp_dir() . '/pret-test-' . getmypid() . '.sqlite');
require __DIR__ . '/../config/config.php';
require RACINE . '/vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;

    if ($condition === true) {
        echo "OK     $message\n";
    } else {
        echo "ÉCHEC  $message\n";
        $echecs += 1;
    }
}

verifier(count(Equipement::tous()) === 4, 'tous() renvoie 4 équipements');
verifier(array_column(Equipement::tous('cam'), 'reference') === ['CA-007'], 'tous() filtre par désignation');
verifier(Equipement::trouver(1)['reference'] === 'VP-001', 'trouver() : id existant');
verifier(Equipement::trouver(999) === false, 'trouver() : id inexistant');
verifier(count(Equipement::disponibles()) === 2, 'disponible() renvoie 2 equipements');
$valeurs = [
    'equipement_id'      => 1,
    'emprunteur'         => 'Rakoto',
    'email'              => 'rakoto@example.com',
    'date_sortie'        => '2026-12-29',
    'date_retour_prevue' => '2027-01-05',
    'remarques'          => '',
];
verifier(Pret::valider($valeurs) === [], 'valider() accepte un prêt valide');

$email_invalide = $valeurs;
$email_invalide['email'] = 'abc';
verifier(Pret::valider($email_invalide) === ["email n'est pas valide"], 'valider() refuse un e-mail invalide');

$deja_prete = $valeurs;
$deja_prete['equipement_id'] = 2;
verifier(Pret::valider($deja_prete) === ['equipement non disponible'], 'valider() refuse un équipement déjà prêté');


Pret::enregistrer($valeurs);
verifier(Equipement::trouver(1)['etat'] === 'Prêté', "enregistrer() passe l'équipement à Prêté");

Pret::rendre(3);
verifier(Equipement::trouver(2)['etat'] === 'Disponible', "rendre() remet l'équipement à Disponible");

unlink(DB_FILE);
exit($echecs > 0 ? 1 : 0);