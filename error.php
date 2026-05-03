<?php
$title = $title ?? 'Erreur';
$message = $message ?? 'Une erreur est survenue.';
$code = (int)($code ?? 500);
$ctaRoute = $ctaRoute ?? 'home';
$ctaLabel = $ctaLabel ?? 'Retour à l\'accueil';
?>

<section class="section">
    <div class="error-page">
        <div class="error-page__badge">Erreur <?= $code ?></div>
        <h1 class="error-page__title"><?= e((string)$title) ?></h1>
        <p class="error-page__text"><?= e((string)$message) ?></p>
        <div class="error-page__actions">
            <a class="btn btn--primary" href="index.php?r=<?= e((string)$ctaRoute) ?>"><?= e((string)$ctaLabel) ?></a>
            <a class="btn btn--ghost" href="index.php?r=catalog">Voir le catalogue</a>
        </div>
    </div>
</section>

