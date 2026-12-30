<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);

Flight::map('notFound', function () {
    // appelle erreur() avec le bon code et un message
    erreur(404, "Page introuvable");
});

Flight::map('error', function (Throwable $e) {
    $ligne = date('Y-m-d H:i:s') . ' ' . get_class($e) . ' : ' . $e->getMessage()
        . ' (' . $e->getFile() . ':' . $e->getLine() . ")\n";
    error_log($ligne, 3, RACINE . '/data/erreurs.log');

    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    erreur(500, 'Une erreur est survenue. Réessayez plus tard.');
});

Flight::route('GET /panne', function () {
    throw new Exception('panne de test');
});