<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/hunt.php';
require __DIR__ . '/includes/avatar_handler.php';
$uid = require_player();
$player = null; $details = []; $hasAvatar = false; $error = '';
// Private optional profile data; do not collect sensitive personal details.
$fields = [
    'tagline'=>['Tagline',80], 'pronouns'=>['Pronouns (optional)',40],
    'region'=>['Broad region (optional)',80], 'specialty'=>['Research specialty',100],
    'skills'=>['Skills',300], 'interests'=>['Interests',300],
    'favorite_tools'=>['Favorite tools',300], 'website'=>['Website / portfolio (plain text)',200]
];
try {
    $player = current_player($uid);
    if (!$player) { $_SESSION=[]; session_regenerate_id(true); redirect('login.php'); }
    $q = db()->prepare('SELECT tagline,pronouns,region,specialty,skills,interests,favorite_tools,website FROM arena_profiles WHERE user_id = ?');
    $q->execute([$uid]); $details = $q->fetch() ?: [];
    $q = db()->prepare('SELECT 1 FROM arena_avatars WHERE user_id = ? AND OCTET_LENGTH(image_data) > 0');
    $q->execute([$uid]); $hasAvatar = (bool)$q->fetchColumn();
    if (is_post()) {
        verify_post();
        if (!rate_allow('profile',15,600)) { $error='Too many profile updates. Try again later.'; }
        elseif (post_value('action') === 'avatar') {
            $jpeg = encode_avatar(is_array($_FILES['avatar'] ?? null) ? $_FILES['avatar'] : []);
            $q = db()->prepare('INSERT INTO arena_avatars (user_id,image_data) VALUES (?,?) ON DUPLICATE KEY UPDATE image_data=VALUES(image_data)');
            $q->bindValue(1,$uid,PDO::PARAM_INT);
            $q->bindValue(2,$jpeg,PDO::PARAM_LOB);
            $q->execute();
            flash('Avatar updated. Your original uploaded image was not retained.');
            redirect('profile.php');
        } elseif (post_value('action') === 'remove_avatar') {
            $q=db()->prepare("UPDATE arena_avatars SET image_data='' WHERE user_id=?");
            $q->execute([$uid]); flash('Avatar removed.'); redirect('profile.php');
        } elseif (post_value('action') === 'details') {
            $display = trim(post_value('display_name')); $bio = trim(post_value('bio'));
            $values = [];
            if (strlen($display)>60 || strlen($bio)>400 || !preg_match('//u',$display) || !preg_match('//u',$bio)) { throw new InvalidArgumentException('Display name and bio exceed their limits.'); }
            foreach ($fields as $key=>[$label,$limit]) {
                $v=trim(post_value($key));
                if (strlen($v)>$limit || !preg_match('//u',$v)) { throw new InvalidArgumentException($label . ' exceeds its text limit.'); }
                $values[]=$v;
            }
            $pdo=db(); $pdo->beginTransaction();
            try {
                $q=$pdo->prepare('UPDATE arena_users SET display_name=?,bio=? WHERE id=?');
                $q->execute([$display,$bio,$uid]);
                $q=$pdo->prepare('INSERT INTO arena_profiles (user_id,tagline,pronouns,region,specialty,skills,interests,favorite_tools,website) VALUES (?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE tagline=VALUES(tagline),pronouns=VALUES(pronouns),region=VALUES(region),specialty=VALUES(specialty),skills=VALUES(skills),interests=VALUES(interests),favorite_tools=VALUES(favorite_tools),website=VALUES(website)');
                $q->execute(array_merge([$uid],$values));
                $pdo->commit();
            } catch (Throwable $ex) { if ($pdo->inTransaction()) {$pdo->rollBack();} throw $ex; }
            flash('Your private profile was updated.'); redirect('profile.php');
        } else { $error='Unknown profile action.'; }
    }
} catch (InvalidArgumentException $ex) { $error=$ex->getMessage(); }
catch (Throwable $ex) { error_log('ARENA profile failure: '.get_class($ex).' ['.$ex->getCode().']'); $error=unavailable_message(); }
page_start('Player profile','Manage your private ARENA profile and avatar.','profile.php',false);
?>
<main id="main-content" class="shell inner-page">
<header class="page-heading"><p class="eyebrow">Identity console</p><h1>Your <span>profile.</span></h1><p>Customize your persona. Optional fields and avatar remain private. Your handle and score are public.</p></header>
<?php error_notice($error); ?>
<?php if ($player): ?><div class="content-layout"><section class="content-panel"><h2>Player information</h2>
<form method="post" action="profile.php" class="arena-form"><?php csrf_field(); ?><input type="hidden" name="action" value="details">
<div class="form-pair"><label>Display name<input name="display_name" maxlength="60" value="<?= e($player['display_name']) ?>"></label><label>Public handle<input value="<?= e($player['handle']) ?>" disabled></label></div>
<label>Bio<textarea name="bio" maxlength="400" rows="4"><?= e($player['bio']) ?></textarea></label>
<div class="form-pair"><?php foreach ($fields as $key=>[$label,$limit]): ?><label><?= e($label) ?><?php if ($limit>=300): ?><textarea name="<?= e($key) ?>" maxlength="<?= e($limit) ?>" rows="3"><?= e($details[$key] ?? '') ?></textarea><?php else: ?><input name="<?= e($key) ?>" maxlength="<?= e($limit) ?>" value="<?= e($details[$key] ?? '') ?>"><?php endif; ?></label><?php endforeach; ?></div>
<p class="small-note">All fields are optional except your existing handle. Store only public-safe information, even though this profile is private. Maximum lengths are enforced in bytes.</p><button class="arena-btn arena-btn-primary" type="submit">Save profile</button></form></section>
<aside class="content-aside"><div class="content-panel avatar-panel">
<?php if ($hasAvatar): ?><img class="player-avatar" src="avatar.php" alt="Your private profile avatar" width="160" height="160"><?php else: ?><div class="avatar-placeholder" aria-hidden="true">ᛉ</div><?php endif; ?>
<h2><?= e($player['handle']) ?></h2><p>Member since <?= e(substr($player['created_at'],0,10)) ?> UTC</p>
<form action="profile.php" method="post" enctype="multipart/form-data" class="arena-form"><?php csrf_field(); ?><input type="hidden" name="action" value="avatar"><label>New avatar<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required></label><p class="small-note">JPEG, PNG or WebP · maximum 2 MB / 2048px. Re-encoded to a bounded JPEG derivative.</p><button class="arena-btn arena-btn-primary" type="submit"<?= !avatar_available()?' disabled':'' ?>>Upload avatar</button></form>
<?php if (!avatar_available()): ?><p class="small-note">Ask the operator to enable GD raster support.</p><?php endif; ?>
<?php if ($hasAvatar): ?><form method="post" action="profile.php" class="space-top"><?php csrf_field(); ?><input type="hidden" name="action" value="remove_avatar"><button class="arena-btn arena-btn-outline" type="submit">Remove avatar</button></form><?php endif; ?>
</div><?php case_door('s1-access-player','A borrowed identity dossier'); ?><?php case_door('s1-media-review','A sealed inspection record in the forge'); ?><div class="content-panel"><h2>Account assistance</h2><p>No automated password recovery is available yet.</p><a class="text-link" href="contact.php">Contact us →</a></div></aside></div><?php endif; ?>
</main>
<?php page_end(); ?>
