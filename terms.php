<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
page_start('Rules of engagement', 'ARENA participation rules, challenge boundaries, points, responsible conduct and security reporting.', 'terms.php');
?>
<main id="main-content" class="shell inner-page">
    <header class="page-heading">
        <p class="eyebrow">The ARENA covenant</p><h1>Rules of <span>engagement.</span></h1>
        <p>Read the boundaries before participating. Public access is not blanket permission to test infrastructure.</p>
    </header>
    <div class="notice notice-warning"><strong>Scope:</strong> Only the expressly published, self-contained challenge content and normal flag-submission functionality are available for play. No live penetration testing is authorized by these rules.</div>
    <div class="content-layout">
        <article class="content-panel prose">
            <h2>1. Permitted activities</h2>
            <ul><li>Browse the public Arena pages, inspect the deliberately published puzzle content, solve fictional evidence exercises and discover intended easter eggs.</li><li>Create and use your own player account, submit legitimate puzzle answers and review your own dashboard and profile.</li><li>Learn from the public materials, discuss general concepts and report unexpected issues privately.</li></ul>
            <h2>2. Excluded systems and actions</h2>
            <p>All server infrastructure, hosting control panels, databases, account/session mechanisms, mail services, other Valhalla subdomains, third-party systems and other players are outside challenge scope. Do not run live vulnerability scans, brute-force credentials or flags, perform active exploitation, trigger service disruption, circumvent access controls, retrieve real data, or use the site to test external systems. The presence of a public hostname or a fictional clue does not extend permission.</p>
            <h2>3. Fair play</h2>
            <p>Use your own account. Submit answers you have solved, do not share active flags publicly, and do not automate flag guessing, scoreboard manipulation or account creation. CTF and Easter egg points use separate ledgers and are recorded once per player and discovery. Rank is for recreation and education; points have no monetary value and are not a promise of a prize or bug bounty.</p>
            <h2>4. Conduct and content</h2>
            <p>Use a non-identifying handle and do not impersonate others, post personal information, harass participants or send spam. We may moderate access and remove abusive or misleading player accounts or scores. The public leaderboard reveals only a player's chosen handle, earned score and discovery counts.</p>
            <h2>5. Responsible reporting</h2>
            <p>If you encounter a real, unintended issue, stop exercising it and contact Valhalla Security Labs with a concise description and non-sensitive evidence. Do not deepen access, collect private information or publish details while the issue is under review. Ask for explicit written permission if an activity falls outside the published puzzles.</p>
            <h2>6. Availability and changes</h2>
            <p>This is an evolving educational project. Challenges, scoring, features and availability may change. Separate research lab access, if offered in the future, will have its own written authorization and scope. Nothing here grants authorization to test unrelated services or overrides your obligations to other parties.</p>
            <h2>7. Account and privacy information</h2>
            <p>Review the <a href="privacy.php">privacy notice</a> for information about accounts, sessions, rankings and contact messages. Contact us for help or account deletion requests.</p>
        </article>
        <aside class="content-aside">
            <div class="content-panel"><h2>Before the trial</h2><ul class="clean-list"><li>Stay inside published puzzles.</li><li>Respect every player.</li><li>Keep real data out of submissions.</li><li>Report unexpected defects privately.</li></ul><a class="arena-btn arena-btn-primary" href="challenges.php">Enter the trials</a></div>
            <details class="content-panel rune-secret"><summary>ᛞ An ancient oath-mark</summary><p><span class="mono">EGG{OATH_KEEPER_625}</span></p></details>
            <div class="content-panel"><h2>Need clarification?</h2><p>When in doubt, ask before proceeding.</p><a href="contact.php" class="arena-btn arena-btn-outline">Contact Valhalla</a></div>
        </aside>
    </div>
</main>
<?php page_end(); ?>
