CREATE TABLE IF NOT EXISTS legal_clients (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(150)    NOT NULL,
    email           VARCHAR(150)        NULL,
    phone           VARCHAR(30)         NULL,
    company         VARCHAR(150)        NULL,
    address         TEXT                NULL,
    id_number       VARCHAR(100)        NULL,
    client_type     ENUM('individual','company') NOT NULL DEFAULT 'individual',
    notes           TEXT                NULL,
    is_active       TINYINT(1)      NOT NULL DEFAULT 1,
    created_by      INT UNSIGNED        NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS legal_cases (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    case_number     VARCHAR(100)        NULL,
    title           VARCHAR(200)    NOT NULL,
    description     TEXT                NULL,
    client_id       INT UNSIGNED        NULL,
    assigned_to     INT UNSIGNED        NULL,
    case_type       ENUM('civil','criminal','family','corporate','property',
                         'employment','immigration','other')
                                    NOT NULL DEFAULT 'civil',
    status          ENUM('open','in_progress','pending','closed','won','lost','settled')
                                    NOT NULL DEFAULT 'open',
    priority        ENUM('low','medium','high','urgent')
                                    NOT NULL DEFAULT 'medium',
    court_name      VARCHAR(200)        NULL,
    court_date      DATE                NULL,
    opened_date     DATE                NULL,
    closed_date     DATE                NULL,
    notes           TEXT                NULL,
    created_by      INT UNSIGNED        NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id)   REFERENCES legal_clients(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES users(id)         ON DELETE SET NULL,
    FOREIGN KEY (created_by)  REFERENCES users(id)         ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS legal_documents (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    case_id         INT UNSIGNED        NULL,
    client_id       INT UNSIGNED        NULL,
    title           VARCHAR(200)    NOT NULL,
    doc_type        ENUM('contract','affidavit','court_filing','evidence',
                         'correspondence','invoice','receipt','other')
                                    NOT NULL DEFAULT 'other',
    description     TEXT                NULL,
    filename        VARCHAR(255)        NULL,
    original_name   VARCHAR(255)        NULL,
    file_size       INT UNSIGNED        NULL,
    doc_date        DATE                NULL,
    created_by      INT UNSIGNED        NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (case_id)    REFERENCES legal_cases(id)   ON DELETE SET NULL,
    FOREIGN KEY (client_id)  REFERENCES legal_clients(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id)         ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS legal_billing (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_number  VARCHAR(100)        NULL,
    case_id         INT UNSIGNED        NULL,
    client_id       INT UNSIGNED        NULL,
    title           VARCHAR(200)    NOT NULL,
    description     TEXT                NULL,
    amount          DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
    paid_amount     DECIMAL(15,2)   NOT NULL DEFAULT 0.00,
    status          ENUM('draft','sent','paid','partial','overdue','cancelled')
                                    NOT NULL DEFAULT 'draft',
    billing_type    ENUM('retainer','hourly','fixed','court_fee','other')
                                    NOT NULL DEFAULT 'fixed',
    hours_billed    DECIMAL(8,2)        NULL,
    hourly_rate     DECIMAL(10,2)       NULL,
    due_date        DATE                NULL,
    paid_date       DATE                NULL,
    created_by      INT UNSIGNED        NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (case_id)    REFERENCES legal_cases(id)   ON DELETE SET NULL,
    FOREIGN KEY (client_id)  REFERENCES legal_clients(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id)         ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS legal_lawyers (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name             VARCHAR(150)    NOT NULL,
    email            VARCHAR(150)        NULL,
    phone            VARCHAR(30)         NULL,
    specialization   VARCHAR(200)        NULL,
    bar_number       VARCHAR(100)        NULL,
    call_to_bar_date DATE                NULL,
    is_active        TINYINT(1)      NOT NULL DEFAULT 1,
    bio              TEXT                NULL,
    created_by       INT UNSIGNED        NULL,
    created_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;