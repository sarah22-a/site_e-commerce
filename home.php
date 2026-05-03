<?php
// Home page
$rings = $rings ?? [];
$necklaces = $necklaces ?? [];
$bracelets = $bracelets ?? [];
$newArrivals = $newArrivals ?? [];
$topPopular = $topPopular ?? [];
?>

<section class="hero">
    <div class="hero__grid">
        <div class="hero__copy">
            <div class="kicker">Bijoux fins & femininite</div>
            <h1 class="hero__title">Une elegance douce, pensee pour vous.</h1>
            <p class="hero__subtitle">
                Des pieces lumineuses en rose poudre et doré, une experience d'achat raffinée, et une attention aux details.
            </p>
            <div class="hero__cta">
                <a class="btn btn--primary" href="index.php?r=catalog">Découvrir le catalogue</a>
                <a class="btn btn--ghost" href="index.php?r=products">Voir les collections</a>
            </div>
        </div>
        <div class="hero__visual">
            <div class="glowcard">
                <div class="glowcard__title">Edition “Rose Poudre”</div>
                <div class="glowcard__line"></div>
                <div class="glowcard__text">
                    Paiement simule. Une demo premium pour presenter votre boutique et vos collections.
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section story">
    <div class="section__head">
        <h2>Notre histoire</h2>
        <a class="link" href="index.php?r=contact">Nous contacter</a>
    </div>
    <div class="story__grid">
        <div class="story__card">
            <div class="story__title">Une boutique nee d'une passion</div>
            <p class="muted">
                Eclat Prestige est ne d'une idee simple: creer des bijoux qui accompagnent les moments importants,
                avec un style delicat, feminin et intemporel.
            </p>
        </div>
        <div class="story__card">
            <div class="story__title">Des collections par intention</div>
            <p class="muted">
                Bagues pour celebrer, colliers pour illuminer, bracelets pour signer une tenue.
                Chaque piece est pensee comme un geste, pas seulement un accessoire.
            </p>
        </div>
        <div class="story__card">
            <div class="story__title">Une experience douce</div>
            <p class="muted">
                UI/UX minimaliste, animations fluides, design responsive.
                Ici tout est concu pour que votre boutique respire le luxe, sans surcharge.
            </p>
        </div>
    </div>
    <div class="story__cta">
        <a class="btn btn--primary" href="index.php?r=products">Explorer par type</a>
        <a class="btn btn--ghost" href="index.php?r=catalog&sort=nouveautes">Voir les nouveautes</a>
    </div>
</section>

<section class="section">
    <div class="section__head">
        <h2>Bagues</h2>
        <a class="link" href="index.php?r=catalog&type=bagues">Tout voir</a>
    </div>
    <div class="grid">
        <?php foreach ($rings as $product): ?>
            <?php include __DIR__ . '/components/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section__head">
        <h2>Colliers</h2>
        <a class="link" href="index.php?r=catalog&type=colliers">Tout voir</a>
    </div>
    <div class="grid">
        <?php foreach ($necklaces as $product): ?>
            <?php include __DIR__ . '/components/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section__head">
        <h2>Bracelets</h2>
        <a class="link" href="index.php?r=catalog&type=bracelets">Tout voir</a>
    </div>
    <div class="grid">
        <?php foreach ($bracelets as $product): ?>
            <?php include __DIR__ . '/components/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--split">
    <div class="split">
        <div>
            <div class="section__head">
                <h2>Nouveautés</h2>
                <a class="link" href="index.php?r=catalog&sort=nouveautes">Trier</a>
            </div>
            <div class="grid grid--compact">
                <?php foreach ($newArrivals as $product): ?>
                    <?php include __DIR__ . '/components/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div>
            <div class="section__head">
                <h2>Populaire</h2>
                <a class="link" href="index.php?r=catalog&sort=popularite">Trier</a>
            </div>
            <div class="grid grid--compact">
                <?php foreach ($topPopular as $product): ?>
                    <?php include __DIR__ . '/components/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

