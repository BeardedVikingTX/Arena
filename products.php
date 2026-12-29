<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/archive.php';
require __DIR__ . '/includes/hunt.php';
$slug = selected_slug();
$product = null; $rows = []; $error = '';
try {
    if ($slug !== '') {
        $q = db()->prepare('SELECT slug,sku,name,category,description,image_path,image_alt,demo_price,stock_qty FROM arena_products WHERE slug = ? AND published = 1');
        $q->execute([$slug]);
        $product = $q->fetch() ?: null;
        if (!$product) { http_response_code(404); }
    } else {
        $rows = db()->query('SELECT slug,sku,name,category,description,image_path,image_alt,demo_price,stock_qty FROM arena_products WHERE published = 1 ORDER BY name LIMIT 100')->fetchAll();
    }
} catch (Throwable $ex) { $error = unavailable_message(); }
page_start($product ? $product['name'] : 'Forge inventory','Explore the fictional Valhalla Security Labs product catalog.','products.php',$slug==='');
?>
<main id="main-content" class="shell inner-page">
<?php error_notice($error); ?>
<?php if ($product): ?>
<a class="back-link" href="products.php">← Forge inventory</a><header class="page-heading"><p class="eyebrow"><?= e($product['category']) ?> · <?= e($product['sku']) ?></p><h1><?= e($product['name']) ?></h1><p>Fictional collectible · Display only</p></header>
<div class="content-layout"><article class="content-panel archive-detail"><img class="detail-art" src="<?= e(archive_image($product)) ?>" alt="<?= e($product['image_alt']) ?>" width="550" height="464"><h2>Item description</h2><p><?= e($product['description']) ?></p></article><aside class="content-aside"><div class="content-panel"><h2>Inventory</h2><div class="stats-grid product-stats"><div class="stat-card"><span>Demo credits</span><strong><?= e(number_format((float)$product['demo_price'],2)) ?></strong></div><div class="stat-card"><span>Demo stock</span><strong><?= e((int)$product['stock_qty']) ?></strong></div></div><p class="small-note">No orders, payments or actual merchandise are processed.</p></div><?php if ($product['slug']==='field-ledger') { case_door('s1-access-product','A quartermaster’s misplaced audit note'); } ?><?php if ($product['slug']==='forge-mug'): ?><details class="rune-secret archive-door"><summary>ᛟ Inspect the maker’s mark</summary><p class="mono">EGG{FORGE_SECRET_942}</p></details><?php endif; ?></aside></div>
<?php elseif ($slug !== '' && !$error): ?><header class="page-heading"><h1>Item not found.</h1></header><a class="arena-btn arena-btn-outline" href="products.php">Return to inventory</a>
<?php else: ?>
<header class="page-heading"><p class="eyebrow">The forge · Demo inventory</p><h1>Forge <span>inventory.</span></h1><p>Discover fictional collectibles from the Valhalla realms. Items are database-backed demo records, not a real store.</p></header>
<div class="archive-grid"><?php foreach ($rows as $row): ?><article class="system-card archive-card"><img src="<?= e(archive_image($row)) ?>" alt="<?= e($row['image_alt']) ?>" width="550" height="464" loading="lazy" decoding="async"><div class="archive-card-body"><p class="eyebrow"><?= e($row['category']) ?> · <?= e($row['sku']) ?></p><h2><?= e($row['name']) ?></h2><p><?= e($row['description']) ?></p><p class="mono"><?= e(number_format((float)$row['demo_price'],2)) ?> demo credits · <?= e((int)$row['stock_qty']) ?> stock</p><a class="arena-btn arena-btn-outline" href="products.php?slug=<?= e(rawurlencode($row['slug'])) ?>">Inspect item →</a></div></article><?php endforeach; ?></div>
<?php if (!$rows && !$error): ?><p>The forge inventory is currently empty.</p><?php endif; ?>
<?php endif; ?>
</main>
<?php page_end(); ?>
