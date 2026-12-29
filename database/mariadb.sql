-- ARENA public player portal. Import into a NEW, empty MariaDB database using phpMyAdmin.
-- This intentionally contains no vulnerable fixtures and no pre-created users or secrets.
-- Use UTC at the connection level. All tables use transactional InnoDB.
CREATE TABLE IF NOT EXISTS arena_users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    handle VARCHAR(24) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    password_hash VARCHAR(255) CHARACTER SET ascii NOT NULL,
    display_name VARCHAR(60) NOT NULL DEFAULT '',
    bio VARCHAR(400) NOT NULL DEFAULT '',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_arena_handle (handle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A solve is an immutable points award, not a client-controlled balance.
-- The composite primary key prevents duplicate credit even on concurrent requests.
CREATE TABLE IF NOT EXISTS arena_solves (
    user_id BIGINT UNSIGNED NOT NULL,
    challenge_id VARCHAR(48) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    awarded_points SMALLINT UNSIGNED NOT NULL,
    solved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, challenge_id),
    KEY ix_arena_solved_at (solved_at),
    CONSTRAINT fk_arena_solves_user FOREIGN KEY (user_id) REFERENCES arena_users(id) ON DELETE CASCADE,
    CONSTRAINT ck_arena_points CHECK (awarded_points > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Fixed-window rate limits for state-changing routes; bucket keys are HMACs, not raw IP addresses.
-- Periodically purge expired rows with an operator/maintenance account (see README).
CREATE TABLE IF NOT EXISTS arena_limits (
    bucket_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    expires_at DATETIME NOT NULL,
    PRIMARY KEY (bucket_key),
    KEY ix_arena_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
