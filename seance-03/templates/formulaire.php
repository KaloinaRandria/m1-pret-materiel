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

    <form action="<?= e(url('/prets/nouveau'))?>" method="post">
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
