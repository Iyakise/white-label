<?php

class InstallController extends Controller {

    public function index() {
        if (isInstalled()) redirect('dashboard');
        $this->view('setup/step1-database');
    }

    public function database() {
        if (isInstalled()) redirect('dashboard');
        verifyCsrf();

        $host    = $this->post('db_host', 'localhost');
        $user    = $this->post('db_user', 'root');
        $pass    = $_POST['db_pass'] ?? '';
        $name    = $this->post('db_name', 'nexora');
        $errors  = [];

        // Test connection
        try {
            $dsn = "mysql:host={$host};charset=utf8mb4";
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            // Try to create DB if not exists
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` 
                        CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `{$name}`");

            // write to database.php file
            self::writeDatabaseConfig($host, $user, $pass, $name);

    // Write the correct .htaccess based on server setup
        $htaccess = 'Options -Indexes
        RewriteEngine On

        RewriteCond %{REQUEST_FILENAME} !-f
        RewriteCond %{REQUEST_FILENAME} !-d
        RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
        ';
        file_put_contents(BASE_PATH . '/public/.htaccess', $htaccess);
            // write end


        } catch (PDOException $e) {
            $errors[] = 'Could not connect: ' . $e->getMessage();
        }

        if ($errors) {
            flash('error', implode('<br>', $errors));
            flash('old', json_encode(compact('host','user','name')));
            redirect('install');
            return;
        }

        // Save DB details to session for next steps
        $_SESSION['install'] = [
            'db_host' => $host,
            'db_user' => $user,
            'db_pass' => $pass,
            'db_name' => $name,
        ];

        redirect('install/step2');
    }

    public function step2() {
        if (isInstalled()) redirect('dashboard');
        if (empty($_SESSION['install'])) redirect('install');
        $this->view('setup/step2-industry');
    }

    public function industry() {
        if (isInstalled()) redirect('dashboard');
        verifyCsrf();

        $industry = $this->post('industry');
        $allowed  = ['construction', 'healthcare', 'realestate', 'legal'];

        if (!in_array($industry, $allowed)) {
            flash('error', 'Please select a valid industry.');
            redirect('install/step2');
            return;
        }

        $_SESSION['install']['industry'] = $industry;
        redirect('install/step3');
    }

    public function step3() {
        if (isInstalled()) redirect('dashboard');
        if (empty($_SESSION['install']['industry'])) redirect('install/step2');
        $this->view('setup/step3-admin');
    }

    public function admin() {
        if (isInstalled()) redirect('dashboard');
        verifyCsrf();

        $name     = $this->post('name');
        $email    = $this->post('email');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';
        $errors   = [];

        if (strlen($name) < 2)            $errors[] = 'Name must be at least 2 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
        if (strlen($password) < 8)        $errors[] = 'Password must be at least 8 characters.';
        if ($password !== $confirm)        $errors[] = 'Passwords do not match.';

        if ($errors) {
            flash('error', implode('<br>', $errors));
            flash('old', json_encode(compact('name', 'email')));
            redirect('install/step3');
            return;
        }

        $_SESSION['install']['admin'] = [
            'name'     => $name,
            'email'    => strtolower($email),
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        // Run the actual installation
        $this->runInstall();
        redirect('install/complete');
    }

    public function complete() {
        if (!isInstalled()) redirect('install');
        $this->view('setup/step4-complete');
    }

    /**
     * Re-enter live server database credentials without re-running the
     * whole install wizard. The Router sends admins here automatically
     * whenever installed.php exists but the DB it points at can't be
     * reached on this server (typically: the project folder was copied
     * to a new server without updating database.php).
     */
    public function reconnect() {
        if (!isInstalled()) redirect('install');
        if (canConnectToDatabase()) redirect('dashboard');
        $this->view('setup/step-reconnect');
    }

    public function reconnectSave() {
        if (!isInstalled()) redirect('install');
        verifyCsrf();

        $host = $this->post('db_host', 'localhost');
        $user = $this->post('db_user', 'root');
        $pass = $_POST['db_pass'] ?? '';
        $name = $this->post('db_name', 'nexora');

        try {
            $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
            new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 3,
            ]);
        } catch (PDOException $e) {
            flash('error', 'Could not connect with those details: ' . $e->getMessage());
            redirect('install/reconnect');
            return;
        }

        self::writeDatabaseConfig($host, $user, $pass, $name);
        flash('success', 'Database connection restored.');
        redirect('dashboard');
    }

    /**
     * Writes app/config/database.php with the given credentials. Shared by
     * the initial install wizard and the reconnect-recovery flow so both
     * paths produce an identical, correct config file.
     */
    private static function writeDatabaseConfig($host, $user, $pass, $name) {
        $dbConfig = "<?php

        define('DB_HOST',    '{$host}');
        define('DB_USER',    '{$user}');
        define('DB_PASS',    '{$pass}');
        define('DB_NAME',    '{$name}');
        define('DB_CHARSET', 'utf8mb4');

        function canConnectToDatabase() {
            try {
                \$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
                new PDO(\$dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 3,
                ]);
                return true;
            } catch (PDOException \$e) {
                return false;
            }
        }

        function getDB() {
            static \$pdo = null;
            if (\$pdo === null) {
                \$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
                \$options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                try {
                    \$pdo = new PDO(\$dsn, DB_USER, DB_PASS, \$options);
                } catch (PDOException \$e) {
                    if (defined('APP_DEBUG') && APP_DEBUG) {
                        die('Database connection failed: ' . \$e->getMessage());
                    } else {
                        die('Database connection failed. Please contact support.');
                    }
                }
            }
            return \$pdo;
        }
    ";
        file_put_contents(BASE_PATH . '/app/config/database.php', $dbConfig);
    }

    private function runInstall() {
        $data     = $_SESSION['install'];
        $industry = $data['industry'];
        $admin    = $data['admin'];

        $db = getDB();

        // ─── CORE TABLES ────────────────────────────────────────────
        $db->exec("CREATE TABLE IF NOT EXISTS users (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // reset password
        $db->exec("CREATE TABLE IF NOT EXISTS password_resets (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            email      VARCHAR(150)    NOT NULL,
            token      VARCHAR(100)    NOT NULL UNIQUE,
            expires_at DATETIME        NOT NULL,
            used       TINYINT(1)  NOT NULL DEFAULT 0,
            created_at DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_token (token),
            INDEX idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS settings (
            id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            key_name    VARCHAR(100)        NOT NULL UNIQUE,
            value       TEXT                    NULL,
            created_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS notifications (
            id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id     INT UNSIGNED        NOT NULL,
            title       VARCHAR(200)        NOT NULL,
            message     TEXT                NOT NULL,
            type        ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
            is_read     TINYINT(1)          NOT NULL DEFAULT 0,
            link        VARCHAR(255)            NULL,
            created_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS audit_logs (
            id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id     INT UNSIGNED            NULL,
            action      VARCHAR(100)        NOT NULL,
            description TEXT                    NULL,
            ip_address  VARCHAR(45)             NULL,
            created_at  DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS files (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // ─── CORE SEEDS ─────────────────────────────────────────────
        $settings = [
            'app_name'       => 'Nexora',
            'app_tagline'    => 'Your all-in-one business platform',
            'industry'       => $industry,
            'timezone'       => 'UTC',
            'date_format'    => 'M j, Y',
            'allow_register' => '0',
            'mail_from'      => '',
            'mail_name'      => 'Nexora',
            'setup_complete' => '1',
            
        ];
        $stmt = $db->prepare(
            "INSERT IGNORE INTO settings (key_name, value) VALUES (?, ?)"
        );

        $db->exec("INSERT IGNORE INTO settings (key_name, value) VALUES
            ('mail_enabled',    '0'),
            ('mail_driver',     'smtp'),
            ('mail_host',       'smtp.gmail.com'),
            ('mail_port',       '587'),
            ('mail_encryption', 'tls'),
            ('mail_username',   ''),
            ('mail_password',   ''),
            ('mail_from_name',  'Nexora'),
            ('mail_from_email', '')");
            
        foreach ($settings as $key => $val) {
            $stmt->execute([$key, $val]);
        }

        // ─── CONSTRUCTION MODULE TABLES ─────────────────────────────
        if ($industry === 'construction') {

            $db->exec("CREATE TABLE IF NOT EXISTS clients (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("CREATE TABLE IF NOT EXISTS sites (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("CREATE TABLE IF NOT EXISTS projects (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("CREATE TABLE IF NOT EXISTS tasks (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("CREATE TABLE IF NOT EXISTS project_members (
                id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                project_id   INT UNSIGNED    NOT NULL,
                user_id      INT UNSIGNED    NOT NULL,
                role         VARCHAR(80)     NOT NULL DEFAULT 'member',
                joined_at    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uq_proj_user (project_id, user_id),
                FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            // alter db table
            $db->exec("ALTER TABLE projects
                ADD COLUMN published    TINYINT(1)   NOT NULL DEFAULT 0 AFTER end_date,
                ADD COLUMN featured     TINYINT(1)   NOT NULL DEFAULT 0 AFTER published,
                ADD COLUMN images       TEXT             NULL AFTER featured,
                ADD COLUMN project_value DECIMAL(15,2)   NULL AFTER images;
            ");



        }

        if ($industry === 'healthcare') {

            $db->exec("CREATE TABLE IF NOT EXISTS doctors (
                id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name             VARCHAR(150)    NOT NULL,
                email            VARCHAR(150)        NULL,
                phone            VARCHAR(30)         NULL,
                specialization   VARCHAR(150)        NULL,
                license_no       VARCHAR(100)        NULL,
                is_active        TINYINT(1)      NOT NULL DEFAULT 1,
                created_by       INT UNSIGNED        NULL,
                created_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("CREATE TABLE IF NOT EXISTS patients (
                id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                first_name       VARCHAR(100)    NOT NULL,
                last_name        VARCHAR(100)    NOT NULL,
                email            VARCHAR(150)        NULL,
                phone            VARCHAR(30)         NULL,
                date_of_birth    DATE                NULL,
                gender           ENUM('male','female','other') NULL,
                blood_group      VARCHAR(10)         NULL,
                address          TEXT                NULL,
                emergency_contact VARCHAR(150)       NULL,
                emergency_phone  VARCHAR(30)         NULL,
                notes            TEXT                NULL,
                is_active        TINYINT(1)      NOT NULL DEFAULT 1,
                created_by       INT UNSIGNED        NULL,
                created_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("CREATE TABLE IF NOT EXISTS appointments (
                id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                patient_id       INT UNSIGNED        NULL,
                doctor_id        INT UNSIGNED        NULL,
                title            VARCHAR(200)    NOT NULL,
                description      TEXT                NULL,
                status           ENUM('scheduled','confirmed','completed','cancelled','no_show')
                                                NOT NULL DEFAULT 'scheduled',
                priority         ENUM('low','normal','urgent','emergency')
                                                NOT NULL DEFAULT 'normal',
                appointment_date DATE                NULL,
                appointment_time TIME                NULL,
                duration_mins    INT             NOT NULL DEFAULT 30,
                created_by       INT UNSIGNED        NULL,
                created_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL,
                FOREIGN KEY (doctor_id)  REFERENCES doctors(id)  ON DELETE SET NULL,
                FOREIGN KEY (created_by) REFERENCES users(id)    ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS medical_records (
            id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            patient_id       INT UNSIGNED        NULL,
            doctor_id        INT UNSIGNED        NULL,
            appointment_id   INT UNSIGNED        NULL,
            record_type      ENUM('consultation','diagnosis','prescription',
                                'lab_result','surgery','vaccination','other')
                                            NOT NULL DEFAULT 'consultation',
            title            VARCHAR(200)    NOT NULL,
            description      TEXT                NULL,
            diagnosis        TEXT                NULL,
            prescription     TEXT                NULL,
            notes            TEXT                NULL,
            record_date      DATE                NULL,
            created_by       INT UNSIGNED        NULL,
            created_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (patient_id)     REFERENCES patients(id)     ON DELETE SET NULL,
            FOREIGN KEY (doctor_id)      REFERENCES doctors(id)      ON DELETE SET NULL,
            FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
            FOREIGN KEY (created_by)     REFERENCES users(id)        ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");


        $db->exec("ALTER TABLE appointments
            ADD COLUMN booked_by_name  VARCHAR(150) NULL AFTER duration_mins,
            ADD COLUMN booked_by_email VARCHAR(150) NULL AFTER booked_by_name,
            ADD COLUMN booked_by_phone VARCHAR(30)  NULL AFTER booked_by_email,
            ADD COLUMN booking_source  ENUM('admin','public') NOT NULL DEFAULT 'admin' AFTER booked_by_phone,
            ADD COLUMN booking_message TEXT NULL AFTER booking_source;"
    );

    }

    if ($industry === 'realestate') {

        $db->exec("CREATE TABLE IF NOT EXISTS re_agents (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS re_properties (
            id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            title           VARCHAR(200)    NOT NULL,
            description     TEXT                NULL,
            type            ENUM('house','apartment','land','commercial','villa','other') NOT NULL DEFAULT 'house',
            status          ENUM('available','under_offer','sold','rented','off_market') NOT NULL DEFAULT 'available',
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
            FOREIGN KEY (agent_id)   REFERENCES re_agents(id) ON DELETE SET NULL,
            FOREIGN KEY (created_by) REFERENCES users(id)     ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS re_leads (
            id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name            VARCHAR(150)    NOT NULL,
            email           VARCHAR(150)        NULL,
            phone           VARCHAR(30)         NULL,
            interest        ENUM('buying','renting','selling','investing') NOT NULL DEFAULT 'buying',
            budget_min      DECIMAL(15,2)       NULL,
            budget_max      DECIMAL(15,2)       NULL,
            preferred_area  VARCHAR(200)        NULL,
            status          ENUM('new','contacted','qualified','negotiating','closed','lost') NOT NULL DEFAULT 'new',
            source          ENUM('website','referral','walk_in','social_media','advertisement','other') NOT NULL DEFAULT 'website',
            notes           TEXT                NULL,
            agent_id        INT UNSIGNED        NULL,
            created_by      INT UNSIGNED        NULL,
            created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (agent_id)   REFERENCES re_agents(id) ON DELETE SET NULL,
            FOREIGN KEY (created_by) REFERENCES users(id)     ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->exec("CREATE TABLE IF NOT EXISTS re_viewings (
            id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            property_id     INT UNSIGNED        NULL,
            lead_id         INT UNSIGNED        NULL,
            agent_id        INT UNSIGNED        NULL,
            viewing_date    DATE                NULL,
            viewing_time    TIME                NULL,
            status          ENUM('scheduled','completed','cancelled','no_show') NOT NULL DEFAULT 'scheduled',
            notes           TEXT                NULL,
            feedback        TEXT                NULL,
            created_by      INT UNSIGNED        NULL,
            created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (property_id) REFERENCES re_properties(id) ON DELETE SET NULL,
            FOREIGN KEY (lead_id)     REFERENCES re_leads(id)      ON DELETE SET NULL,
            FOREIGN KEY (agent_id)    REFERENCES re_agents(id)     ON DELETE SET NULL,
            FOREIGN KEY (created_by)  REFERENCES users(id)         ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");


        $db->exec("CREATE TABLE IF NOT EXISTS re_enquiries (
            id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            property_id  INT UNSIGNED        NULL,
            name         VARCHAR(150)    NOT NULL,
            email        VARCHAR(150)        NULL,
            phone        VARCHAR(30)         NULL,
            message      TEXT                NULL,
            is_read      TINYINT(1)      NOT NULL DEFAULT 0,
            created_at   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (property_id) REFERENCES re_properties(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
    

    //legal start worked on this legal module today 27/05/2026
        if ($industry === 'legal') {
            $db->exec("CREATE TABLE IF NOT EXISTS legal_clients (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(150) NOT NULL,
                email VARCHAR(150) NULL,
                phone VARCHAR(30) NULL,
                company VARCHAR(150) NULL,
                address TEXT NULL,
                id_number VARCHAR(100) NULL,
                client_type ENUM('individual','company') NOT NULL DEFAULT 'individual',
                notes TEXT NULL,
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_by INT UNSIGNED NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("CREATE TABLE IF NOT EXISTS legal_cases (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                case_number VARCHAR(100) NULL,
                title VARCHAR(200) NOT NULL,
                description TEXT NULL,
                client_id INT UNSIGNED NULL,
                assigned_to INT UNSIGNED NULL,
                case_type ENUM('civil','criminal','family','corporate','property','employment','immigration','other') NOT NULL DEFAULT 'civil',
                status ENUM('open','in_progress','pending','closed','won','lost','settled') NOT NULL DEFAULT 'open',
                priority ENUM('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
                court_name VARCHAR(200) NULL,
                court_date DATE NULL,
                opened_date DATE NULL,
                closed_date DATE NULL,
                notes TEXT NULL,
                created_by INT UNSIGNED NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (client_id) REFERENCES legal_clients(id) ON DELETE SET NULL,
                FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("CREATE TABLE IF NOT EXISTS legal_documents (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                case_id INT UNSIGNED NULL,
                client_id INT UNSIGNED NULL,
                title VARCHAR(200) NOT NULL,
                doc_type ENUM('contract','affidavit','court_filing','evidence','correspondence','invoice','receipt','other') NOT NULL DEFAULT 'other',
                description TEXT NULL,
                filename VARCHAR(255) NULL,
                original_name VARCHAR(255) NULL,
                file_size INT UNSIGNED NULL,
                doc_date DATE NULL,
                created_by INT UNSIGNED NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (case_id) REFERENCES legal_cases(id) ON DELETE SET NULL,
                FOREIGN KEY (client_id) REFERENCES legal_clients(id) ON DELETE SET NULL,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("CREATE TABLE IF NOT EXISTS legal_billing (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                invoice_number VARCHAR(100) NULL,
                case_id INT UNSIGNED NULL,
                client_id INT UNSIGNED NULL,
                title VARCHAR(200) NOT NULL,
                description TEXT NULL,
                amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                paid_amount DECIMAL(15,2) NOT NULL DEFAULT 0.00,
                status ENUM('draft','sent','paid','partial','overdue','cancelled') NOT NULL DEFAULT 'draft',
                billing_type ENUM('retainer','hourly','fixed','court_fee','other') NOT NULL DEFAULT 'fixed',
                hours_billed DECIMAL(8,2) NULL,
                hourly_rate DECIMAL(10,2) NULL,
                due_date DATE NULL,
                paid_date DATE NULL,
                created_by INT UNSIGNED NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (case_id) REFERENCES legal_cases(id) ON DELETE SET NULL,
                FOREIGN KEY (client_id) REFERENCES legal_clients(id) ON DELETE SET NULL,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");


            // legal lawyer table
            $db->exec("CREATE TABLE IF NOT EXISTS legal_lawyers (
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
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

            $db->exec("ALTER TABLE legal_cases
                ADD COLUMN lawyer_id INT UNSIGNED NULL AFTER assigned_to,
                ADD FOREIGN KEY (lawyer_id) REFERENCES legal_lawyers(id) ON DELETE SET NULL;
            ");


        }

        // ─── CREATE SUPERADMIN ──────────────────────────────────────
        $stmt = $db->prepare(
            "INSERT IGNORE INTO users (name, email, password, role, is_active, created_at, updated_at)
            VALUES (?, ?, ?, 'superadmin', 1, NOW(), NOW())"
        );
        $stmt->execute([
            $admin['name'],
            $admin['email'],
            $admin['password'],
        ]);

        // ─── WRITE installed.php ────────────────────────────────────
        $configContent = "<?php\nreturn " . var_export([
            'industry'     => $industry,
            'installed_at' => date('Y-m-d H:i:s'),
            'version'      => '1.0.0',
        ], true) . ";\n";

        file_put_contents(BASE_PATH . '/app/config/installed.php', $configContent);


        

        unset($_SESSION['install']);
        
    
    }


}