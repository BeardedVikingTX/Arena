<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$rows=[]; $error='';
try {
    // UNION ALL before aggregation avoids multiplying scores across the two award ledgers.
    // Only public handles and aggregate counts are selected; there is no private-profile data.
    $rows=db()->query("SELECT u.handle, SUM(x.awarded_points) AS points,
        SUM(CASE WHEN x.kind='ctf' THEN 1 ELSE 0 END) AS solves,
        SUM(CASE WHEN x.kind='egg' THEN 1 ELSE 0 END) AS eggs
        FROM (
          SELECT user_id, awarded_points, 'ctf' AS kind FROM arena_solves
          UNION ALL
          SELECT user_id, awarded_points, 'egg' AS kind FROM arena_egg_claims
        ) x JOIN arena_users u ON u.id=x.user_id
        GROUP BY u.id,u.handle ORDER BY points DESC,solves DESC,eggs DESC,u.handle ASC LIMIT 10")->fetchAll();
} catch (Throwable $ex) { $error=unavailable_message(); }
page_start('Hall of Renown','The ARENA top ten lifetime CTF and Easter egg players.','leaderboard.php');
?>
<main id="main-content" class="shell inner-page renown-page">
<header class="page-heading dashboard-heading"><div><p class="eyebrow">Lifetime rankings · Hall of champions</p><h1>Hall of <span>renown.</span></h1><p>Every CTF capture and Easter egg contributes to the lifetime score. The highest three take the podium.</p></div><a class="arena-btn arena-btn-primary" href="challenges.php">Enter the hunt</a></header>
<?php error_notice($error); ?>
<?php if (!$error): ?>
<section class="podium" aria-label="Top three players">
<?php foreach ([1,0,2] as $i): $row=$rows[$i]??null; $position=$i+1; ?>
<article class="podium-card podium-<?= $position ?>"><span class="podium-medal" aria-hidden="true"><?= $position===1?'ᛟ':($position===2?'ᛉ':'ᚱ') ?></span><p class="eyebrow">Rank <?= $position ?></p><h2><?= $row ? e($row['handle']) : 'Unclaimed' ?></h2><strong class="podium-points"><?= $row ? e((int)$row['points']) : '—' ?><small> XP</small></strong><p><?= $row ? e(player_rank((int)$row['points'])) : 'Awaiting a champion' ?></p><div class="podium-meta"><span><?= $row ? e((int)$row['solves']) : '—' ?> CTF</span><span><?= $row ? e((int)$row['eggs']) : '—' ?> Eggs</span></div></article>
<?php endforeach; ?>
</section>
<section class="content-panel space-top"><div class="panel-heading"><h2>The next seven</h2><span class="mono">Places 04–10</span></div><?php if(count($rows)<4): ?><div class="empty-state"><h3>More names will be forged here.</h3><p>Earn points to join the top ten.</p></div><?php else: ?><div class="table-wrap"><table class="score-table"><thead><tr><th scope="col">Place</th><th scope="col">Handle</th><th scope="col">Rank</th><th scope="col">CTF</th><th scope="col">Eggs</th><th scope="col">XP</th></tr></thead><tbody><?php foreach(array_slice($rows,3) as $i=>$row): ?><tr<?= ($_SESSION['handle']??'')===$row['handle']?' class="own-row"':'' ?>><td class="mono"><?= $i+4 ?></td><th scope="row"><?= e($row['handle']) ?></th><td><?= e(player_rank((int)$row['points'])) ?></td><td><?= e((int)$row['solves']) ?></td><td><?= e((int)$row['eggs']) ?></td><td class="points-cell"><?= e((int)$row['points']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?><p class="small-note space-top">Ties are ordered by CTF captures, then egg claims, then handle. Season Zero points are preserved.</p></section>
<?php endif; ?>
</main>
<?php page_end(); ?>
