-- Clients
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

-- Sites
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

-- Projects
CREATE TABLE IF NOT EXISTS projects (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(200)    NOT NULL,
    description  TEXT                NULL,
    client_id    INT UNSIGNED        NULL,
    site_id      INT UNSIGNED        NULL,
    status       ENUM('planning','active','on_hold','completed','cancelled')
                                 NOT NULL DEFAULT 'planning',
    priority     ENUM('low','medium','high','critical')
                                 NOT NULL DEFAULT 'medium',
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

-- Tasks
CREATE TABLE IF NOT EXISTS tasks (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id   INT UNSIGNED        NULL,
    title        VARCHAR(250)    NOT NULL,
    description  TEXT                NULL,
    assigned_to  INT UNSIGNED        NULL,
    status       ENUM('todo','in_progress','review','done','blocked')
                                 NOT NULL DEFAULT 'todo',
    priority     ENUM('low','medium','high','critical')
                                 NOT NULL DEFAULT 'medium',
    due_date     DATE                NULL,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id)  REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id)    ON DELETE SET NULL,
    FOREIGN KEY (created_by)  REFERENCES users(id)    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Project members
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