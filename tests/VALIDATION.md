# ARENA 0.3.1 validation

## Offline verification performed

- Existing route and link references; complete original artwork, new WebP README banner, six article/product images and README image paths.
- 11 current CTF discoveries, five independent relics, 16 unique identifiers and the original 2,415 XP total.
- Independently reproduced HMAC derivation with **test-only** fixture keys: distinct installation keys produce different code values, all 16 generated codes match the new format, and each egg's two ordered fragments reconstruct its expected code.
- Verified all ten fragment placements and three source seals are present, eight concealed case doors still match their dossiers, and no raw current flag is hard-coded in public PHP source.
- Exact format validation, CSRF/rate-limit and server-side matching declarations; corrected login rehash reference remains in place.
- Exact leaderboard SELECT executed against synthetic in-memory SQLite rows, including prior CTF XP and new egg XP, and duplicate fixture award rejection.
- Additive schema, private settings separation, sitemap XML, JavaScript syntax and PHP token-delimiter balance.
- A native PHP discovery-helper test is supplied for running in an environment with PHP.

## Not verified

PHP runtime/lint, actual MariaDB schema, session behavior, browser rendering, real form submissions, media processing, WAF, mail delivery and hosting configuration were not available for live verification in this workspace. The local Chromium launcher does not have a functioning binary target. External Bootstrap release/SRI was inherited and not independently reverified. Offline checks are not a security audit or production-readiness guarantee.

No live server or GitHub repository modification was made. Run the staging checklist and preserve working live credentials. No schema migration is required from 0.3.0; old claims remain recorded, and the new private hunt key changes future code values.
