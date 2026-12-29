<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
if (isset($_SESSION['uid'])) { redirect('dashboard.php'); }
$handle = $error = '';
$ready = configured() && secure_transport();
if (is_post()) {
    verify_post();
    $handle = strtolower(trim(post_value('handle')));
    $password = post_value('password');
    if (!$ready) {
        $error = unavailable_message();
    } elseif (!preg_match('/^[a-z0-9_]{3,24}$/D', $handle) || strlen($password) > 128 || $password === '') {
        $error = 'Invalid handle or password.';
    } else {
        try {
            if (!rate_allow('login', 12, 600)) {
                $error = 'Sign-in limit reached. Try again later.';
            } else {
                $q = db()->prepare('SELECT id, handle, password_hash FROM arena_users WHERE handle = ?');
                $q->execute([$handle]);
                $user = $q->fetch();
                // Perform password work even for unknown users, with a generic failure message.
                if ($user) {
                    $verified = password_verify($password, $user['password_hash']);
                } else {
                    password_hash($password, PASSWORD_ARGON2ID);
                    $verified = false;
                }
                if ($user && $verified) {
                    if (password_needs_rehash($user['password_hash'], PASSWORD_ARGON2ID)) {
                        $update = db()->prepare('UPDATE arena_users SET password_hash = ? WHERE id = ?');
                        $update->execute([password_hash($password, PASSWORD_ARGON2ID), $user['id']]);
                    }
                    auth_start((int) $user['id'], $user['handle']);
                    flash('Welcome back, ' . $user['handle'] . '.');
                    redirect('dashboard.php');
                }
                $error = 'Invalid handle or password.';
            }
        } catch (Throwable $ex) {
            error_log('ARENA login failure: ' . get_class($ex) . ' [' . $ex->getCode() . ']');
            $error = unavailable_message();
        }
    }
    unset($password);
}
page_start('Sign in', 'Sign in to your private ARENA player dashboard.', 'login.php', false);
?>
<main id="main-content" class="shell inner-page auth-page">
    <div class="auth-intro"><p class="eyebrow">Player access</p><h1>Return to <span>the forge.</span></h1><p>Your trials, points and rank are waiting.</p><div class="auth-emblem" aria-hidden="true">ᛏ</div></div>
    <section class="content-panel"><h2>Sign in</h2>
        <?php error_notice($error); ?>
        <?php if (!$ready): ?><div class="notice">Player sign-in requires HTTPS and a configured database.</div><?php endif; ?>
        <form method="post" action="login.php" class="arena-form">
            <?php csrf_field(); ?>
            <label for="handle">Handle<input id="handle" name="handle" required maxlength="24" autocomplete="username" autocapitalize="none" value="<?= e($handle) ?>"></label>
            <label for="password">Password<input id="password" name="password" type="password" required maxlength="128" autocomplete="current-password"></label>
            <button type="submit" class="arena-btn arena-btn-primary"<?= !$ready ? ' disabled' : '' ?>>Sign in</button>
        </form><p class="form-footer">New to the Arena? <a href="register.php">Create your player.</a></p>
    </section>
</main>
<?php page_end(); ?>
