<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT *
                                    FROM equipements 
                                    ORDER BY reference')->fetchAll();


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
        <h2 class="mb-3">Équipements</h2>
        <table class="table table-striped table-hover">
            <thead>
            <tr>
                <th>Référence</th>
                <th>Désignation</th>
                <th>État</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($equipements == null) { ?>
                <tr><td>Aucun équipement</td></tr>
            <?php } else {
                foreach ($equipements as $eq):
                    $classe = match ($eq['etat']) {
                        'Disponible' => 'text-bg-success',
                        'En panne' => 'text-bg-danger',
                        'Prêté' => 'text-bg-warning',
                    } ; ?>
                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td><span class="badge rounded-pill <?= $classe ?>"><?= e($eq['etat']) ?></span></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                    </tr>
                <?php endforeach;
            }?>
            </tbody>
        </table>
    </main>
<footer class="container py-3 border-top mt-auto">
    <p class="text-secondary text-center">© 2026 ITUniversity</p>
</footer>
</body>
</html>