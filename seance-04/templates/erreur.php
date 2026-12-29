<div class="text-center py-5">

    <h2 class="text-danger">
        Erreur <?= (int) $code ?>
    </h2>

    <p class="lead">
        <?= e($message) ?>
    </p>

    <a href="<?= e(url('/')) ?>" class="btn btn-primary">
        Retour à l'accueil
    </a>

</div>
