<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller {
    public function formulaire() : void {
        $this->vue('formulaire', [
            'equipements'   => Equipement::disponibles(),      // les équipements disponibles
            'equipement_id' => (int) $this->request->get('equipement'),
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
            'equipement_id'      => (int) $this->request->post('equipement'),
            'emprunteur'         => $this->request->post('emprunteur'),
            'email'             => $this->request->post('email'),
            'date_sortie'        => $this->request->post('date_sortie'),
            'date_retour_prevue' => $this->request->post('date_retour'),
            'remarques'          => $this->request->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);

        if (empty($erreurs)) {
            Pret::enregistrer($valeurs);
            $this->rediriger('/equipements/' . $valeurs['equipement_id']);
        }
        $this->vue('formulaire', [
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

    public function retour(int $id) : void {
        $equipement_id = Pret::rendre($id);
        if ($equipement_id === false) {
            $this->erreur(404, 'Prêt introuvable');
        }
        $this->rediriger('/equipements/' . $equipement_id);
    }
}