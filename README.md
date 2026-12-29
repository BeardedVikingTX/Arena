<div align="center">

<img src="docs/assets/arena-banner.webp" alt="ARENA — Valhalla Security Labs, Veil of the Nine Realms" width="100%">

# ᛉ PROJECT ARENA ᛉ

**The proving ground of Valhalla Security Labs.**

*Explore the realms. Discover their secrets. Forge your reputation.*

[![Enter ARENA](https://img.shields.io/badge/ENTER-ARENA-65D9EC?style=for-the-badge&logo=firefoxbrowser&logoColor=white&labelColor=0B1520)](https://arena.valhallasecuritylabs.com)
[![Valhalla Security Labs](https://img.shields.io/badge/VALHALLA-SECURITY%20LABS-C9A86A?style=for-the-badge&labelColor=0B1520)](https://valhallasecuritylabs.com)
[![Repository](https://img.shields.io/badge/GITHUB-ARENA-EEEFF4?style=for-the-badge&logo=github&labelColor=0B1520)](https://github.com/BeardedVikingTX/Arena)

[![Release](https://img.shields.io/badge/release-0.3.1-65D9EC?style=flat-square)](CHANGELOG.md)
[![PHP](https://img.shields.io/badge/PHP-8.5%20target-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![MariaDB](https://img.shields.io/badge/MariaDB-database-003545?style=flat-square&logo=mariadb&logoColor=white)](https://mariadb.org/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![Argon2id](https://img.shields.io/badge/passwords-Argon2id-2F855A?style=flat-square)](#security)
[![Season One](https://img.shields.io/badge/season-VEIL%20OF%20THE%20NINE%20REALMS-9575CD?style=flat-square)](#season-one)
[![CTF](https://img.shields.io/badge/CTF-11%20discoveries-0F6B87?style=flat-square)](#season-one)
[![Eggs](https://img.shields.io/badge/eggs-5%20relics-C9A86A?style=flat-square)](#season-one)
[![GitHub stars](https://img.shields.io/github/stars/BeardedVikingTX/Arena?style=flat-square&logo=github)](https://github.com/BeardedVikingTX/Arena/stargazers)

[**Play**](https://arena.valhallasecuritylabs.com) · [**Overview**](#overview) · [**Challenges**](#season-one) · [**Architecture**](#architecture) · [**Install**](#installation) · [**Rules**](#security) · [**Contact**](#contact)

</div>

---

<a name="overview"></a>

## ᚠ What is ARENA?

ARENA is a public, gamified cybersecurity education and capture-the-flag platform developed by **Valhalla Security Labs**. Combining Norse mythology, futuristic user interfaces and a discovery-driven training experience, ARENA invites curious learners to explore original challenges, review fictional security evidence, uncover hidden relics and establish a place in the Hall of Renown.

The project was inspired by **Ragnarok**, Valhalla's evolving security research platform. ARENA is its educational proving ground, not a public interface for operating Ragnarok or testing unrelated systems.

No professional certification or special hardware is required to begin. Visitors may explore the public material; players can register for free to earn experience points, track progress and compete in the rankings.

> **Research philosophy:** Evidence before assumptions. Authorization before assessment. Responsible disclosure before everything else.

<a name="season-one"></a>

## ⚔️ Season One

<div align="center">

| **11** | **5** | **2,415** | **7** |
| :---: | :---: | :---: | :---: |
| CTF discoveries | Easter egg relics | Season XP | Lifetime ranks |

</div>

**Veil of the Nine Realms** replaces an ordinary challenge directory with a web-wide discovery hunt. Challenge locations and answers are deliberately omitted from this README.

### Capture the flag

| Tier | Discoveries | XP | Training focus |
| :--- | ---: | ---: | :--- |
| 🟢 Simple | 3 | 180 | Observation and intentional public-source seals |
| 🔵 Medium | 4 | 650 | Fictional output-handling and database evidence reviews |
| 🟣 Hard | 3 | 825 | Synthetic object-authorization policy cases |
| 🟠 Extreme | 1 | 500 | Fictional media execution-risk assessment |
| **CTF total** | **11** | **2,155** | |
| **Easter eggs** | **5** | **260** | Fragmented relic hunt |
| **Season total** | **16** | **2,415** | |

The security dossiers explore concepts related to XSS, SQL injection, IDOR and code-execution risk through authored, non-executable evidence. They ask players to identify a control concern, evaluate the confidence of a finding and distinguish observed behavior from unsupported impact claims. **Real injection, authorization bypass or executable uploads are not implemented as flag triggers on the public portal.**

### The hidden relics

Five Easter eggs are scattered into ten matching fragments. Each relic must be assembled in order before its code can be reported. The hunt is independent from the CTF ledger, and deliberately concealed in normal public content and source.

The formats differ:

```text
CTF: ARENA{S1_<16 uppercase hexadecimal characters>}
EGG: EGG{S1_<16 uppercase hexadecimal characters>}
```

Codes are derived from a deployment-specific private key. The public source repository does not contain the live flag values; the source does still document the mechanics and placement logic. Challenges use stable identifiers so changing codes does not reset previous scores. The server validates submissions and records each award exactly once per player and discovery.

<div align="center">

[![CTF Command](https://img.shields.io/badge/CTF-COMMAND-65D9EC?style=for-the-badge&labelColor=0B1520)](https://arena.valhallasecuritylabs.com/challenges.php)
[![Easter Egg Command](https://img.shields.io/badge/RELIC-HUNT-C9A86A?style=for-the-badge&labelColor=0B1520)](https://arena.valhallasecuritylabs.com/easter_eggs.php)

</div>

## 🛡️ The player experience

| | Feature | Description |
| :---: | :--- | :--- |
| ᛉ | **Player identity** | Pseudonymous registration and private profiles |
| ᚱ | **Personal avatar** | Bounded raster uploads re-encoded to JPEG |
| ᛏ | **CTF command** | Concealed challenges, tier progress and flag claims |
| ᛟ | **Relic command** | Independent Easter egg validation and XP |
| ᛗ | **Command-center HUD** | Lifetime XP, seven-day activity, capture timeline and tier completion |
| ᚺ | **Hall of Renown** | Championship podium for the top three, followed by positions 4–10 |
| ᛞ | **Raven Archive** | Database-backed educational articles |
| ᚠ | **Forge Inventory** | Original fictional merchandise and demo inventory |

### Lifetime rank ladder

| Rank | Minimum XP |
| :--- | ---: |
| Initiate | 0 |
| Shieldbearer | 150 |
| Runesmith | 300 |
| Jarl | 500 |
| Einherjar | 1,000 |
| Realmwarden | 1,800 |
| Allfather | 2,300 |

Season Zero's earned awards remain in the lifetime ledger. Season One scoring does not erase previous accomplishments.

## 🌌 The worlds of ARENA

The interface pairs an original cyber-Viking visual identity with responsive layouts, rune-inspired emblems, motion preferences and optimized artwork. These are original illustrative assets, not live screenshots.

<table>
  <tr>
    <td width="33%" align="center"><img src="public/assets/img/archive-evidence.webp" alt="Holographic security shield and evidence notebook" width="100%"><strong>Evidence before assumptions</strong></td>
    <td width="33%" align="center"><img src="public/assets/img/archive-gates.webp" alt="Futuristic archive containing luminous records" width="100%"><strong>Guarding the gates</strong></td>
    <td width="33%" align="center"><img src="public/assets/img/archive-media.webp" alt="Futuristic photograph review station" width="100%"><strong>The media forge</strong></td>
  </tr>
  <tr>
    <td colspan="3">The <a href="https://arena.valhallasecuritylabs.com/articles.php">Raven Archive</a> publishes original educational articles drawn from MariaDB.</td>
  </tr>
  <tr>
    <td align="center"><img src="public/assets/img/product-emblem.webp" alt="Norse rune metal emblem" width="100%"><strong>Raven Emblem</strong></td>
    <td align="center"><img src="public/assets/img/product-ledger.webp" alt="Obsidian field ledger with silver knotwork" width="100%"><strong>Field Ledger</strong></td>
    <td align="center"><img src="public/assets/img/product-mug.webp" alt="Black Norse raven mug" width="100%"><strong>Forge Mug</strong></td>
  </tr>
  <tr>
    <td colspan="3">The <a href="https://arena.valhallasecuritylabs.com/products.php">Forge Inventory</a> is a fictional catalog with item images, descriptions, SKUs and demonstration stock. No actual orders or payments are processed.</td>
  </tr>
</table>

<a name="architecture"></a>

## 🏗️ Architecture

ARENA separates public content, player authentication, discovery validation and persistent awards. Private setup material stays outside all web document roots.

```mermaid
flowchart TD
    V[Visitor or player] --> P[Public PHP pages]
    P --> A[Player session and CSRF]
    P --> C[Published articles and demo products]
    A --> H[CTF and relic claim validation]
    H --> K[Private season configuration]
    H --> L[Unique award ledgers]
    A --> S[Private profile and bounded media service]
    C --> D[(MariaDB)]
    L --> D
    S --> D
    D --> R[Dashboard and Hall of Renown]
```

### Technology stack

| Layer | Technology |
| :--- | :--- |
| Application | PHP 8.1+ syntax; PHP 8.5 deployment target |
| Database | MariaDB / PDO with native prepared statements |
| Authentication | Argon2id password hashing; server sessions |
| Frontend | Bootstrap 5.x, custom CSS, JavaScript, responsive layouts |
| Media | Compressed WebP artwork; GD raster re-encoding for avatars |
| Deployment | HTTPS-enabled Apache / cPanel shared hosting |
| Visual identity | Orbitron, Oxanium, Cinzel, Space Grotesk, JetBrains Mono and Noto Sans Runic |

### Data model

| Table | Purpose |
| :--- | :--- |
| `arena_users` | Handles, password hashes and core user fields |
| `arena_solves` | CTF awards and timestamped historical progress |
| `arena_egg_claims` | Independent relic awards |
| `arena_profiles` | Optional private profile details |
| `arena_avatars` | Re-encoded private JPEG derivatives |
| `arena_articles` | Published educational articles |
| `arena_products` | Published fictional inventory records |
| `arena_limits` | Temporary pseudonymous rate-limit buckets |

<a name="installation"></a>

## 🚀 Installation

**Read the complete [installation and upgrade guide](docs/INSTALL.md) before deployment.**

### Existing ARENA 0.3.0 installation

1. Back up the existing application, database and private configuration.
2. Preserve your live `config.php` and private `settings.php`.
3. Generate a distinct per-installation hunt key on your own server:

   ```bash
   openssl rand -hex 32
   ```

4. Add `hunt_key` to your existing private settings file. Keep the key separate from your rate-limit key. Never commit it to Git.
5. Upload the contents of the repository's `public/` directory only, preserving custom hosting protections.
6. Validate on HTTPS staging using [the deployment checklist](tests/DEPLOYMENT_CHECKLIST.md).

No database migration is needed when upgrading from 0.3.0. The previous challenge codes cease to be accepted, but already-awarded XP remains unchanged.

### Fresh installation / upgrading from 0.2

Follow [docs/INSTALL.md](docs/INSTALL.md) for schema import, dedicated permissions, private configuration, HTTPS, GD and mail settings.

<a name="security"></a>

## 🔒 Security & rules of engagement

ARENA is open for legitimate discovery of the published game materials. It **does not authorize arbitrary testing** of the hosting server, real accounts, production database, mail service, other Valhalla domains or any external infrastructure.

- Only deliberately published fictional challenge material and normal game functionality are in scope.
- Do not submit attack payloads to the production application, manipulate account records, execute uploaded files, or automate code guessing.
- Public signup and private profile records are deliberately distinct from training evidence.
- Player passwords use Argon2id; state-changing forms require CSRF validation; native PDO prepared statements and location-bound private configuration are used.
- Avatar originals are not published. Processed JPEG bytes are delivered only through the signed-in player's endpoint.
- Submission values must match the defined flag format and server-generated code. XP is not supplied by the client.
- The design includes rate limiting and unique database constraints; these are safeguards, not a guarantee of production security.

Unexpected real issues should be reported through the [responsible disclosure policy](SECURITY.md), not exploited further. In-game points do not constitute a promise of a bounty or financial reward.

[Read the participation rules](https://arena.valhallasecuritylabs.com/terms.php) · [Privacy notice](https://arena.valhallasecuritylabs.com/privacy.php)

## 🧭 Roadmap

| Status | Milestone |
| :---: | :--- |
| ✅ | Player registration, profiles and private avatars |
| ✅ | CTF and separate relic ledgers |
| ✅ | Deployment-specific codes and fragmented relics |
| ✅ | Dashboard charts and top-ten rankings |
| ✅ | Database-backed articles and fictional inventory |
| 🔭 | Additional themed seasons, evidence dossiers and achievements |
| 🔭 | Account recovery and operator moderation workflows |
| 🔭 | Private administration and separately isolated research-lab design |

Roadmap items are plans, not features currently implemented or promised.

## 🤝 Contributions

Suggestions, bug fixes, accessibility improvements and original puzzle submissions are welcome. Read [CONTRIBUTING.md](CONTRIBUTING.md) before submitting changes. Avoid posting current live codes, private keys, personal data or sensitive defect details in public issues.

The source is intended for a public repository; **no project-wide license has been selected in this package**. Consult the repository owner's licensing decision before redistribution or reuse.

## 📋 Validation

Offline integrity checks and a synthetic SQLite scoring fixture are included in `tests/`. PHP, MariaDB, avatar processing, live browser behavior and hosting configuration require real staging validation. See [validation status](tests/VALIDATION.md). No live deployment is performed by this package.

<a name="contact"></a>

## 📡 Contact

<div align="center">

**Valhalla Security Labs**

Developed by **Aubrey W. Love** — *AKA Bearded Viking*

**HQ:** DFW Metroplex, Texas, USA  
Planet Earth · Quadrant 9 · Sub-Section 14.3-Gamma

[Website](https://valhallasecuritylabs.com) · [ARENA](https://arena.valhallasecuritylabs.com) · [GitHub](https://github.com/BeardedVikingTX/Arena)

[info@valhallasecuritylabs.com](mailto:info@valhallasecuritylabs.com) · 692-338-2771

---

**ᛉ ENTER AS AN INITIATE. RISE AS ALLFATHER. ᛉ**

*Forged in Valhalla. Driven by curiosity. Bound by responsibility.*

</div>
