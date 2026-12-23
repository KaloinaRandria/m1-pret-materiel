<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();

$titre = 'Accueil';
$page = 'accueil';

require __DIR__ . '/inc/header.php';
?>
<main class="container my-5">
    <div class="row g-3">
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Équipements</h5>
                    <p class="card-text">Consulter le matériel et son état</p>
                    <a href="../liste.php" class="btn btn-primary">Voir</a>
                </div>
            </div>
        </div>

        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Nouveau prêt</h5>
                    <a href="../formulaire.php" class="btn btn-success">Enregistrer le pret</a>
                </div>
            </div>
        </div>
    </div>



</main>
<?php require __DIR__ . '/inc/footer.php'; ?>