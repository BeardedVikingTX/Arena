# ARENA installation and upgrade guide

Valhalla Security Labs · arena.valhallasecuritylabs.com

This guide covers the additive upgrade from ARENA 0.2.0 and the code-only upgrade from 0.3.0. It preserves your existing player account records, Argon2id password hashes, and Season Zero score history. It adds an independent Easter egg claim ledger, a concealed discovery hunt, an expanded private profile with avatar uploads, a points HUD, top-three podium plus places four through ten, and a MariaDB-backed article and fictional product archive.

## Upgrading from 0.3.0 to 0.3.1

No SQL import is necessary. Back up the working code, database and configuration first. Generate a new distinct 64-character hex key using `openssl rand -hex 32` and add the following entry to the existing private `settings.php` array (replace the placeholder privately):

```php
'hunt_key' => 'YOUR_NEW_64_CHARACTER_HEX_KEY',
```

Do not overwrite your working settings or reuse the rate-limit key. Upload only the public directory contents, preserving customized config.php and .htaccess. The normal account system remains independent of hunt configuration, but challenge discovery and submission are paused until the new key is valid. All published codes rotate; existing awards keep their original stable discovery IDs. A code discovered before the update but not yet claimed must be rediscovered. Back up the private hunt key securely; changing it later rotates codes again. Build/staging verification is required before publication.

For 0.2 upgrades or fresh installs, follow the sections below and configure hunt_key as above as well.

## Important boundary

This is a publicly accessible education portal on shared hosting, not a vulnerable web application. CTFs are intentionally published source seals and **prewritten fictional evidence-review dossiers** representing output handling, database instruction/data separation, object authorization, and upload execution-risk decisions. They do not contain working exploits, live vulnerability endpoints, payload execution, remote callbacks, unauthorized records, or a file execution challenge. The media review case is distinct from the avatar uploader. The avatar uploader limits, decodes, and re-encodes ordinary raster images; it does not inspect or execute embedded programs. Keep any deliberately vulnerable laboratory on a separate, isolated environment, never the same account as real player data, other websites, or secrets. No real sales or checkout are enabled.

## Upgrade your EXISTING ARENA 0.2 installation

1. Back up the existing document root, private settings, and ARENA database. Confirm the backup can be restored before making changes.
2. Extract the package locally. Use phpMyAdmin to select your **existing ARENA database** (not MyCitadel). Import **database/upgrade_0.3.sql** using the schema/operator account. It creates five new tables and seeds three original articles and three fictional products. It does not drop, overwrite, or reset existing user/solve rows. Re-import uses IF NOT EXISTS and INSERT IGNORE so seeded records already present are not overwritten. DDL is not fully transactional; check phpMyAdmin import results and do not proceed on errors.
3. Verify the existing tables `arena_users`, `arena_solves`, `arena_limits` and five new tables exist. The existing application account needs SELECT, INSERT, and UPDATE on the ARENA tables. Keep its limited privileges and do not assign it other project databases.
4. Upload the **contents of public/** into the existing ARENA subdomain document root. **Preserve your working live config.php and arena-private/settings.php!** The bundled config.php is a template; if you already customized private_config_path, keep your existing path. Optionally change its version to 0.3.1. The new CSS/JS version is pinned in shared layout files so it loads even if your existing metadata version was left unchanged.
5. Preserve any customized .htaccess protections. The supplied .htaccess files deny directory listings, internal helpers, and common sensitive file types; merge with rather than remove your security rules. Do not upload database/, tests/, arena-private/, the ZIP, or this README inside a public document root.
6. Verify the same PHP 8.5 setup, PDO MySQL/MariaDB, Argon2id, sessions and HTTPS remain enabled. For avatars, enable **gd** with JPEG, PNG and (if desired) WebP support. Confirm the PHP upload/post size permits a 2 MB photo, and keep your hosting security protections enabled. Avatar uploads are disabled when GD is missing. Contact mail continues to use your existing private settings.
7. Test on private staging before opening the upgraded registration and upload features. Read tests/DEPLOYMENT_CHECKLIST.md. The earlier undefined password hash variable in login.php is corrected in this release.
8. Review the updated privacy and rules pages, actual retention/moderation requirements, and your hosting plan's permissions before publication.

Fresh install only: import database/mariadb.sql into a new empty MariaDB database, then import database/upgrade_0.3.sql. Use a new dedicated application user, and copy the sample private config outside ALL public document roots. Set private_config_path to the actual absolute path, keep it secret-free, and generate the rate_limit_key privately with `openssl rand -hex 32`. Setup details from the foundation remain applicable. Do not use old credentials or commit your filled private settings.

## Discovery and score model

Eleven new CTF discoveries (2,155 XP) and five independent Easter eggs (260 XP). Current season total: **2,415 XP**. Season Zero's previous 550 XP remains in the lifetime leaderboard; its old challenges are retired from submission. Users can no longer earn new credit for those old flags.

| Difficulty | New CTFs | XP |
|---|---:|---:|
| Simple | 3 | 180 |
| Medium | 4 | 650 |
| Hard | 3 | 825 |
| Extreme | 1 | 500 |
| Total | 11 | 2,155 |

- CTF codes use ARENA{S1_…}; egg codes use EGG{S1_…}, with exactly sixteen uppercase hexadecimal characters after the season marker. Each egg is assembled from two matching fragments. Discovery submission does not accept client-supplied point values.
- The CTF command page lists difficulty counts and progress, not undiscovered case names/locations. Browse public content, source comments, and rune-marked doors; the case files reveal a code after the correct fictional review decision(s).
- Starting scores are retained. The old six titles are retained for the lifetime timeline only.
- New XP milestones: Initiate 0, Shieldbearer 150, Runesmith 300, Jarl 500, Einherjar 1000, Realmwarden 1800, Allfather 2300.
- The leaderboard combines CTF and egg awards, ranks by XP then CTF count then egg count then handle, and shows the top three plus positions 4–10. Empty positions display as unclaimed, never invented scores.
- The database unique keys prevent duplicate credit. The dashboard derives all displayed statistics from actual persisted awards.

## Database tables

| Table | Role |
|---|---|
| arena_users | Existing accounts, Argon2id hashes, display name and bio |
| arena_solves | Existing and new CTF awards; one unique player/challenge |
| arena_limits | Existing pseudonymous request-rate buckets |
| arena_profiles | Optional private player details, one row per player |
| arena_avatars | One bounded re-encoded JPEG per player; private delivery |
| arena_egg_claims | Independent immutable egg awards |
| arena_articles | Published article title, category, summary, body, image reference and alt |
| arena_products | Published fictional products, SKU, description, demo price, stock, image reference and alt |

Image binaries for articles and products are compressed WebP assets under public/assets/img. Their metadata and paths are in the database. Avatars are stored as re-encoded JPEG bytes in MariaDB, never as user-controlled public files. No actual product transaction, publishing admin interface, password reset, or PostgreSQL admin portal is implemented. The owner can update article/product text, stock, and publication flags using a separate operator account in phpMyAdmin; text is escaped by the public views.

## Maintenance

Maintain the base package's account and database protections, time-limited sessions, CSRF, prepared statements, and rate limits. Rates are basic first-layer controls, not a comprehensive anti-abuse system. Use an operator account to purge expired rate records (DELETE FROM arena_limits WHERE expires_at < UTC_TIMESTAMP()) and manage moderation. Keep media libraries patched. Keep secrets outside all web roots and repositories. No public player directory exposes private profile fields or avatar bytes; avatar.php uses the current session only. Removing an avatar overwrites its stored bytes with an empty value (backups may retain earlier copies). Review backup/log retention.

The Bootstrap pin and integrity strings are inherited from 0.2; independently verify external dependency release and SRI before changing them. The graph and podium use local CSS and server-rendered accessible progress bars.

## Validation

The included static checks and fixture tests do not establish production readiness or guarantee security. PHP, MariaDB and live browser rendering were not available in this workspace. Complete the staging checklist before enabling public use. No live hosting changes were made.
