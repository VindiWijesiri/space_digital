<?php
/**
 * Database Configuration & PDO Connection
 * Space Digital - Social Media Marketing Agency
 */

declare(strict_types=1);

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'space_digital');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Returns a singleton PDO connection or null if MySQL is offline.
 * Automatically creates the `space_digital` database and `inquiries` table
 * when MySQL is reachable so phpMyAdmin works out of the box.
 */
function getDbConnection(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_TIMEOUT            => 3,
    ];

    try {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        ensureCoreTables($pdo);
        return $pdo;
    } catch (PDOException $e) {
        // Attempt to create the database if it does not exist yet (Unknown database 1049)
        if ((int) $e->getCode() === 1049 || str_contains($e->getMessage(), 'Unknown database')) {
            try {
                $rootDsn = sprintf('mysql:host=%s;port=%s;charset=%s', DB_HOST, DB_PORT, DB_CHARSET);
                $rootPdo = new PDO($rootDsn, DB_USER, DB_PASS, $options);
                $rootPdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $rootPdo->exec("USE `" . DB_NAME . "`");
                $pdo = $rootPdo;
                ensureCoreTables($pdo);
                return $pdo;
            } catch (PDOException $inner) {
                error_log('Space Digital DB init error: ' . $inner->getMessage());
                return null;
            }
        }
        error_log('Space Digital DB connection error: ' . $e->getMessage());
        return null;
    }
}

/**
 * Ensures core tables exist when connected to MySQL.
 */
function ensureCoreTables(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `inquiries` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(120) NOT NULL,
            `business_name` VARCHAR(150) DEFAULT NULL,
            `phone` VARCHAR(30) NOT NULL,
            `email` VARCHAR(160) NOT NULL,
            `social_link` VARCHAR(255) DEFAULT NULL,
            `service_interest` VARCHAR(150) NOT NULL,
            `platforms` VARCHAR(255) DEFAULT NULL,
            `plan_type` VARCHAR(80) DEFAULT 'Custom Inquiry',
            `message` TEXT NOT NULL,
            `whatsapp_url` TEXT DEFAULT NULL,
            `status` ENUM('new', 'contacted', 'in_progress', 'completed', 'archived') NOT NULL DEFAULT 'new',
            `ip_address` VARCHAR(45) DEFAULT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            INDEX `idx_status` (`status`),
            INDEX `idx_created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
}
