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
                <h1 class="card-title h5 mb-0">VP-001 · Vidéoprojecteur</h1>
                <span class="badge rounded-pill text-bg-success">Disponible</span>
            </div>

            <p class="card-text">Salle B12 · acheté en 2023 </p>
            <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
        </div>
    </div>
    <h2 class="h3 mt-3">Historique des prêts</h2>
    <ul>
        <li>Rakoto · 12/11 → 14/11</li>
        <li>Rasoa · 03/11 → 05/11</li>
    </ul>
</main>
<footer class="container py-3 border-top mt-auto">
    <p class="text-secondary text-center">© 2026 ITUniversity</p>
</footer>
</body>
</html>