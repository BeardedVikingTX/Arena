<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/hunt.php';
page_start('About the project', 'Discover the purpose of ARENA, the Ragnarok research project, the player community and our approach to responsible security education.', 'about.php');
?>
<!-- ARENA{ARCHIVE_OF_FROST_219} -->
<main id="main-content" class="shell inner-page">
    <header class="page-heading">
        <p class="eyebrow">Valhalla Security Labs / Project ARENA</p>
        <h1>The proving <span>ground.</span></h1>
        <p>Built for curiosity. Forged through evidence. Open to anyone who wants to learn.</p>
    </header>
    <div class="content-layout">
        <article class="content-panel prose">
            <h2>What is ARENA?</h2>
            <p>ARENA is the public education and challenge portal of Valhalla Security Labs. It was conceived as a place to practice critical thinking, understand how application security failures are recognized, and learn to distinguish an interesting clue from a demonstrated issue. The current season offers original source-reading challenges, fictional security evidence dossiers and hidden Easter eggs rather than access to a live exploitation environment.</p>
            <h2>Why we created it</h2>
            <p>Security research benefits from repeatable exercises, trustworthy evidence and clear boundaries. ARENA gives curious learners a place to develop those habits without relying on other people's systems or real personal data. A correct answer should mean something: each challenge has a defined objective, a known solution and an attributable points award.</p>
            <h2>The Ragnarok connection</h2>
            <p>Ragnarok is the evolving Valhalla Security Labs security research project. Its intended direction is a modular, evidence-oriented platform for organizing authorized assessments, documenting findings, reducing noise and supporting human review. ARENA shares that philosophy but does not expose Ragnarok's internal assessment engines, credentials or automation to visitors.</p>
            <p>Future research modules may use separate MariaDB and PostgreSQL environments and synthetic records for repeatable benchmarks in an isolated lab. AI-assisted analysis, including a planned Claude integration, is a research direction; it is not required to play and is not active in this release.</p>
            <h2>Who can enter?</h2>
            <p>Everyone can read the public content and explore the published puzzles. A free pseudonymous player account is needed to submit flags, earn points, view personal progress and establish a place on the leaderboard. You do not need to be a professional security researcher, own Kali Linux or install hacking tools.</p>
            <h2>A community of responsible researchers</h2>
            <p>Beginners, developers, students, defenders and experienced researchers are welcome. The goal is learning, not damage. Read the scope rules, respect other players and report unexpected problems directly instead of trying to extend the challenge beyond its stated boundaries.</p>
        </article>
        <aside class="content-aside">
            <div class="content-panel"><span class="season-symbol" aria-hidden="true">ᛉ</span><h2>Our principles</h2><ul class="clean-list"><li>Permission before testing</li><li>Synthetic challenge material</li><li>Evidence over assumptions</li><li>Privacy-minded player accounts</li><li>Responsible disclosure</li></ul><a class="arena-btn arena-btn-outline" href="terms.php">Read the rules</a></div>
            <div class="content-panel"><h2>Begin your saga</h2><p class="muted-copy">Enter Season One and earn your first flag.</p><a class="arena-btn arena-btn-primary" href="challenges.php">Explore challenges</a></div>
            <details class="rune-secret content-panel"><summary>ᚺ A whisper in the archive</summary><p><span class="mono">EGG{FROST_RELIC_579}</span></p></details>
        <?php case_door('s1-render-form','An unexplained ink stain'); ?></aside>
    </div>
</main>
<?php page_end(); ?>
