<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/hunt.php';
$uid=require_player();
$catalog=require __DIR__ . '/includes/challenges.php';
$legacy=require __DIR__ . '/includes/legacy_challenges.php';
$eggs=require __DIR__ . '/includes/eggs.php';
$player=null; $solves=[]; $claims=[]; $error='';
try {
    $player=current_player($uid);
    if (!$player) { $_SESSION=[]; session_regenerate_id(true); redirect('login.php'); }
    $solves=player_solves($uid); $claims=claim_records($uid);
} catch (Throwable $ex) { $error=unavailable_message(); }
$ctfXP=(int)array_sum(array_column($solves,'awarded_points'));
$eggXP=(int)array_sum(array_column($claims,'awarded_points'));
$points=$ctfXP+$eggXP;
$solvedMap=array_column($solves,'awarded_points','challenge_id');
$seasonSolves=array_intersect_key($catalog,$solvedMap);
$days=[];
for ($offset=6;$offset>=0;$offset--) {
    $key=gmdate('Y-m-d',time()-86400*$offset);
    $days[$key]=['ctf'=>0,'egg'=>0];
}
$activity=[];
foreach ($solves as $row) {
    $date=substr($row['solved_at'],0,10);
    if (isset($days[$date])) { $days[$date]['ctf']+=(int)$row['awarded_points']; }
    $activity[]=['title'=>$catalog[$row['challenge_id']]['title']??$legacy[$row['challenge_id']]['title']??'Archived challenge','type'=>'CTF','points'=>(int)$row['awarded_points'],'time'=>$row['solved_at']];
}
foreach ($claims as $row) {
    $date=substr($row['claimed_at'],0,10);
    if (isset($days[$date])) { $days[$date]['egg']+=(int)$row['awarded_points']; }
    $activity[]=['title'=>$eggs[$row['egg_id']]['title']??'Archived relic','type'=>'Egg','points'=>(int)$row['awarded_points'],'time'=>$row['claimed_at']];
}
usort($activity,fn(array $a,array $b):int=>strcmp($b['time'],$a['time']));
$max=1;
foreach ($days as $day) {$max=max($max,$day['ctf']+$day['egg']);}
page_start('Player command center','Your private ARENA statistics, discovery charts and progress.','dashboard.php',false);
?>
<main id="main-content" class="shell inner-page">
<header class="page-heading dashboard-heading"><div><p class="eyebrow">Private command center · Season One</p><h1><?= e($player['handle']??$_SESSION['handle']??'Player') ?><span>.</span></h1><p>Your lifetime progress, current season and latest captures.</p></div><a class="arena-btn arena-btn-outline" href="profile.php">Customize profile</a></header>
<?php error_notice($error); ?>
<?php if ($player && !$error): ?>
<div class="hud-stats"><div class="stat-card"><span>Lifetime score</span><strong><?= e($points) ?><small> XP</small></strong></div><div class="stat-card"><span>CTF XP</span><strong><?= e($ctfXP) ?></strong><p class="small-note"><?= count($solves) ?> lifetime captures</p></div><div class="stat-card"><span>Egg XP</span><strong><?= e($eggXP) ?></strong><p class="small-note"><?= count($claims) ?> separate claims</p></div><div class="stat-card"><span>Rank</span><strong class="rank-name"><?= e(player_rank($points)) ?></strong></div></div>
<div class="hud-grid"><section class="content-panel"><div class="panel-heading"><h2>Seven-day activity</h2><span class="mono">UTC</span></div><p class="small-note">XP captured from both ledgers; no simulated statistics.</p>
<div class="activity-chart" role="group" aria-label="Daily combined XP"><?php foreach ($days as $date=>$day): $value=$day['ctf']+$day['egg']; ?><div class="chart-row"><span><?= e(substr($date,5)) ?></span><progress class="season-progress" max="<?= e($max) ?>" value="<?= e($value) ?>" aria-label="<?= e($date) ?> total experience"></progress><strong><?= e($value) ?></strong></div><?php endforeach; ?></div></section>
<section class="content-panel"><h2>Discovery progress</h2><p class="small-note">Current-season CTF completion by difficulty and separate egg claims.</p><?php foreach (['Simple','Medium','Hard','Extreme'] as $tier): $group=array_filter($catalog,fn(array $c):bool=>$c['difficulty']===$tier); $count=count(array_intersect_key($group,$solvedMap)); ?><div class="progress-label"><strong><?= e($tier) ?></strong><span><?= e($count) ?>/<?= count($group) ?></span></div><progress class="season-progress" max="<?= count($group) ?>" value="<?= e($count) ?>" aria-label="<?= e($tier) ?> discovery progress"></progress><?php endforeach; ?><div class="progress-label"><strong>Eggs</strong><span><?= count($claims) ?>/<?= count($eggs) ?></span></div><progress class="season-progress egg-progress" max="<?= count($eggs) ?>" value="<?= count($claims) ?>" aria-label="Easter egg progress"></progress></section></div>
<div class="content-layout space-top"><section class="content-panel"><h2>Capture timeline</h2><?php if (!$activity): ?><p>No discoveries have been recorded yet.</p><?php else: ?><ul class="activity-list"><?php foreach (array_slice($activity,0,15) as $capture): ?><li><div><strong><?= e($capture['title']) ?></strong><span><?= e($capture['type']) ?> · <?= e($capture['time']) ?> UTC</span></div><span class="point-chip">+<?= e($capture['points']) ?> XP</span></li><?php endforeach; ?></ul><?php endif; ?></section>
<aside class="content-aside"><div class="content-panel"><h2>Next mission</h2><p><?= count($seasonSolves) ?> of <?= count($catalog) ?> new CTF discoveries captured.</p><a class="arena-btn arena-btn-primary" href="challenges.php">CTF command</a><a class="text-link" href="easter_eggs.php">Egg command →</a></div><div class="content-panel"><h2>Rank ladder</h2><ul class="rank-list"><?php foreach (rank_ladder() as $min=>$rank): ?><li><span><?= e($rank) ?></span><span><?= e($min) ?> XP</span></li><?php endforeach; ?></ul><a class="text-link" href="leaderboard.php">Hall of Renown →</a></div></aside></div>
<?php endif; ?>
</main>
<?php page_end(); ?>
