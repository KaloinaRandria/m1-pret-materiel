<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée');
}

$pdo = connecter();
$pret =(int) ($_POST['pret_id'] ?? 0);


$requete = $pdo->prepare("SELECT * FROM prets WHERE id = ?");
$requete->execute([$pret]);
$pret = $requete->fetch();
if ($pret === false) {
    http_response_code(404);
    exit('Prêt introuvable');
}
$date_retour = date('Y-m-d');
if (empty($pret['date_retour_effective'])) {
    try {
        $pdo->beginTransaction();
        $maj_pret = $pdo->prepare("UPDATE prets 
            SET date_retour_effective = ? 
            WHERE id = ?");
        $maj_pret->execute([$date_retour, $pret['id']]);

        $maj_etat_equipement = $pdo->prepare("UPDATE equipements
            SET etat = 'Disponible' 
            WHERE id = ?");
        $maj_etat_equipement->execute([$pret['equipement_id']]);

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollback();
        throw $e;
    }
}

header("Location: detail.php?id=" . $pret['equipement_id']);
exit();

