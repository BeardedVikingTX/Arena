<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/hunt.php';
// Contact mail uses a fixed, operator-verified sender; visitor content goes into the body only.
$error = '';
$enabled = configured() && ($settings['mail_enabled'] ?? false) === true &&
    filter_var($settings['mail_from'] ?? '', FILTER_VALIDATE_EMAIL) !== false;
$name = $reply = $category = $message = '';
$topics = ['General inquiry', 'Challenge feedback', 'Account assistance', 'Responsible disclosure'];
if (is_post()) {
    verify_post();
    $name = trim(post_value('name'));
    $reply = trim(post_value('email'));
    $category = post_value('category');
    $message = trim(post_value('message'));
    if (!$enabled) {
        $error = 'The contact form is not yet enabled. Please use the email address below.';
    } elseif (strlen($name) < 1 || strlen($name) > 100 || strlen($reply) > 254 ||
        !filter_var($reply, FILTER_VALIDATE_EMAIL) || !in_array($category, $topics, true) ||
        strlen($message) < 15 || strlen($message) > 4000 || post_value('website') !== '') {
        $error = 'Check your contact details and provide a message of at least 15 characters.';
    } else {
        try {
            if (!rate_allow('contact', 3, 3600)) {
                $error = 'Message limit reached. Please try again later.';
            } else {
                $body = "ARENA contact form\nTopic: {$category}\nName: {$name}\nReply email: {$reply}\n\n{$message}\n";
                $headers = ['From' => $settings['mail_from'], 'Content-Type' => 'text/plain; charset=UTF-8'];
                if (mail($config['contact'], 'ARENA inquiry', $body, $headers)) {
                    flash('Your message was accepted by the mail service. Thank you for contacting us.');
                    redirect('contact.php');
                }
                $error = 'Mail delivery could not be initiated. Please contact us directly.';
            }
        } catch (Throwable $errorObject) {
            $error = unavailable_message();
        }
    }
}
page_start('Contact Valhalla', 'Contact Valhalla Security Labs about ARENA challenges, accounts, research questions and responsible disclosure.', 'contact.php', false);
?>
<?php source_seal('s1-source-contact'); ?>
<main id="main-content" class="shell inner-page">
    <header class="page-heading"><p class="eyebrow">Open a communication channel</p><h1>Contact <span>Valhalla.</span></h1><p>Questions, challenge feedback, account help and responsible security reports are welcome.</p></header>
    <div class="content-layout">
        <section class="content-panel">
            <h2>Send a message</h2>
            <?php error_notice($error); ?>
            <?php if (!$enabled): ?><div class="notice">Mail setup is pending. You can still contact us directly using the address on this page.</div><?php endif; ?>
            <form method="post" action="contact.php" class="arena-form">
                <?php csrf_field(); ?>
                <div class="form-pair"><label for="name">Name<input id="name" name="name" maxlength="100" required value="<?= e($name) ?>" autocomplete="name"></label><label for="email">Reply email<input id="email" type="email" name="email" maxlength="254" required value="<?= e($reply) ?>" autocomplete="email"></label></div>
                <label for="category">Topic<select id="category" name="category"><?php foreach ($topics as $topic): ?><option<?= $category === $topic ? ' selected' : '' ?>><?= e($topic) ?></option><?php endforeach; ?></select></label>
                <label for="message">Message<textarea id="message" name="message" required minlength="15" maxlength="4000" rows="7"><?= e($message) ?></textarea></label>
                <div class="honey-field" aria-hidden="true"><label>Leave empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
                <p class="small-note">Do not send passwords, real tokens, private user information or executable attachments.</p>
                <button class="arena-btn arena-btn-primary" type="submit"<?= !$enabled || !secure_transport() ? ' disabled' : '' ?>>Send message</button>
            </form>
        </section>
        <aside class="content-aside">
            <div class="content-panel"><h2>Direct channel</h2><a class="contact-address" href="mailto:<?= e($config['contact']) ?>"><?= e($config['contact']) ?></a><p>For unexpected security problems, stop exercising the issue and send a concise, non-sensitive report.</p><a class="arena-btn arena-btn-outline" href="terms.php">Rules &amp; scope</a></div>
            <div class="content-panel"><h2>Project feedback</h2><p>Tell us which trials were clear, which hints helped and where you encountered accessibility issues.</p></div>
        <?php egg_fragment_mark('egg-frost',2,'ᚺ · Relay mark'); case_door('s1-query-ledger','A fractured ledger note'); ?></aside>
    </div>
</main>
<?php page_end(); ?>
