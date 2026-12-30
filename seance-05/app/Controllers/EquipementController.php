<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController {
    public function liste() : void {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
       $equipements = Equipement::tous($recherche);
       afficher('liste',['q'=>$recherche,'equipements'=>$equipements],'Équipements');
    }

    public function detail(string $id) : void {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            erreur(404, 'Équipement introuvable');
        }
        $prets = Pret::deEquipement($id);
        $classe = classe_etat($equipement['etat']);
        afficher('detail',['equipement'=>$equipement, 'prets'=>$prets, 'classe'=>$classe],'Détail');
    }
}