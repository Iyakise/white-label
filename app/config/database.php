<?php

        define('DB_HOST',    'localhost');
        define('DB_USER',    'root');
        define('DB_PASS',    '');
        define('DB_NAME',    'nexora');
        define('DB_CHARSET', 'utf8mb4');

        function canConnectToDatabase() {
            try {
                $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
                new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 3,
                ]);
                return true;
            } catch (PDOException $e) {
                return false;
            }
        }

        function getDB() {
            static $pdo = null;
            if ($pdo === null) {
                $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                try {
                    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                } catch (PDOException $e) {
                    if (defined('APP_DEBUG') && APP_DEBUG) {
                        die('Database connection failed: ' . $e->getMessage());
                    } else {
                        die('Database connection failed. Please contact support.');
                    }
                }
            }
            return $pdo;
        }
    