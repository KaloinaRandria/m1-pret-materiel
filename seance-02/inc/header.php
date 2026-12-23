<?php
/** @var string $titre  défini par la page avant le require */
/** @var string $page   nom du lien actif : accueil, liste ou formulaire */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title><?= e($titre) ?> | Prêt de matériel</title>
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
                    <li class="nav-item"><a class="nav-link <?= $page === 'accueil' ? 'active' : '' ?>" <?= $page === 'accueil' ? 'aria-current="page"' : '' ?> href="index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link <?= $page === 'liste' ? 'active' : '' ?>" <?= $page === 'liste' ? 'aria-current="page"' : '' ?> href="liste.php">Équipements</a></li>
                    <li class="nav-item"><a class="nav-link <?= $page === 'formulaire' ? 'active' : '' ?>" <?= $page === 'formulaire' ? 'aria-current="page"' : '' ?> href="formulaire.php">Nouveau prêt</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
