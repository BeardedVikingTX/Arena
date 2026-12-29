<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
page_start('Privacy notice', 'Learn what ARENA stores for your player account, scores, sessions and contact messages.', 'privacy.php');
?>
<main id="main-content" class="shell inner-page">
    <header class="page-heading"><p class="eyebrow">Player data</p><h1>Privacy <span>notice.</span></h1><p>Understand which information is required to play and what is visible to other visitors.</p></header>
    <article class="content-panel prose reading-width">
        <h2>Player accounts</h2><p>Registration stores your selected handle, an Argon2id password hash, and registration timestamp. It does not require an email address. Your optional display name, bio, interests, skills, coarse region, pronouns, specialty, tagline, website and favorite tools are stored for your private profile. Your optional profile avatar is decoded and re-encoded as a JPEG stored in the database and served only to your signed-in session. Do not enter sensitive personal information or real credentials into a challenge.</p>
        <h2>Scoring and leaderboard</h2><p>The server stores solved challenge identifiers, claimed Easter egg identifiers, awarded points and capture timestamps. Raw submitted discovery codes are not written to the award tables. Your handle, score and discovery counts are shown publicly once you have earned points. Your profile details and password hash are not shown on the leaderboard.</p>
        <h2>Cookies and abuse prevention</h2><p>An essential session cookie supports authentication and form protection. An optional display preference cookie can remember reduced motion for 180 days. The application uses short-lived pseudonymous rate-limit identifiers derived from request IP addresses; the hosting service may also record standard access and error logs.</p>
        <h2>Third-party assets</h2><p>Fonts and Bootstrap are loaded from Google Fonts and jsDelivr. Those services receive normal browser request metadata. There is no advertising or analytics script in this version.</p>
        <h2>Contact and deletion</h2><p>Contact form submissions, if enabled by the site operator, are sent to Valhalla Security Labs by the hosting mail system. Include only information needed for your inquiry. Request account deletion or privacy assistance through <a href="contact.php">Contact</a>. Deleted accounts lose their recorded scores, optional profile data and avatar. Previous backups may retain data according to the operator’s retention policy.</p>
    </article>
</main>
<?php page_end(); ?>
