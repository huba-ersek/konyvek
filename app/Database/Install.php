<?php

namespace App\Database;

use App\Views\Display;
use Exception;

use PDO;
use PDOException;

class Install
{
    protected const DEFAULT_CONFIG = [
        'host' => 'localhost',
        'user' => 'root',
        'password' => null,
        'database' => 'hotel',
    ];

    private PDO $pdo;

    public function __construct(array $config = [])
    {
        $host = $config['host'] ?? self::DEFAULT_CONFIG['host'];
        $user = $config['user'] ?? self::DEFAULT_CONFIG['user'];
        $password = $config['password'] ?? self::DEFAULT_CONFIG['password'];

        try {
            $dsn = "mysql:host=$host;dbname=;charset=utf8mb4";
            $this->pdo = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Enable exception mode
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch as associative array
                PDO::ATTR_EMULATE_PREPARES => false,                  // Use real prepared statements
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw new \RuntimeException("Database connection error.");
        }
    }

    public function execSql(string $sql, array $params = []): bool|int|array
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            // Handle INSERT (return last insert ID)
            if (str_starts_with(strtoupper(trim($sql)), 'INSERT')) {
                return (int) $this->pdo->lastInsertId();
            }

            // Handle SELECT (return results)
            if (str_starts_with(strtoupper(trim($sql)), 'SELECT')) {
                return $stmt->fetchAll() ?: [];
            }

            // Handle UPDATE / DELETE
            return $stmt->rowCount() > 0;

        } catch (PDOException $e) {
            $_SESSION['error_message'] = $e->getMessage();
            error_log($e->getMessage());
            return false;
        }
    }

    public function dbExists(): bool
    {
        try {

            $query = sprintf("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '%s';", self::DEFAULT_CONFIG['database']);
            $result = $this->execSql($query);

            if ($result === false) {
                throw new Exception('Lekérdezési hiba: ' . $_SESSION['error_message']);
            }
            return count($result) > 0;
        }
        catch (Exception $e) {
            Display::message($e->getMessage(), 'error');
            error_log($e->getMessage());

            return false;
        }

    }

    public function install(string $dbName = self::DEFAULT_CONFIG['database']): bool
    {
        if ($this->dbExists()) {
            return true;
        }
        $result = $this->createDatabase($dbName);
        if (!$result) {
            return false;
        }
        $result = $this->createTableRooms($dbName) && $this->createTableGuests($dbName) && $this->createTableBookings($dbName);
        if (!$result) {
            return false;
        }
        return true;
    }

    function createDatabase(string $dbName = self::DEFAULT_CONFIG['database']): bool
    {
        try {
            $sql = "
                CREATE DATABASE IF NOT EXISTS $dbName
                CHARACTER SET = utf8
                COLLATE = utf8_hungarian_ci;";
            $this->execSql($sql);
            return true;
        } catch (Exception $e) {
            Display::message($e->getMessage(), 'error');
            error_log($e->getMessage());
            return false;
        }
    }

    public function createTable(string $tableName, string $tableBody, string $dbName): bool
    {
        try {
            $sql = "
                CREATE TABLE `$dbName`.`$tableName`
                ($tableBody)
                ENGINE = InnoDB
                DEFAULT CHARACTER SET = utf8
                COLLATE = utf8_hungarian_ci;
            ";
            $this->execSql($sql);
            return true;

        } catch (Exception $e) {
            Display::message($e->getMessage(), 'error');
            error_log($e->getMessage());
            return false;
        }
    }

    function createTableRooms($dbName = self::DEFAULT_CONFIG['database']): bool
    {
        $tableBody = "
    id INT AUTO_INCREMENT PRIMARY KEY,
    floor INT NOT NULL,
    room_number INT NOT NULL,
    capacity INT NOT NULL,
    price INT NOT NULL,
    note TEXT
        ";

        return $this->createTable('rooms', $tableBody, $dbName);
    }
    function createTableGuests($dbName = self::DEFAULT_CONFIG['database']): bool
    {
        $tableBody = "
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    age INT NOT NULL";
        return $this->createTable("guests", $tableBody, $dbName);
    }

    function createTableBookings($dbName = self::DEFAULT_CONFIG['database']): bool
    {
        $tableBody = "
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id INT NOT NULL,
    guest_id INT NOT NULL,
    days INT NOT NULL,
    date DATE NOT NULL,
    FOREIGN KEY (room_id) REFERENCES rooms(id),
    FOREIGN KEY (guest_id) REFERENCES guests(id)";

        return $this->createTable("bookings", $tableBody, $dbName);
    }
}
