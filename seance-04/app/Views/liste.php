<main class="container my-5">
        <h2 class="mb-3">Équipements</h2>

        <form method="get" action="<?= e(url('/equipements')) ?>" class="d-flex gap-2 mb-3">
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
                foreach ($equipements as $eq): ?>
                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td><span class="badge rounded-pill <?= $classe = classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . $eq['id'])) ?>">Voir</a></td>
                    </tr>
                <?php endforeach;
            }?>
            </tbody>
        </table>
    </main>

