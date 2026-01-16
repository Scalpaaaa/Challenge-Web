<?php
namespace App\Database;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;
    private static array $config = [];

    /**
     * Initialise la configuration de la base de données
     */
    public static function init(): void
    {
        self::$config = require __DIR__ . '/../../config/database.php';
    }

    /**
     * Obtient une instance unique de la connexion PDO (Singleton)
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            if (empty(self::$config)) {
                self::init();
            }
            self::connect();
        }
        return self::$instance;
    }

    /**
     * Établit la connexion à la base de données PostgreSQL
     */
    private static function connect(): void
    {
        try {
            $port = self::$config['port'] ?? '5432';
            $dsn = sprintf(
                "pgsql:host=%s;port=%s;dbname=%s",
                self::$config['host'],
                $port,
                self::$config['dbname']
            );

            self::$instance = new PDO(
                $dsn,
                self::$config['username'],
                self::$config['password'],
                self::$config['options']
            );
        } catch (PDOException $e) {
            throw new \Exception("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    /**
     * Exécute une requête SQL et retourne le résultat
     */
    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Exécute une requête et retourne tous les résultats
     */
    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    /**
     * Exécute une requête et retourne un seul résultat
     */
    public static function fetchOne(string $sql, array $params = []): ?array
    {
        $result = self::query($sql, $params)->fetch();
        return $result ?: null;
    }

    /**
     * Exécute une requête INSERT/UPDATE/DELETE et retourne le nombre de lignes affectées
     */
    public static function execute(string $sql, array $params = []): int
    {
        return self::query($sql, $params)->rowCount();
    }

    /**
     * Retourne le dernier ID inséré
     */
    public static function lastInsertId(): string
    {
        return self::getInstance()->lastInsertId();
    }

    /**
     * Démarre une transaction
     */
    public static function beginTransaction(): bool
    {
        return self::getInstance()->beginTransaction();
    }

    /**
     * Valide une transaction
     */
    public static function commit(): bool
    {
        return self::getInstance()->commit();
    }

    /**
     * Annule une transaction
     */
    public static function rollback(): bool
    {
        return self::getInstance()->rollBack();
    }
}
