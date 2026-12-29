<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/hunt.php';
$catalog = require __DIR__ . '/includes/challenges.php';

$systems = [
    [
        'name' => 'Command Authority',
        'kind' => 'PostgreSQL',
        'icon' => 'shield',
        'text' => 'The future administrative workspace for access policies, system management and audit records.',
        'detail' => 'Administration & governance',
    ],
    [
        'name' => 'Civilian Network',
        'kind' => 'MariaDB',
        'icon' => 'users',
        'text' => 'Player accounts, private profiles and fictional inventory records in the current public portal.',
        'detail' => 'Users & inventory',
    ],
    [
        'name' => 'Raven Archive',
        'kind' => 'Publishing',
        'icon' => 'archive',
        'text' => 'The public archive of original articles backed by MariaDB. Private publishing tools are planned.',
        'detail' => 'Blog & file handling',
    ],
    [
        'name' => 'Nexus Interface',
        'kind' => 'API & identity',
        'icon' => 'network',
        'text' => 'A planned integration layer for mock services, token-based identities and synthetic data.',
        'detail' => 'REST API & JWT',
    ],
];
$icons = [
    'shield' => '<path d="m12 2 8 3v6c0 5-3.4 8.8-8 11-4.6-2.2-8-6-8-11V5l8-3Z"/><path d="m8.5 12 2.3 2.3L16 9"/>',
    'users' => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 5a3 3 0 0 1 0 6m1 3a5 5 0 0 1 4 5v1"/>',
    'archive' => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M4 9h16m-11 4h6m-6 4h4"/>',
    'network' => '<circle cx="12" cy="12" r="3"/><circle cx="4" cy="5" r="2"/><circle cx="20" cy="5" r="2"/><circle cx="4" cy="19" r="2"/><circle cx="20" cy="19" r="2"/><path d="m6 6.5 3.7 3.7m8-3.7-3.7 3.7m-8 7.3 3.7-3.7m8 3.7-3.7-3.7"/>',
];
page_start('Enter the proving ground', $config['description'], 'index.php');
?>
<main id="main-content">
    <section class="hero" id="home" aria-labelledby="hero-title">
        <div class="hero-art" aria-hidden="true"></div>
        <div class="hero-grid" aria-hidden="true"></div>
        <div class="shell hero-inner">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span> VALHALLA SECURITY LABS</p>
                <h1 id="hero-title" class="hero-title">A<span>R</span>ENA</h1>
                <p class="hero-kicker">The proving ground.</p>
                <p class="hero-description">An open training ground for curious minds. Solve original challenges, uncover hidden runes, earn your rank and learn how defenders think.</p>
                <div class="hero-actions">
                    <a href="challenges.php" class="arena-btn arena-btn-primary">Enter the CTF <span aria-hidden="true">↗</span></a>
                    <a href="register.php" class="arena-btn arena-btn-outline">Create a player <span aria-hidden="true">↓</span></a>
                </div>
                <p class="hero-tagline"><?= e($config['tagline']) ?></p>
            </div>
            <div class="hero-caption" aria-hidden="true"><span>ᛉ</span></div>
        </div>
        <div class="hero-bottom">
            <div class="shell hero-bottom-inner">
                <div><span class="mini-label">PROJECT STATUS</span><strong>Season One · Veil of the Nine Realms</strong></div>
                <div><span class="mini-label">DATA ARCHITECTURE</span><strong>MariaDB · PostgreSQL planned</strong></div>
                <div><span class="mini-label">RESEARCH MODE</span><strong>Puzzles · Synthetic data</strong></div>
                <div class="hero-clock"><span class="mini-label">UTC</span><time id="utc-clock">—</time></div>
            </div>
        </div>
    </section>

    <!-- A deliberately placed fictional flag for the source-reading puzzle; no credentials or private data. -->
    <?php source_seal('s1-source-index'); ?>
    <section class="section-space season-section" aria-labelledby="season-title">
        <div class="shell">
            <div class="section-heading"><div><p class="eyebrow section-eyebrow">Season one · Veil of the Nine Realms</p><h2 class="section-title" id="season-title">Claim your <span>place.</span></h2></div><p><?= count($catalog) ?> concealed trials, five separate Easter eggs and a new discovery-driven player experience.</p></div>
            <div class="season-grid">
                <a class="system-card season-card" href="challenges.php"><span class="season-symbol" aria-hidden="true">ᚠ</span><h3>Enter the trials</h3><p>Discover source seals and review hidden fictional security dossiers.</p><span class="system-detail"><?= count($catalog) ?> challenges →</span></a>
                <a class="system-card season-card" href="easter_eggs.php"><span class="season-symbol" aria-hidden="true">ᚱ</span><h3>The hidden runes</h3><p>Hidden Norse relics, independent claims and bonus XP.</p><span class="system-detail">Explore the archive →</span></a>
                <a class="system-card season-card" href="leaderboard.php"><span class="season-symbol" aria-hidden="true">ᛏ</span><h3>Hall of renown</h3><p>Compete for the podium and rise through the lifetime ranks.</p><span class="system-detail">View rankings →</span></a>
            </div>
        </div>
    </section>
    <?php egg_fragment_comment('egg-raven',2); ?>
    <section class="shell space-top"><?php case_door('s1-render-url','A fragment from the echo chamber'); ?></section>
    <section class="section-space"><div class="shell"><div class="section-heading"><div><p class="eyebrow">Explore the realms</p><h2 class="section-title">The archive &amp; <span>forge.</span></h2></div></div><div class="season-grid"><a class="system-card" href="articles.php"><span class="season-symbol" aria-hidden="true">ᚱ</span><h3>Research articles</h3><p>Original notes on evidence and defensive engineering.</p></a><a class="system-card" href="products.php"><span class="season-symbol" aria-hidden="true">ᛏ</span><h3>Forge inventory</h3><p>Explore our fictional merchandise and inventory records.</p></a><a class="system-card" href="dashboard.php"><span class="season-symbol" aria-hidden="true">ᛉ</span><h3>Player command</h3><p>Track your progress, customize your avatar and climb the ranks.</p></a></div></div></section>
    <section class="systems-section section-space" id="systems" aria-labelledby="systems-title">
        <div class="shell">
            <div class="section-heading">
                <div>
                    <p class="eyebrow section-eyebrow">Application architecture</p>
                    <h2 id="systems-title" class="section-title">The systems of <span>ARENA</span></h2>
                </div>
                <p>The public player portal, articles and inventory are active once configured. Private administration and integrations remain planned.</p>
            </div>
            <div class="row g-3 system-grid">
                <?php foreach ($systems as $system): ?>
                    <div class="col-12 col-sm-6 col-xl-3">
                        <article class="system-card h-100">
                            <div class="system-card-top">
                                <span class="system-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round" width="26" height="26"><?= $icons[$system['icon']] ?></svg>
                                </span>
                                <span class="system-kind"><?= e($system['kind']) ?></span>
                            </div>
                            <h3><?= e($system['name']) ?></h3>
                            <p><?= e($system['text']) ?></p>
                            <div class="system-detail"><span class="detail-line" aria-hidden="true"></span><?= e($system['detail']) ?></div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="roadmap-section section-space" id="roadmap" aria-labelledby="roadmap-title">
        <div class="shell roadmap-layout">
            <div class="roadmap-intro">
                <p class="eyebrow section-eyebrow">Development roadmap</p>
                <h2 id="roadmap-title" class="section-title">Forge the <span>future.</span></h2>
                <p class="muted-copy">From the application foundation to repeatable research benchmarks, every stage builds toward an isolated, evidence-driven platform.</p>
                <div class="roadmap-note"><span class="brand-mark" aria-hidden="true">ᛞ</span><span>Ragnarok research benchmarks belong in a separate, isolated laboratory. The public Arena is a puzzle-based training ground.</span></div>
            </div>
            <ol class="roadmap-list">
                <li class="roadmap-step current-step">
                    <span class="step-marker" aria-hidden="true"></span>
                    <div><h3>Foundation</h3><p>Landing page, runtime configuration and access boundaries.</p></div>
                    <span class="step-state">Complete</span>
                </li>
                <li class="roadmap-step current-step">
                    <span class="step-marker" aria-hidden="true"></span>
                    <div><h3>Player portal & discovery</h3><p>Accounts, personal progress, puzzle flags and leaderboards.</p></div>
                    <span class="step-state">This release</span>
                </li>
                <li class="roadmap-step">
                    <span class="step-marker" aria-hidden="true"></span>
                    <div><h3>Application systems</h3><p>Public articles and demo inventory; private administrative workflows and integrations remain planned.</p></div>
                    <span class="step-state">Planned</span>
                </li>
                <li class="roadmap-step">
                    <span class="step-marker" aria-hidden="true"></span>
                    <div><h3>Research validation</h3><p>Isolated fixtures, benchmarks and regression reporting.</p></div>
                    <span class="step-state">Planned</span>
                </li>
            </ol>
        </div>
    </section>

    <section class="about-section section-space" id="about" aria-labelledby="about-title">
        <div class="shell about-panel">
            <span class="about-rune" aria-hidden="true">ᛉ</span>
            <div>
                <p class="eyebrow section-eyebrow">Valhalla Security Labs</p>
                <h2 id="about-title" class="section-title">Built for discovery.</h2>
                <p>ARENA is an original research environment designed to help evaluate software security in a controlled setting. The current public season features concealed source seals, simulated security dossiers and Easter eggs. Read the rules before participating.</p>
            </div>
            <a href="about.php" class="arena-btn arena-btn-outline">About ARENA <span aria-hidden="true">↗</span></a>
        </div>
    </section>
</main>
<?php page_end(); ?>
