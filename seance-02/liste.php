<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM equipements";
$parametres = [];
if ($q !== '') {
    $sql .= " WHERE designation LIKE ?";
    $parametres[] = "%$q%";
}
$sql .= " ORDER BY reference";

$query = $pdo->prepare($sql);
$query->execute($parametres);
$equipements = $query->fetchAll();

$titre = 'Équipements';
$page = 'liste';

require __DIR__ . '/inc/header.php';
?>
<main class="container my-5">
        <h2 class="mb-3">Équipements</h2>

        <form method="get" action="liste.php" class="d-flex gap-2 mb-3">
            <input type="search" name="q" class="form-control" value="<?= e($q) ?>">
            <button class="btn btn-primary">Rechercher</button>
        </form>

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
<?php require __DIR__ . '/inc/footer.php'; ?>
