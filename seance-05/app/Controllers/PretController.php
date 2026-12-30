<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController {
    public function formulaire() : void {
        afficher('formulaire', [
            'equipements'   => Equipement::disponibles(),      // les équipements disponibles
            'equipement_id' => (int) Flight::request()->query->equipement,
            'emprunteur'    => '',
            'email'         => '',
            'date_sortie'   => '',
            'retour_prevu'  => '',
            'remarque'      => '',
            'erreurs'       => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'equipement_id'      => (int) Flight::request()->data->equipement,
            'emprunteur'         => trim((string) (Flight::request()->data->emprunteur ?? '')),
            'email'             => trim((string) (Flight::request()->data->email ?? '')),
            'date_sortie'        => trim((string) (Flight::request()->data->date_sortie ?? '')),
            'date_retour_prevue' => trim((string) (Flight::request()->data->date_retour ?? '')),
            'remarques'          => trim((string) (Flight::request()->data->remarques ?? '')),
        ];

        $erreurs = Pret::valider($valeurs);

        if (empty($erreurs)) {
            Pret::enregistrer($valeurs);
            Flight::redirect('/equipements/' . $valeurs['equipement_id']);
            return;
        }
        afficher('formulaire', [
            'equipements'   => Equipement::disponibles(),
            'equipement_id' => $valeurs['equipement_id'],
            'emprunteur'    => $valeurs['emprunteur'],
            'email'         => $valeurs['email'],
            'date_sortie'    => $valeurs['date_sortie'],
            'retour_prevu'  => $valeurs['date_retour_prevue'],
            'remarque'      => $valeurs['remarques'],
            'erreurs'       => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retour(string $id) : void {
        $id = (int) $id;
        $equipement_id = Pret::rendre($id);
        if ($equipement_id === false) {
            erreur(404, 'Prêt introuvable');
        }
        Flight::redirect('/equipements/' . $equipement_id);
        return;
    }
}