<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }

function claim_records(int $id): array {
    $q = db()->prepare('SELECT egg_id, awarded_points, claimed_at FROM arena_egg_claims WHERE user_id = ? ORDER BY claimed_at DESC');
    $q->execute([$id]);
    return $q->fetchAll();
}

// Award values come entirely from the checked catalog. The DB unique key enforces one award.
function capture_code(bool $egg): never {
    verify_post();
    $uid = require_player();
    $route = $egg ? 'easter_eggs.php' : 'challenges.php';
    $catalog = require __DIR__ . ($egg ? '/eggs.php' : '/challenges.php');
    $flag = trim(post_value('flag'));
    if (!hunt_ready()) {
        flash('The discovery season is not configured yet. Please try again later.', 'notice');
        redirect($route);
    }
    $prefix = $egg ? 'EGG' : 'ARENA';
    try {
        if (!rate_allow($egg ? 'egg' : 'flag', 30, 600)) {
            flash('Submission limit reached. Try again later.', 'notice');
        } elseif (!preg_match('/^' . $prefix . '\{S1_[A-F0-9]{16}\}$/D', $flag)) {
            flash('Check the exact flag format and try again.', 'notice');
        } else {
            $match = null;
            foreach ($catalog as $definition) {
                $expected=discovery_code($definition['id'],$egg);
                if ($expected!==null && hash_equals($expected, $flag)) {
                    $match = $definition;
                }
            }
            if (!$match) {
                flash('That code is not a current discovery. Keep exploring.', 'notice');
            } elseif (!current_player($uid)) {
                $_SESSION = [];
                session_regenerate_id(true);
                redirect('login.php');
            } else {
                $sql = $egg
                    ? 'INSERT INTO arena_egg_claims (user_id, egg_id, awarded_points) VALUES (?, ?, ?)'
                    : 'INSERT INTO arena_solves (user_id, challenge_id, awarded_points) VALUES (?, ?, ?)';
                $q = db()->prepare($sql);
                try {
                    $q->execute([$uid, $match['id'], $match['points']]);
                    flash(($egg ? 'Easter egg claimed! ' : 'Flag captured! ') . '+' . $match['points'] . ' XP.');
                } catch (PDOException $ex) {
                    if ($ex->getCode() !== '23000' || (int) ($ex->errorInfo[1] ?? 0) !== 1062) { throw $ex; }
                    flash('You already claimed this discovery. Your score is unchanged.', 'notice');
                }
            }
        }
    } catch (Throwable $ex) {
        error_log('ARENA capture failure: ' . get_class($ex) . ' [' . $ex->getCode() . ']');
        flash(unavailable_message(), 'notice');
    }
    redirect($route);
}

function code_form(bool $egg): void {
    $prefix = $egg ? 'EGG' : 'ARENA';
    if (!hunt_ready()) {
        echo '<div class="notice">The hunt is awaiting its private season configuration.</div>';
        return;
    }
    if (!isset($_SESSION['uid'])) {
        echo '<p>Sign in to claim discoveries and earn XP.</p><a class="arena-btn arena-btn-primary" href="login.php">Sign in</a> <a class="arena-btn arena-btn-outline" href="register.php">Join ARENA</a>';
        return;
    }
    ?>
    <form class="arena-form capture-form" method="post" action="<?= $egg ? 'submit_egg.php' : 'submit_flag.php' ?>" data-flag-prefix="<?= e($prefix) ?>">
        <?php csrf_field(); ?>
        <label for="capture-code"><?= $egg ? 'Egg code' : 'CTF flag' ?>
            <input id="capture-code" name="flag" class="mono" placeholder="<?= e($prefix) ?>{S1_...}"
                minlength="<?= strlen($prefix)+21 ?>" maxlength="<?= strlen($prefix)+21 ?>"
                pattern="<?= e($prefix) ?>\{S1_[A-F0-9]{16}\}" required autocomplete="off"
                autocapitalize="characters" spellcheck="false" aria-describedby="capture-help">
        </label>
        <p id="capture-help" class="small-note">Use <?= e($prefix) ?>{S1_…} with exactly sixteen uppercase hexadecimal characters after S1_. Do not insert spaces.</p>
        <p class="capture-feedback small-note" role="status" aria-live="polite" hidden></p>
        <button class="arena-btn arena-btn-primary" type="submit"><?= $egg ? 'Claim Easter egg' : 'Capture flag' ?></button>
    </form>
    <?php
}

// Only predefined local case links are published. No dynamic target selection or requests.
function case_door(string $id, string $label): void {
    $catalog = require __DIR__ . '/challenges.php';
    if (($catalog[$id]['kind'] ?? null) !== 'case') { return; }
    echo '<details class="rune-secret archive-door"><summary>ᛟ ' . e($label) . '</summary><p>A fictional training dossier has been uncovered.</p><a class="text-link" href="case.php?id=' . e($id) . '">Open evidence dossier →</a></details>';
}
