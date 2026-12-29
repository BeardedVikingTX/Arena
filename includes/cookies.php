<?php
declare(strict_types=1);
if (!defined('ARENA_ENTRY')) {
    http_response_code(404);
    exit;
}
?>
<dialog class="preferences-dialog" id="preferences-dialog" aria-labelledby="preferences-title">
    <form id="preferences-form">
        <div class="dialog-heading">
            <h2 id="preferences-title">Site preferences</h2>
            <button class="icon-button close-dialog" type="button" data-close-preferences aria-label="Close preferences">×</button>
        </div>
        <p>ARENA uses an essential, host-only session cookie for sign-in, form protection and account activity. No advertising or analytics cookies are used. You can optionally remember a display preference on this device.</p>
        <p class="small-note">Bootstrap and web fonts are loaded from jsDelivr and Google Fonts. These providers receive normal network request information when their assets load.</p>
        <fieldset class="motion-options">
            <legend>Motion and visual effects</legend>
            <label><input type="radio" name="motion" value="system" checked> Match device settings (recommended)</label>
            <label><input type="radio" name="motion" value="reduced"> Reduce animations</label>
        </fieldset>
        <label class="remember-option"><input type="checkbox" id="remember-preference"> Remember on this device for 180 days</label>
        <div class="dialog-actions">
            <button type="submit" class="arena-btn arena-btn-primary">Apply preferences</button>
            <button type="button" class="arena-btn arena-btn-outline" id="clear-preferences">Clear saved preference</button>
        </div>
        <p class="small-note" role="status" id="preferences-status"></p>
    </form>
</dialog>
