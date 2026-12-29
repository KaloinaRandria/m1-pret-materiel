<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller {
    public function liste() : void {
       $q = $this->request->get('q');
       $equipements = Equipement::tous($q);
       $this->vue('liste',['q'=>$q,'equipements'=>$equipements],'Équipements');
    }

    public function detail(int $id) : void {
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            $this->erreur(404, 'Équipement introuvable');
        }
        $prets = Pret::deEquipement($id);
        $classe = classe_etat($equipement['etat']);
        $this->vue('detail',['equipement'=>$equipement, 'prets'=>$prets, 'classe'=>$classe],'Détail');
    }
}