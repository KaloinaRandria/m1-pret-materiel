<?php
 $chemin = chemin_courant();
/** @var string $titre  défini par la page avant le require */
/** @var string $contenu   html de la page, produit par vue() */
?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
        <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
    </head>
<body class="d-flex flex-column min-vh-100">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<header>
    <nav class="navbar navbar-expand-sm bg-body-tertiary">
        <div class="container">
            <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="nav-pills navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link <?= $chemin === '/' ? 'active' : '' ?>"  href="<?= e(url('/')) ?>">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link <?= str_starts_with($chemin,'/equipements') ? 'active' : '' ?>"  href="<?= e(url('/equipements')) ?>">Équipements</a></li>
                    <li class="nav-item"><a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>"  href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<?= $contenu ?>
<footer class="container py-3 border-top mt-auto">
    <p class="text-secondary text-center">© 2026 ITUniversity</p>
</footer>
</body>
</html>

