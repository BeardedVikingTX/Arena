-- ARENA 0.3 additive migration, for the SAME database as 0.2.
-- Back up first. No DROP, DELETE, ALTER or UPDATE of existing player tables.
-- Existing users, password hashes and earned CTF points are preserved.
-- Run with the schema/operator account, not the application's restricted DB user.
CREATE TABLE IF NOT EXISTS arena_profiles (
    user_id BIGINT UNSIGNED NOT NULL,
    tagline VARCHAR(80) NOT NULL DEFAULT '',
    pronouns VARCHAR(40) NOT NULL DEFAULT '',
    region VARCHAR(80) NOT NULL DEFAULT '',
    specialty VARCHAR(100) NOT NULL DEFAULT '',
    skills VARCHAR(300) NOT NULL DEFAULT '',
    interests VARCHAR(300) NOT NULL DEFAULT '',
    favorite_tools VARCHAR(300) NOT NULL DEFAULT '',
    website VARCHAR(200) NOT NULL DEFAULT '',
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    CONSTRAINT fk_arena_profiles_user FOREIGN KEY (user_id) REFERENCES arena_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Private, re-encoded JPEG only; no original filename or uploaded executable file is stored.
CREATE TABLE IF NOT EXISTS arena_avatars (
    user_id BIGINT UNSIGNED NOT NULL,
    image_data MEDIUMBLOB NOT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    CONSTRAINT fk_arena_avatars_user FOREIGN KEY (user_id) REFERENCES arena_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Independent egg ledger. One immutable award per player and egg.
CREATE TABLE IF NOT EXISTS arena_egg_claims (
    user_id BIGINT UNSIGNED NOT NULL,
    egg_id VARCHAR(48) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    awarded_points SMALLINT UNSIGNED NOT NULL,
    claimed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, egg_id),
    KEY ix_arena_egg_claimed (claimed_at),
    CONSTRAINT fk_arena_eggs_user FOREIGN KEY (user_id) REFERENCES arena_users(id) ON DELETE CASCADE,
    CONSTRAINT ck_arena_egg_points CHECK (awarded_points > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS arena_articles (
    slug VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL,
    summary VARCHAR(500) NOT NULL,
    body MEDIUMTEXT NOT NULL,
    image_path VARCHAR(180) NOT NULL,
    image_alt VARCHAR(180) NOT NULL,
    published TINYINT(1) NOT NULL DEFAULT 1,
    published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (slug), KEY ix_arena_articles_public (published, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS arena_products (
    slug VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    sku VARCHAR(40) NOT NULL,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL,
    description TEXT NOT NULL,
    image_path VARCHAR(180) NOT NULL,
    image_alt VARCHAR(180) NOT NULL,
    demo_price DECIMAL(9,2) UNSIGNED NOT NULL,
    stock_qty INT UNSIGNED NOT NULL,
    published TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (slug), UNIQUE KEY uq_arena_product_sku (sku), KEY ix_arena_products_public (published, name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Original fictional content. INSERT IGNORE preserves any operator edits on re-import.
INSERT IGNORE INTO arena_articles (slug,title,category,summary,body,image_path,image_alt) VALUES
('evidence-before-assumptions','Evidence before assumptions','Research discipline','A finding begins with evidence, not a scanner label.','Evidence is the bridge between a suspected defect and a responsible report. Establish what the expected behavior is, preserve only necessary fictional or authorized evidence, and distinguish an observation from a conclusion.\n\nA strong report identifies limitations and suggests remediation. A status code alone is not proof of impact. The Arena case files use invented records so that you can practice these decisions without touching a real account.','assets/img/archive-evidence.webp','futuristic shield hologram and evidence notebook'),
('guarding-the-gates','Guarding the gates','Access control','Why permissions must apply to every object and every request.','A user being signed in is not the same as a user being authorized to access a particular object. A robust application checks the relationship between the authenticated identity, the requested object and its intended action.\n\nThe public product archive and article collection contain only published records. Private player information belongs to its owner. The fictional case dossiers illustrate why these boundaries matter, without exposing live record identifiers.','assets/img/archive-gates.webp','illuminated digital records in a secure archive'),
('safer-media','The media forge','Defensive engineering','Treat user-provided files as data, not trusted instructions.','A profile picture should be a picture, not a program. Media services should apply size and dimension limits, accept only needed raster formats, decode and re-encode accepted content, and store generated output outside executable locations.\n\nA production media pipeline also needs patched processing libraries and careful monitoring. In Arena, avatars are re-encoded as JPEG and are served only to the signed-in owner. The fictional media review case contains a prewritten inspection summary, never an executable upload.','assets/img/archive-media.webp','a futuristic digital photograph review station');

INSERT IGNORE INTO arena_products (slug,sku,name,category,description,image_path,image_alt,demo_price,stock_qty) VALUES
('raven-emblem','VSL-EMBLEM-01','Raven Emblem','Collectibles','A fictional enamel emblem celebrating the watchers of the nine realms. Display inventory only; this item is not for sale.','assets/img/product-emblem.webp','black and cyan Norse rune metal emblem',12.00,80),
('field-ledger','VSL-LEDGER-02','Field Ledger','Stationery','A fictional obsidian notebook for recording research observations and responsible reports. Display inventory only.','assets/img/product-ledger.webp','black field notebook with silver knotwork',24.00,42),
('forge-mug','VSL-MUG-03','Forge Mug','Collectibles','A fictional dark ceramic mug bearing the raven sigil. Display inventory only.','assets/img/product-mug.webp','matte black mug with a Norse raven symbol',18.00,64);
