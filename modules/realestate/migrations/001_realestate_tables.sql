CREATE TABLE IF NOT EXISTS re_agents (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(150)    NOT NULL,
    email        VARCHAR(150)        NULL,
    phone        VARCHAR(30)         NULL,
    license_no   VARCHAR(100)        NULL,
    bio          TEXT                NULL,
    is_active    TINYINT(1)      NOT NULL DEFAULT 1,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS re_properties (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(200)    NOT NULL,
    description     TEXT                NULL,
    type            ENUM('house','apartment','land','commercial','villa','other')
                                    NOT NULL DEFAULT 'house',
    status          ENUM('available','under_offer','sold','rented','off_market')
                                    NOT NULL DEFAULT 'available',
    listing_type    ENUM('sale','rent','both') NOT NULL DEFAULT 'sale',
    price           DECIMAL(15,2)       NULL,
    bedrooms        INT                 NULL,
    bathrooms       INT                 NULL,
    area_sqm        DECIMAL(10,2)       NULL,
    address         TEXT                NULL,
    city            VARCHAR(100)        NULL,
    country         VARCHAR(100)        NULL,
    agent_id        INT UNSIGNED        NULL,
    features        TEXT                NULL,
    created_by      INT UNSIGNED        NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (agent_id)    REFERENCES re_agents(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by)  REFERENCES users(id)     ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS re_leads (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(150)    NOT NULL,
    email           VARCHAR(150)        NULL,
    phone           VARCHAR(30)         NULL,
    interest        ENUM('buying','renting','selling','investing')
                                    NOT NULL DEFAULT 'buying',
    budget_min      DECIMAL(15,2)       NULL,
    budget_max      DECIMAL(15,2)       NULL,
    preferred_area  VARCHAR(200)        NULL,
    status          ENUM('new','contacted','qualified','negotiating','closed','lost')
                                    NOT NULL DEFAULT 'new',
    source          ENUM('website','referral','walk_in','social_media','advertisement','other')
                                    NOT NULL DEFAULT 'website',
    notes           TEXT                NULL,
    agent_id        INT UNSIGNED        NULL,
    created_by      INT UNSIGNED        NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (agent_id)   REFERENCES re_agents(id)      ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id)          ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS re_viewings (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id     INT UNSIGNED        NULL,
    lead_id         INT UNSIGNED        NULL,
    agent_id        INT UNSIGNED        NULL,
    viewing_date    DATE                NULL,
    viewing_time    TIME                NULL,
    status          ENUM('scheduled','completed','cancelled','no_show')
                                    NOT NULL DEFAULT 'scheduled',
    notes           TEXT                NULL,
    feedback        TEXT                NULL,
    created_by      INT UNSIGNED        NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES re_properties(id) ON DELETE SET NULL,
    FOREIGN KEY (lead_id)     REFERENCES re_leads(id)      ON DELETE SET NULL,
    FOREIGN KEY (agent_id)    REFERENCES re_agents(id)     ON DELETE SET NULL,
    FOREIGN KEY (created_by)  REFERENCES users(id)         ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;