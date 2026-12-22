<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();

$equipements = $pdo->query("SELECT * 
                                    FROM equipements 
                                    WHERE etat = 'Disponible' 
                                    ORDER BY reference")->fetchAll();
$equipement_id = (int) ($_GET['equipement'] ?? 0);

$emprunteur = '';
$email = '';
$date_sortie = '';
$retour_prevu = '';
$remarque = '';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement_id = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = trim($_POST['date_sortie'] ?? '');
    $retour_prevu = trim($_POST['date_retour'] ?? '');
    $remarque = trim($_POST['remarques'] ?? '');
    if (empty($emprunteur)) {
        $erreurs[] = "nom de l'emprunteur est obligatoire";
    }
    if (empty($email)) {
        $erreurs[] = "email est obligatoire";
    }
    if (empty($date_sortie)) {
        $erreurs[] = "date de sortie est obligatoire";
    }
    if (empty($retour_prevu)) {
        $erreurs[] = "retour prevu est obligatoire";
    }
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "email n'est pas valide";
    }
    if (!empty($retour_prevu) && $date_sortie > $retour_prevu) {
        $erreurs[] = "date de sortie plus grand que retour prevu";
    }


    $requete = $pdo->prepare("SELECT * FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $requete->execute([$equipement_id]);
    $equipement = $requete->fetch();
    if ($equipement === false) {
        $erreurs[] = "équipement non disponible";
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();
            $insert_prets = $pdo->prepare("INSERT INTO prets (
                   equipement_id,
                   emprunteur,
                   email,
                   date_sortie,
                   date_retour_prevue,
                   remarques)
            VALUES(?,?,?,?,?,?)");
            $insert_prets->execute([$equipement_id,
                    $emprunteur,
                    $email,
                    $date_sortie,
                    $retour_prevu,
                    $remarque]);

            $maj_etat = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $maj_etat->execute([$equipement_id]);

            $pdo->commit();

            header("Location: detail.php?id=" . $equipement_id);
            exit();
        } catch (Exception $e) {
            $pdo->rollback();
            throw $e;
        }
    }
}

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
                    <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main class="container my-5">
    <h2 class="mb-3">Nouveau prêt</h2>
    <?php if (count($erreurs) > 0): ?>
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                <?php foreach ($erreurs as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">
        <div class="mb-3">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
        </div>

        <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select id="equipement" class="form-select" name="equipement" required>
                <option value="">Choisir un equipement</option>
                <?php foreach ($equipements as $equipement): ?>
                <option value="<?= (int) $equipement['id'] ?>" <?= $equipement['id'] === $equipement_id ? 'selected' : '' ?>>
                    <?= e($equipement['designation']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row mb-3 g-3">
            <div class="col-md">
                <label for="date_sortie" class="form-label">Date de sortie</label>
                <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
            </div>
            <div class="col-md">
                <label for="date_retour" class="form-label">Retour prévu</label>
                <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($retour_prevu) ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($remarque) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
</main>
<footer class="container py-3 border-top mt-auto">
    <p class="text-secondary text-center">© 2026 ITUniversity</p>
</footer>
</body>
</html>