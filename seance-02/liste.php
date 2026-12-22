<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT *
                                    FROM equipements 
                                    ORDER BY reference')->fetchAll();

$titre = 'Équipements';
$page = 'liste';
?>
<?php require __DIR__ . '/inc/header.php'; ?>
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
<?php require __DIR__ . '/inc/footer.php'; ?>
