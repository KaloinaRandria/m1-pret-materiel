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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Équipements | Prêt de matériel</title>
</head>
<body class="d-flex flex-column min-vh-100">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<header>
    <nav class="navbar navbar-expand-sm bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="nav-pills navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Équipements</a></li>
                    <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main class="container my-5">
    <a class="btn btn-secondary" href="liste.php">Retour à la liste</a>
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
    <ul>
        <?php if(empty($prets)) : ?>
            <p>Aucun prêt</p>
        <?php endif; ?>

        <?php foreach ($prets as $pret) : ?>
        <li>
            <?= e($pret['emprunteur']) ?> (<?= e($pret['email']) ?>)
            · sortie : <?= e($pret['date_sortie']) ?>
            · retour prévu : <?= e($pret['date_retour_prevue']) ?>
            <?php if (!empty($pret['remarques'])): ?>
                · remarques : <?= e($pret['remarques']) ?>
            <?php endif;
             if (!empty($pret['date_retour_effective'])): ?>
            . retour effective : <?= e($pret['date_retour_effective']) ?>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ul>
</main>
<footer class="container py-3 border-top mt-auto">
    <p class="text-secondary text-center">© 2026 ITUniversity</p>
</footer>
</body>
</html>