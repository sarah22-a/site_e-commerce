<?php
$types = $types ?? [];
$products = $products ?? [];
$filters = $filters ?? [];
?>

<section class="section">
    <div class="section__head">
        <h2>Catalogue</h2>
        <div class="muted">Filtrez par type, prix, popularité et nouveautés.</div>
    </div>

    <form method="get" action="index.php" class="filters">
        <input type="hidden" name="r" value="catalog">

        <div class="filters__row">
            <label class="field">
                <span>Type</span>
                <select name="type">
                    <option value="">Tous</option>
                    <?php foreach ($types as $t): ?>
                        <option value="<?= e($t) ?>" <?= ($filters['type'] === $t) ? 'selected' : '' ?>>
                            <?= e(ucfirst($t)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="field">
                <span>Nouveautés</span>
                <select name="only_new">
                    <option value="" <?= empty($filters['only_new']) ? 'selected' : '' ?>>Toutes</option>
                    <option value="1" <?= !empty($filters['only_new']) ? 'selected' : '' ?>>Uniquement</option>
                </select>
            </label>

            <label class="field">
                <span>Prix min</span>
                <input type="number" step="0.01" name="min_price" value="<?= e((string)$filters['min_price']) ?>">
            </label>

            <label class="field">
                <span>Prix max</span>
                <input type="number" step="0.01" name="max_price" value="<?= e((string)$filters['max_price']) ?>">
            </label>

            <label class="field">
                <span>Popularité min</span>
                <select name="min_popularity">
                    <option value="" <?= empty($filters['min_popularity']) ? 'selected' : '' ?>>Aucune</option>
                    <?php
                    $opts = [80, 100, 120, 140];
                    $current = (string)($filters['min_popularity'] ?? '');
                    foreach ($opts as $o):
                    ?>
                        <option value="<?= $o ?>" <?= ($current !== '' && $current === (string)$o) ? 'selected' : '' ?>>
                            <?= $o ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label class="field">
                <span>Trier</span>
                <select name="sort">
                    <?php
                    $sorts = [
                        'popularite' => 'Popularité',
                        'nouveautes' => 'Nouveautés',
                        'prix_asc' => 'Prix (croissant)',
                        'prix_desc' => 'Prix (décroissant)',
                    ];
                    $currentSort = $filters['sort'] ?? 'popularite';
                    ?>
                    <?php foreach ($sorts as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= ($currentSort === $key) ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <div class="filters__actions">
            <button class="btn btn--primary" type="submit">Appliquer</button>
            <a class="btn btn--ghost" href="index.php?r=catalog">Réinitialiser</a>
        </div>
    </form>

    <div class="grid">
        <?php if (!$products): ?>
            <div class="empty">Aucun produit ne correspond à vos filtres.</div>
        <?php endif; ?>

        <?php foreach ($products as $product): ?>
            <?php include __DIR__ . '/components/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>

