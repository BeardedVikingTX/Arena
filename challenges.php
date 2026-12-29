<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/hunt.php';
$catalog = require __DIR__ . '/includes/challenges.php';
$tiers = ['Simple','Medium','Hard','Extreme'];
$solved = []; $notice = '';
if (isset($_SESSION['uid'])) {
    try { $solved = array_column(player_solves((int) $_SESSION['uid']), 'awarded_points', 'challenge_id'); }
    catch (Throwable $ex) { $notice = unavailable_message(); }
}
page_start('CTF command','Discover hidden flags and fictional security review dossiers throughout ARENA.','challenges.php');
?>
<main id="main-content" class="shell inner-page">
    <header class="page-heading"><p class="eyebrow">Season one · Veil of the Nine Realms</p><h1>CTF <span>command.</span></h1><p>Don't expect a list of locations. The halls conceal source seals and fictional investigative dossiers. Find them, review the evidence, and report your discovered flags here.</p></header>
    <div class="stats-grid"><div class="stat-card"><span>Concealed trials</span><strong><?= count($catalog) ?></strong></div><div class="stat-card"><span>Season CTF XP</span><strong><?= array_sum(array_column($catalog,'points')) ?></strong></div><div class="stat-card"><span>Your current solves</span><strong><?= isset($_SESSION['uid']) && !$notice ? count(array_intersect_key($catalog,$solved)) : '—' ?></strong></div></div>
    <?php error_notice($notice); ?>
    <div class="content-layout">
    <section class="content-panel">
        <h2>Discovery difficulty</h2><div class="tier-grid">
        <?php foreach ($tiers as $tier): $group = array_filter($catalog, fn(array $c): bool => $c['difficulty'] === $tier); $found = array_intersect_key($group,$solved); ?>
            <article class="tier-card tier-<?= strtolower($tier) ?>"><div><h3><?= e($tier) ?></h3><span class="point-chip"><?= array_sum(array_column($group,'points')) ?> XP</span></div><p><?= count($group) ?> hidden trials · <?= count($found) ?> captured</p><progress class="season-progress" max="<?= count($group) ?>" value="<?= count($found) ?>" aria-label="<?= e($tier) ?> progress"></progress>
            <p class="small-note"><?= e(match($tier){'Simple'=>'Read the intended public page source.','Medium'=>'Locate archived output and data review dossiers; assess evidence and confidence.','Hard'=>'Compare fictional access decisions with stated policies.','Extreme'=>'Review a fictional media security boundary.'}) ?></p>
            <?php if ($found): ?><ul class="clean-list"><?php foreach ($found as $key=>$points): ?><li><?= e($group[$key]['title']) ?> · <?= e((int)$points) ?> XP</li><?php endforeach; ?></ul><?php endif; ?></article>
        <?php endforeach; ?></div>
        <p class="small-note space-top">Hidden in public page content, intentional HTML comments and rune-marked archive doors. Ordinary browsing is all that is required. Live payloads and infrastructure testing are not in scope.</p>
    </section>
    <aside class="content-aside"><div class="content-panel"><h2>Report a flag</h2><p>Found a code beginning with <code>ARENA{S1_…}</code>? Submit it here. The server validates the exact code, then determines the XP.</p><?php code_form(false); ?></div><div class="content-panel"><h2>Separate egg hunt</h2><p>Not every hidden symbol reveals a security case. Easter eggs use their own code and XP ledger.</p><a class="arena-btn arena-btn-outline" href="easter_eggs.php">Egg command →</a></div><div class="content-panel"><h2>Scope reminder</h2><p>Fictional evidence and public content only. No actual live vulnerabilities are included in this portal.</p><a class="text-link" href="terms.php">Rules of engagement →</a></div></aside>
    </div>
</main>
<?php page_end(); ?>
