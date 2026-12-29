<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) { http_response_code(404); exit; }
// One navigation component, with identical routes everywhere and an accessible active-page marker.
$links = ['index.php' => 'Home', 'about.php' => 'About', 'challenges.php' => 'CTF', 'easter_eggs.php' => 'Eggs', 'articles.php' => 'Archive', 'products.php' => 'Forge', 'leaderboard.php' => 'Ranks'];
?>
<header class="site-header">
    <nav class="navbar arena-nav" aria-label="Main navigation">
        <div class="shell nav-inner">
            <a class="brand" href="index.php" aria-label="ARENA home">
                <span class="brand-mark" aria-hidden="true">ᛉ</span>
                <span class="brand-copy"><span class="brand-name">ARENA</span><span class="brand-org">VALHALLA SECURITY LABS</span></span>
            </a>
            <button class="menu-toggle" id="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-links" aria-label="Toggle navigation"><span></span><span></span><span></span></button>
            <div class="nav-links" id="primary-links">
                <?php foreach ($links as $path => $label): ?>
                    <a class="nav-link<?= $route === $path ? ' active' : '' ?>" href="<?= e($path) ?>"<?= $route === $path ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                <?php endforeach; ?>
                <?php if (isset($_SESSION['uid'])): ?>
                    <a class="nav-link<?= $route === 'dashboard.php' ? ' active' : '' ?>" href="dashboard.php"<?= $route === 'dashboard.php' ? ' aria-current="page"' : '' ?>>Dashboard</a>
                    <a class="nav-link<?= $route === 'profile.php' ? ' active' : '' ?>" href="profile.php"<?= $route === 'profile.php' ? ' aria-current="page"' : '' ?>>Profile</a>
                    <form action="logout.php" method="post" class="nav-form"><?php csrf_field(); ?><button class="nav-link" type="submit">Sign out</button></form>
                <?php else: ?>
                    <a class="nav-link<?= $route === 'login.php' ? ' active' : '' ?>" href="login.php"<?= $route === 'login.php' ? ' aria-current="page"' : '' ?>>Sign in</a>
                    <a class="arena-btn arena-btn-primary nav-join" href="register.php">Join ARENA</a>
                <?php endif; ?>
            </div>
            <div class="nav-actions">
                <button type="button" class="icon-button" data-open-preferences aria-label="Site preferences" title="Site preferences">⚙</button>
            </div>
        </div>
    </nav>
</header>
