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
    <h2 class="mb-3">Nouveau prêt</h2>
    <form action="#" method="post">
        <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="emprunteur" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select id="equipement" class="form-select" name="equipement">
                <option value="VP-001">Vidéoprojecteur</option>
                <option value="VP-002">Appareil Photo</option>
                <option value="VP-003">Cable HDMI</option>
                <option value="VP-004">Rallonge</option>
            </select>
        </div>

        <div class="row mb-3 g-3">
            <div class="col-md">
                <label for="date_sortie" class="form-label">Date de sortie</label>
                <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
            </div>
            <div class="col-md">
                <label for="date_retour" class="form-label">Retour prévu</label>
                <input type="date" class="form-control" id="date_retour" name="date_retour" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea id="remarques" class="form-control" name="remarques" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
</main>
<footer class="container py-3 border-top mt-auto">
    <p class="text-secondary text-center">© 2026 ITUniversity</p>
</footer>
</body>
</html>