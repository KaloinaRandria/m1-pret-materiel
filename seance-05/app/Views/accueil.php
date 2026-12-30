<main class="container my-5">
    <div class="row g-3">
        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Équipements</h5>
                    <p class="card-text">Consulter le matériel et son état</p>
                    <a href="<?= e(url('/equipements')) ?>" class="btn btn-primary">Voir</a>
                </div>
            </div>
        </div>

        <div class="col-md">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Nouveau prêt</h5>
                    <a href="<?= e(url('/prets/nouveau')) ?>" class="btn btn-success">Enregistrer le pret</a>
                </div>
            </div>
        </div>
    </div>
</main>
