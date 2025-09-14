<?php
// src/Database.php
// Singleton PDO para MariaDB

class Database
{
    /** @var \PDO */
    private static $pdo;

    public static function get(): \PDO
    {
        if (!self::$pdo) {
            $user = getenv('DB_USER');
            $pass = getenv('DB_PASS');
            $dsn  = "mysql:host=localhost;dbname=budget_app;charset=utf8mb4";
            self::$pdo = new \PDO($dsn, $user, $pass, [
                \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }
}
