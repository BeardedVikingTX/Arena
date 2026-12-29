# ARENA 0.3.1 staging checks

Use a private staging copy of your own portal and temporary test accounts. Back up the existing DB and configuration before any import. These are ordinary functional checks, not exploit tests.

- [ ] Lint PHP files using a working CLI or CGI executable: find public -name '*.php' -exec php -l {} \;
- [ ] If upgrading from 0.2 only, import upgrade_0.3.sql into the correct ARENA DB; verify all five new tables and existing data. No migration is needed from 0.3.0.
- [ ] Preserve your working config.php and private settings. Add a new, distinct 64-hex hunt_key outside every web root. Verify original player login works with the previous password and the earlier password rehash bug is fixed.
- [ ] Confirm HTTPS, session expiry, CSRF on normal forms, database least privilege, and hosting protections.
- [ ] Register a temporary account. Save ordinary profile information; verify it persists, and that the public rankings expose only handle and discovery counts/XP.
- [ ] Verify GD is enabled. Upload a normal JPEG, PNG and supported WebP; verify a bounded derivative appears in the profile; original filename and uploaded bytes are not served. Test normal invalid format/oversize rejection, removal and signed-out behavior; do not provide executable media.
- [ ] Open the CTF and egg command pages: 11 new CTFs, 2,155 CTF XP, five eggs, 260 egg XP. Discover the intentionally published codes using source comments, public content and the fictional evidence review. Find both matching fragments for each egg and assemble them in order. Submit each through the correct form. Verify that a malformed code, wrong prefix, wrong length, incorrect code and retired code are rejected without changing XP. Verify the correct current code is accepted once. Missing or reused hunt key must pause claims rather than disable accounts.
- [ ] Confirm medium and hard cases require two correct choices, the extreme case requires four. Invalid review decisions do not reveal a code.
- [ ] Use the standard form to repeat a previously claimed code; verify no additional XP. Confirm another test account has its own distinct scores.
- [ ] Check Season Zero historical points and new points both contribute to the lifetime score, with separate CTF and egg totals. Check timeline and seven-day UTC chart against recorded results.
- [ ] Verify three podium cards, up to seven remaining ranks, no invented scores in unclaimed positions, deterministic ties and mobile ordering.
- [ ] Verify all three articles and three fictional products display their corresponding original WebP artwork. Unpublished entries should not render.
- [ ] Use the contact form for a normal test message only if mail was previously configured. Verify the mail service accepts and delivers it.
- [ ] Check responsive navigation and layout at 320px, 390px, 768px, 1440px, and large screens. Test accessible focus and reduced motion.
- [ ] Review actual privacy and retention practices. Remove staging accounts using your operator's account and retain secure backups.

- [ ] From the package root, run python3 tests/check_source.py, and if PHP is available, php tests/discovery_test.php. In a separate staging configuration, confirm independently generated hunt keys produce different codes and do not change existing ledger rows.
