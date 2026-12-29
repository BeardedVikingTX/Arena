<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$catalog = require __DIR__ . '/includes/challenges.php';
$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$case = $catalog[$id] ?? null;
if (!$case || $case['kind'] !== 'case') {
    http_response_code(404);
    page_start('Dossier unavailable','Unknown fictional training dossier.','case.php',false);
    ?><main id="main-content" class="shell inner-page"><h1>Dossier not found.</h1><a href="challenges.php">Return to CTF command</a></main><?php page_end(); exit;
}
$result = '';
$revealed = false;
$reviewCatalog = require __DIR__ . '/includes/case_reviews.php';
$questions = array_merge([['question'=>'Identify the recorded control concern.','options'=>$case['options'],'correct'=>$case['correct']]],$reviewCatalog[$id] ?? []);
if (is_post()) {
    verify_post();
    $allCorrect = true;
    foreach ($questions as $i=>$question) {
        if (post_value('decision_' . $i) !== (string)$question['correct']) { $allCorrect = false; }
    }
    // This is a quiz on a fixed fictional record, not a crafted request, payload, or live test.
    if (!hunt_ready()) {
        $result = 'The discovery season has not been configured yet.';
    } elseif (!isset($_SESSION['uid'])) {
        $result = 'Sign in to record a case decision.';
    } else {
        try {
            if (!rate_allow('case', 25, 600)) {
                $result = 'Case review limit reached. Please try again later.';
            } elseif ($allCorrect) {
                $revealed = true;
            } else {
                $result = 'The assessment does not yet match the supplied evidence. Review the policy, observation, impact and confidence.';
            }
        } catch (Throwable $ex) { $result = unavailable_message(); }
    }
}
page_start($case['title'],'Fictional security evidence-review case file.','case.php',false);
?>
<main id="main-content" class="shell inner-page">
    <a class="back-link" href="challenges.php">← CTF command</a>
    <header class="page-heading"><p class="eyebrow">Recovered dossier · <?= e($case['difficulty']) ?> · <?= e($case['category']) ?></p><h1><?= e($case['title']) ?></h1><p><?= e($case['points']) ?> XP · Read-only training evidence</p></header>
    <div class="content-layout"><article class="content-panel prose"><h2>Mission brief</h2><p><?= e($case['prompt']) ?></p><h2>Fictional evidence</h2><pre class="artifact"><?= e($case['artifact']) ?></pre><p class="small-note">All evidence is synthetic. Nothing here interacts with a live target, another user's account, or a database instruction.</p><details class="hint"><summary>Reviewer note</summary><p><?= e($case['hint']) ?></p></details></article>
    <aside class="content-panel"><h2>Analyst finding report</h2><?php error_notice($result); ?>
    <?php if (!hunt_ready()): ?><div class="notice">The discovery season is awaiting configuration.</div><?php elseif ($revealed): ?><div class="notice notice-good">Decision accepted. Your discovery code:</div><pre class="artifact"><?= e(discovery_code($id,false) ?? '') ?></pre><a href="challenges.php" class="arena-btn arena-btn-primary">Claim the flag →</a>
    <?php elseif (isset($_SESSION['uid'])): ?><form class="arena-form case-questions" method="post" action="case.php?id=<?= e($id) ?>"><?php csrf_field(); ?><?php foreach ($questions as $i => $question): ?><fieldset><legend><?= e($question['question']) ?></legend><?php foreach ($question['options'] as $j=>$option): ?><label class="check-line"><input type="radio" name="decision_<?= e($i) ?>" value="<?= e($j) ?>" required><span><?= e($option) ?></span></label><?php endforeach; ?></fieldset><?php endforeach; ?><button class="arena-btn arena-btn-primary" type="submit">Submit assessment</button></form>
    <?php else: ?><p>Sign in to submit your analyst decision.</p><a class="arena-btn arena-btn-primary" href="login.php">Sign in</a><?php endif; ?></aside></div>
</main>
<?php page_end(); ?>
