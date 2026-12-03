-- Users table
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)        NOT NULL,
    email       VARCHAR(150)        NOT NULL UNIQUE,
    password    VARCHAR(255)        NOT NULL,
    role        ENUM('superadmin','admin','user') NOT NULL DEFAULT 'user',
    avatar      VARCHAR(255)            NULL,
    is_active   TINYINT(1)          NOT NULL DEFAULT 1,
    last_login  DATETIME                NULL,
    created_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Settings table
CREATE TABLE IF NOT EXISTS settings (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    key_name    VARCHAR(100)        NOT NULL UNIQUE,
    value       TEXT                    NULL,
    created_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Notifications table
CREATE TABLE IF NOT EXISTS notifications (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED        NOT NULL,
    title       VARCHAR(200)        NOT NULL,
    message     TEXT                NOT NULL,
    type        ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
    is_read     TINYINT(1)          NOT NULL DEFAULT 0,
    link        VARCHAR(255)            NULL,
    created_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Audit logs table
CREATE TABLE IF NOT EXISTS audit_logs (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED            NULL,
    action      VARCHAR(100)        NOT NULL,
    description TEXT                    NULL,
    ip_address  VARCHAR(45)             NULL,
    created_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Files table
CREATE TABLE IF NOT EXISTS files (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED        NOT NULL,
    module      VARCHAR(50)             NULL,
    ref_id      INT UNSIGNED            NULL,
    filename    VARCHAR(255)        NOT NULL,
    original    VARCHAR(255)        NOT NULL,
    mimetype    VARCHAR(100)        NOT NULL,
    size        INT UNSIGNED        NOT NULL DEFAULT 0,
    created_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Construction tables
CREATE TABLE IF NOT EXISTS clients (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(150)    NOT NULL,
    email        VARCHAR(150)        NULL,
    phone        VARCHAR(30)         NULL,
    company      VARCHAR(150)        NULL,
    address      TEXT                NULL,
    notes        TEXT                NULL,
    is_active    TINYINT(1)      NOT NULL DEFAULT 1,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sites (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(150)    NOT NULL,
    address      TEXT                NULL,
    city         VARCHAR(100)        NULL,
    country      VARCHAR(100)        NULL,
    notes        TEXT                NULL,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS projects (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(200)    NOT NULL,
    description  TEXT                NULL,
    client_id    INT UNSIGNED        NULL,
    site_id      INT UNSIGNED        NULL,
    status       ENUM('planning','active','on_hold','completed','cancelled') NOT NULL DEFAULT 'planning',
    priority     ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium',
    budget       DECIMAL(15,2)       NULL,
    spent        DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
    start_date   DATE                NULL,
    end_date     DATE                NULL,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id)  REFERENCES clients(id) ON DELETE SET NULL,
    FOREIGN KEY (site_id)    REFERENCES sites(id)   ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id)   ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tasks (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id   INT UNSIGNED        NULL,
    title        VARCHAR(250)    NOT NULL,
    description  TEXT                NULL,
    assigned_to  INT UNSIGNED        NULL,
    status       ENUM('todo','in_progress','review','done','blocked') NOT NULL DEFAULT 'todo',
    priority     ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium',
    due_date     DATE                NULL,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id)  REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id)    ON DELETE SET NULL,
    FOREIGN KEY (created_by)  REFERENCES users(id)    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS project_members (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id   INT UNSIGNED    NOT NULL,
    user_id      INT UNSIGNED    NOT NULL,
    role         VARCHAR(80)     NOT NULL DEFAULT 'member',
    joined_at    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_proj_user (project_id, user_id),
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default settings
INSERT IGNORE INTO settings (key_name, value) VALUES
('app_name',        'Nexora'),
('app_tagline',     'Your all-in-one business platform'),
('industry',        'construction'),
('timezone',        'UTC'),
('date_format',     'M j, Y'),
('allow_register',  '0'),
('mail_from',       ''),
('mail_name',       'Nexora'),
('setup_complete',  '1');

-- Superadmin user
INSERT IGNORE INTO users (name, email, password, role, is_active, created_at, updated_at)
VALUES (
    'Super Admin',
    'admin@nexora.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uXutHQtia',
    'superadmin',
    1,
    NOW(),
    NOW()
);