<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
if (isset($_SESSION['uid'])) { redirect('dashboard.php'); }
$error = $handle = '';
$ready = configured() && secure_transport();
if (is_post()) {
    verify_post();
    $handle = strtolower(trim(post_value('handle')));
    $password = post_value('password');
    $confirmation = post_value('confirm_password');
    if (!$ready) {
        $error = unavailable_message();
    } elseif (!preg_match('/^[a-z0-9_]{3,24}$/D', $handle) || strlen($password) < 12 ||
        strlen($password) > 128 || $password !== $confirmation || post_value('agree') !== 'yes') {
        $error = 'Choose a 3–24 character handle (letters, numbers, underscores), a password of 12–128 bytes, confirm it and accept the rules.';
    } else {
        try {
            if (!rate_allow('register', 5, 3600)) {
                $error = 'Registration limit reached. Try again later.';
            } else {
                // Argon2id is a one-way password hash. The account password is never stored.
                $hash = password_hash($password, PASSWORD_ARGON2ID);
                $q = db()->prepare('INSERT INTO arena_users (handle, password_hash) VALUES (?, ?)');
                $q->execute([$handle, $hash]);
                auth_start((int) db()->lastInsertId(), $handle);
                flash('Welcome to ARENA. Your first trial awaits.');
                redirect('dashboard.php');
            }
        } catch (PDOException $ex) {
            $error = $ex->getCode() === '23000' ? 'That handle is not available.' : unavailable_message();
        } catch (Throwable $ex) {
            $error = unavailable_message();
        }
    }
    unset($password, $confirmation);
}
page_start('Join ARENA', 'Create your free, pseudonymous ARENA player account.', 'register.php', false);
?>
<main id="main-content" class="shell inner-page auth-page">
    <div class="auth-intro"><p class="eyebrow">Season one · Registration</p><h1>Begin your <span>saga.</span></h1><p>Take your place in the Hall of Renown. Every flag you legitimately capture earns points. No email is required.</p><div class="auth-emblem" aria-hidden="true">ᛉ</div></div>
    <section class="content-panel">
        <h2>Create your player</h2>
        <?php error_notice($error); ?>
        <?php if (!$ready): ?><div class="notice">Player registration requires HTTPS and a configured database. Public puzzles remain available.</div><?php endif; ?>
        <form method="post" action="register.php" class="arena-form">
            <?php csrf_field(); ?>
            <label for="handle">Public handle<input id="handle" name="handle" required minlength="3" maxlength="24" pattern="[A-Za-z0-9_]{3,24}" autocomplete="username" autocapitalize="none" value="<?= e($handle) ?>"><span class="small-note">Letters, digits and underscores. Stored in lowercase.</span></label>
            <label for="password">Password<input id="password" name="password" type="password" minlength="12" maxlength="128" required autocomplete="new-password"><span class="small-note">Use a unique passphrase, at least 12 bytes. Keep it in a password manager; account recovery is not yet available.</span></label>
            <label for="confirm_password">Confirm password<input id="confirm_password" name="confirm_password" type="password" minlength="12" maxlength="128" required autocomplete="new-password"></label>
            <label class="check-line"><input name="agree" type="checkbox" value="yes" required> <span>I have read the <a href="terms.php" target="_blank" rel="noopener">rules of engagement</a> and <a href="privacy.php" target="_blank" rel="noopener">privacy notice</a>.</span></label>
            <button type="submit" class="arena-btn arena-btn-primary"<?= !$ready ? ' disabled' : '' ?>>Create account</button>
        </form>
        <p class="form-footer">Already a player? <a href="login.php">Sign in.</a></p>
    </section>
</main>
<?php page_end(); ?>
