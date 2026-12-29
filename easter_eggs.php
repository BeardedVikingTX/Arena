<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/hunt.php';
$catalog = require __DIR__ . '/includes/eggs.php';
$claims = []; $notice = '';
if (isset($_SESSION['uid'])) {
    try { $claims = array_column(claim_records((int)$_SESSION['uid']),'awarded_points','egg_id'); }
    catch (Throwable $ex) { $notice = unavailable_message(); }
}
page_start('Easter egg command','Search the public halls for concealed Norse Easter eggs and claim them separately.','easter_eggs.php');
?>
<main id="main-content" class="shell inner-page">
<header class="page-heading"><p class="eyebrow">The hidden archive</p><h1>Secrets of <span>the realms.</span></h1><p>Some discoveries hide behind runes, peculiar messages and the smallest details. These are a separate treasure hunt, not security vulnerabilities.</p></header>
<div class="stats-grid"><div class="stat-card"><span>Hidden eggs</span><strong><?= count($catalog) ?></strong></div><div class="stat-card"><span>Egg XP</span><strong><?= array_sum(array_column($catalog,'points')) ?></strong></div><div class="stat-card"><span>Your discoveries</span><strong><?= isset($_SESSION['uid']) && !$notice ? count($claims) : '—' ?></strong></div></div>
<?php error_notice($notice); ?><div class="content-layout"><section class="content-panel"><h2>Treasure ledger</h2><p>Discoveries reveal their names only after you report them.</p>
<?php foreach ($catalog as $id=>$egg): ?><div class="treasure-row"><span class="season-symbol" aria-hidden="true"><?= isset($claims[$id]) ? 'ᛟ' : 'ᚱ' ?></span><div><strong><?= isset($claims[$id]) ? e($egg['title']) : 'Undiscovered relic' ?></strong><p class="small-note"><?= isset($claims[$id]) ? 'Claimed' : 'Concealed in the public halls' ?></p></div><span class="point-chip"><?= e($egg['points']) ?> XP</span></div><?php endforeach; ?>
</section><aside class="content-aside"><div class="content-panel"><h2>Report an Easter egg</h2><p>Enter the exact code beginning with <code>EGG{...}</code>.</p><?php code_form(true); ?></div><div class="content-panel"><h2>The strange transmission</h2><details class="rune-secret archive-door"><summary>ᛗ A signal from beyond the Nine Realms</summary><p class="mono">GREY RELAY // Unidentified archive signature. EGG{GREY_RELAY_763}</p></details></div></aside></div>
</main>
<?php page_end(); ?>
