CREATE TABLE IF NOT EXISTS doctors (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(150)    NOT NULL,
    email        VARCHAR(150)        NULL,
    phone        VARCHAR(30)         NULL,
    specialization VARCHAR(150)      NULL,
    license_no   VARCHAR(100)        NULL,
    is_active    TINYINT(1)      NOT NULL DEFAULT 1,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS patients (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name   VARCHAR(100)    NOT NULL,
    last_name    VARCHAR(100)    NOT NULL,
    email        VARCHAR(150)        NULL,
    phone        VARCHAR(30)         NULL,
    date_of_birth DATE               NULL,
    gender       ENUM('male','female','other') NULL,
    blood_group  VARCHAR(10)         NULL,
    address      TEXT                NULL,
    emergency_contact VARCHAR(150)   NULL,
    emergency_phone   VARCHAR(30)    NULL,
    notes        TEXT                NULL,
    is_active    TINYINT(1)      NOT NULL DEFAULT 1,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS appointments (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id   INT UNSIGNED        NULL,
    doctor_id    INT UNSIGNED        NULL,
    title        VARCHAR(200)    NOT NULL,
    description  TEXT                NULL,
    status       ENUM('scheduled','confirmed','completed','cancelled','no_show')
                                 NOT NULL DEFAULT 'scheduled',
    priority     ENUM('low','normal','urgent','emergency')
                                 NOT NULL DEFAULT 'normal',
    appointment_date DATE            NULL,
    appointment_time TIME            NULL,
    duration_mins INT            NOT NULL DEFAULT 30,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL,
    FOREIGN KEY (doctor_id)  REFERENCES doctors(id)  ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id)    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS medical_records (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id   INT UNSIGNED        NULL,
    doctor_id    INT UNSIGNED        NULL,
    appointment_id INT UNSIGNED      NULL,
    record_type  ENUM('consultation','diagnosis','prescription',
                       'lab_result','surgery','vaccination','other')
                                 NOT NULL DEFAULT 'consultation',
    title        VARCHAR(200)    NOT NULL,
    description  TEXT                NULL,
    diagnosis    TEXT                NULL,
    prescription TEXT                NULL,
    notes        TEXT                NULL,
    record_date  DATE                NULL,
    created_by   INT UNSIGNED        NULL,
    created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id)     REFERENCES patients(id)     ON DELETE SET NULL,
    FOREIGN KEY (doctor_id)      REFERENCES doctors(id)      ON DELETE SET NULL,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by)     REFERENCES users(id)        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;