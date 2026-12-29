<?php

use App\Controllers\AccueilController;
use App\Controllers\EquipementController;

return [
    ['GET', '#^/$#', [AccueilController::class, 'index']],
    ['GET', '#^/equipements$#', [EquipementController::class, 'liste']],
    ['GET', '#^/equipements/([0-9]+)$#', [EquipementController::class, 'detail']],
    ['GET', '#^/prets/nouveau$#', 'action_formulaire'],
    ['POST', '#^/prets/nouveau$#', 'action_enregistrer'],
    ['POST', '#^/prets/([0-9]+)/retour$#', 'action_retour'],
];