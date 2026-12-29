<main class="container my-5 text-center">
    <h1 class="h3">Erreur <?= e((string) $code) ?></h1>
    <p><?= e($message) ?></p>
    <a class="btn btn-secondary" href="<?= e(url('/equipements')) ?>">Retour à la liste</a>
</main>
