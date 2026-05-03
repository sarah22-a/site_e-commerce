<?php
$product = $product ?? null;
?>

<?php if (!$product): ?>
    <div class="empty">Produit introuvable.</div>
<?php else: ?>
    <section class="section">
        <div class="product">
            <div class="product__media">
                <?php if (!empty($product['image_url'])): ?>
                    <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['name']) ?>">
                <?php else: ?>
                    <div class="pcard__placeholder">Bijou</div>
                <?php endif; ?>
                <?php if (!empty($product['is_new'])): ?>
                    <span class="pill pill--new">Nouveauté</span>
                <?php endif; ?>
            </div>

            <div class="product__info">
                <div class="breadcrumb muted">
                    <a href="index.php?r=home">Accueil</a> / <span><?= e(ucfirst((string)$product['type'])) ?></span>
                </div>

                <h1 class="product__title"><?= e($product['name']) ?></h1>
                <div class="product__price"><?= money((float)$product['price']) ?></div>

                <?php if (!empty($product['avg_rating'])): ?>
                    <div class="stars">
                        Note moyenne:
                        <strong><?= number_format((float)$product['avg_rating'], 1, '.', ',') ?>/5</strong>
                        <span class="muted">(<?= (int)($product['reviews_count'] ?? 0) ?> avis)</span>
                    </div>
                <?php endif; ?>

                <p class="product__desc"><?= e($product['description'] ?? '') ?></p>

                <div class="product__purchase">
                    <form method="post" action="index.php?r=cart_add" class="addform inline-form">
                        <input type="hidden" name="csrf_token" value="<?= e(Auth::csrfToken()) ?>">
                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                        <label class="field">
                            <span>Quantité</span>
                            <input type="number" name="quantity" min="1" max="99" value="1">
                        </label>
                        <button class="btn btn--primary" type="submit">Ajouter au panier</button>
                    </form>
                    <div class="muted">Paiement simulé à l'étape “Checkout”.</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--two">
        <div>
            <h2 class="section__title">Avis clients</h2>
            <div class="reviewlist">
                <?php if (!$reviews): ?>
                    <div class="empty">Aucun avis pour le moment.</div>
                <?php else: ?>
                    <?php foreach ($reviews as $r): ?>
                        <article class="review">
                            <div class="review__head">
                                <div class="review__user"><?= e($r['user_name'] ?? 'Client') ?></div>
                                <div class="review__rating">
                                    Note: <strong><?= (int)$r['rating'] ?>/5</strong>
                                </div>
                            </div>
                            <div class="review__comment"><?= nl2br(e($r['comment'] ?? '')) ?></div>
                            <div class="review__date muted"><?= e($r['created_at'] ?? '') ?></div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <h2 class="section__title">Laisser un avis</h2>

            <?php if (!Auth::check()): ?>
                <div class="cardbox">
                    <p class="muted">Connectez-vous pour ajouter un avis.</p>
                    <a class="btn btn--primary" href="index.php?r=login">Connexion</a>
                </div>
            <?php else: ?>
                <form method="post" action="index.php?r=review_add" class="cardbox">
                    <input type="hidden" name="csrf_token" value="<?= e(Auth::csrfToken()) ?>">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">

                    <label class="field">
                        <span>Note (1-5)</span>
                        <select name="rating">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <option value="<?= $i ?>"><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </label>

                    <label class="field">
                        <span>Commentaire</span>
                        <textarea name="comment" rows="5" placeholder="Votre avis..."></textarea>
                    </label>

                    <button class="btn btn--primary" type="submit">Publier</button>
                </form>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

