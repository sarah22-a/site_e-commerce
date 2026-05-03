<?php
$items = $items ?? [];
$totals = $totals ?? ['subtotal' => 0, 'shipping' => 0, 'total' => 0, 'count' => 0];
?>

<section class="section">
    <div class="section__head">
        <h2>Votre panier</h2>
        <div class="muted">Ajoutez, supprimez ou ajustez les quantités.</div>
    </div>

    <?php if (!$items): ?>
        <div class="empty">Votre panier est vide. Explorez notre <a href="index.php?r=catalog">catalogue</a>.</div>
    <?php else: ?>
        <div class="cart">
            <div class="cart__items">
                <?php foreach ($items as $item): ?>
                    <div class="cartitem">
                        <div class="cartitem__media">
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['name']) ?>">
                            <?php else: ?>
                                <div class="pcard__placeholder small">Bijou</div>
                            <?php endif; ?>
                        </div>
                        <div class="cartitem__body">
                            <div class="cartitem__top">
                                <div>
                                    <div class="cartitem__name">
                                        <a href="index.php?r=product&id=<?= (int)$item['id'] ?>">
                                            <?= e($item['name'] ?? '') ?>
                                        </a>
                                    </div>
                                    <div class="muted"><?= e(ucfirst((string)($item['type'] ?? '')) ) ?></div>
                                </div>
                                <div class="cartitem__price"><?= money((float)($item['price'] ?? 0)) ?></div>
                            </div>

                            <div class="cartitem__bottom">
                                <form method="post" action="index.php?r=cart_update" class="inline-form cartitem__qty">
                                    <input type="hidden" name="csrf_token" value="<?= e(Auth::csrfToken()) ?>">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <label class="field">
                                        <span>Qté</span>
                                        <input type="number" name="quantity" min="1" max="99" value="<?= (int)$item['quantity'] ?>">
                                    </label>
                                    <button class="btn btn--ghost btn--small" type="submit">Mettre à jour</button>
                                </form>

                                <form method="post" action="index.php?r=cart_remove" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= e(Auth::csrfToken()) ?>">
                                    <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                    <button class="btn btn--danger btn--small" type="submit">Supprimer</button>
                                </form>

                                <div class="cartitem__line">
                                    Sous-total: <strong><?= money((float)($item['line_total'] ?? 0)) ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <aside class="cart__summary">
                <div class="summarycard">
                    <h3>Récapitulatif</h3>
                    <div class="summaryrow">
                        <span>Sous-total</span>
                        <span><?= money((float)$totals['subtotal']) ?></span>
                    </div>
                    <div class="summaryrow">
                        <span>Livraison</span>
                        <span><?= money((float)$totals['shipping']) ?></span>
                    </div>
                    <div class="summaryrow summaryrow--total">
                        <span>Total</span>
                        <span><?= money((float)$totals['total']) ?></span>
                    </div>
                    <a class="btn btn--primary btn--full" href="index.php?r=checkout">Passer au paiement</a>
                    <div class="muted small">Paiement simulé uniquement (aucune transaction réelle).</div>
                </div>
            </aside>
        </div>
    <?php endif; ?>
</section>

