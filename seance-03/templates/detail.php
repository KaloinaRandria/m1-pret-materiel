<?php
require __DIR__ . '/inc/db.php';

    $pdo = connecter();
    $equipement_id = filter_var( $_GET['id'] ?? 0 ,FILTER_VALIDATE_INT);

    $requete = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
    $requete->execute([$equipement_id]);
    $equipement = $requete->fetch();

    if ($equipement === false) {
        http_response_code(404);
        echo "equipement introuvable";
        exit();
    }

    $requete_historique = $pdo->prepare("SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC ");
    $requete_historique->execute([$equipement_id]);
    $prets = $requete_historique->fetchAll();

    $classe = match ($equipement['etat']) {
        'Disponible' => 'text-bg-success',
        'En panne' => 'text-bg-danger',
        'Prêté' => 'text-bg-warning',
    } ;
$titre = 'Détail';
$page = 'liste';

require __DIR__ . '/inc/header.php';
?>
<main class="container my-5">
    <a class="btn btn-secondary" href="../liste.php">Retour à la liste</a>
    <div class="card mt-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="card-title h5 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                <span class="badge rounded-pill <?= $classe ?>"><?= e($equipement['etat']) ?></span>
            </div>

            <?php if ($equipement['etat'] == 'Disponible') : ?>
                <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary mt-3">Emprunter</a>
            <?php endif; ?>
        </div>
    </div>
    <h2 class="h3 mt-3">Historique des prêts</h2>
    <ul class="list-group">
        <?php if(empty($prets)) : ?>
            <p>Aucun prêt</p>
        <?php endif; ?>

        <?php foreach ($prets as $pret) : ?>
            <li class="list-group-item justify-content-between">
                <?= e($pret['emprunteur']) ?> (<?= e($pret['email']) ?>)
                · sortie : <?= e($pret['date_sortie']) ?>
                · retour prévu : <?= e($pret['date_retour_prevue']) ?>
                <?php if (!empty($pret['remarques'])): ?>
                    · remarques : <?= e($pret['remarques']) ?>
                <?php endif;
                if (!empty($pret['date_retour_effective'])): ?>
                    . retour effective : <?= e($pret['date_retour_effective']) ?>
                <?php endif;

                if ($equipement['etat'] !== 'Disponible' && $pret['date_retour_effective'] == null) : ?>
                    <!-- la date de retour effective est vide -->
                    <form method="post" action="../retour.php" class="d-inline ms-3">
                        <input type="hidden" name="pret_id" value="<?= (int) $pret['id']  ?>">
                        <button class="btn btn-sm btn-success">Enregistrer le retour</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
