<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/archive.php';
require __DIR__ . '/includes/hunt.php';
$slug = selected_slug();
$article = null; $rows = []; $error = '';
try {
    if ($slug !== '') {
        $q = db()->prepare('SELECT slug,title,category,summary,body,image_path,image_alt,published_at FROM arena_articles WHERE slug = ? AND published = 1');
        $q->execute([$slug]);
        $article = $q->fetch() ?: null;
        if (!$article) { http_response_code(404); }
    } else {
        $rows = db()->query('SELECT slug,title,category,summary,image_path,image_alt,published_at FROM arena_articles WHERE published = 1 ORDER BY published_at DESC,slug ASC LIMIT 100')->fetchAll();
    }
} catch (Throwable $ex) { $error = unavailable_message(); }
page_start($article ? $article['title'] : 'Raven archive','Published articles on responsible security research and defensive engineering.','articles.php',$slug==='');
?>
<main id="main-content" class="shell inner-page">
<?php error_notice($error); ?>
<?php if ($article): ?>
<a class="back-link" href="articles.php">← Raven archive</a>
<header class="page-heading"><p class="eyebrow"><?= e($article['category']) ?></p><h1><?= e($article['title']) ?></h1><p><?= e($article['summary']) ?></p></header>
<div class="content-layout"><article class="content-panel prose archive-detail"><img class="detail-art" src="<?= e(archive_image($article)) ?>" alt="<?= e($article['image_alt']) ?>" width="550" height="464"><p class="small-note">Published <?= e(substr($article['published_at'],0,10)) ?> UTC</p><?php foreach (preg_split('/\R{2,}/', $article['body']) ?: [] as $paragraph): ?><p><?= nl2br(e($paragraph),false) ?></p><?php endforeach; ?></article>
<aside class="content-aside"><div class="content-panel"><h2>Raven archive</h2><p>Explore original notes from Valhalla Security Labs.</p><a class="text-link" href="articles.php">More articles →</a></div><?php if ($article['slug']==='safer-media') { egg_fragment_comment('egg-forge',2); } if ($article['slug']==='guarding-the-gates') { case_door('s1-access-article','A sealed editorial record'); } ?></aside></div>
<?php elseif ($slug !== '' && !$error): ?><header class="page-heading"><h1>Article not found.</h1><p>This article is not published or does not exist.</p></header><a class="arena-btn arena-btn-outline" href="articles.php">Return to archive</a>
<?php else: ?>
<header class="page-heading"><p class="eyebrow">Knowledge archive</p><h1>Raven <span>archive.</span></h1><p>Field notes, original articles and defensive engineering insights.</p></header>
<div class="archive-grid"><?php foreach ($rows as $row): ?><article class="system-card archive-card"><img src="<?= e(archive_image($row)) ?>" alt="<?= e($row['image_alt']) ?>" width="550" height="464" loading="lazy" decoding="async"><div class="archive-card-body"><p class="eyebrow"><?= e($row['category']) ?></p><h2><?= e($row['title']) ?></h2><p><?= e($row['summary']) ?></p><a class="arena-btn arena-btn-outline" href="articles.php?slug=<?= e(rawurlencode($row['slug'])) ?>">Read article →</a></div></article><?php endforeach; ?></div>
<?php if (!$rows && !$error): ?><p>The archive is awaiting its first publication.</p><?php endif; ?>
<div class="space-top"><?php case_door('s1-query-vault','An unfiled audit memorandum'); ?></div>
<?php endif; ?>
</main>
<?php page_end(); ?>
