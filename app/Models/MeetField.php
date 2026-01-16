<?php
namespace App\Models;

use App\Database\Database;

class MeetField
{
    /**
     * Teste la connexion à la base de données
     */
    public static function testConnection(): bool
    {
        try {
            $pdo = Database::getInstance();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Récupère tous les éléments d'une table
     */
    public static function findAll(string $table): array
    {
        return Database::fetchAll("SELECT * FROM {$table}");
    }

    /**
     * Trouve un élément par son ID
     */
    public static function findById(string $table, int $id): ?array
    {
        return Database::fetchOne("SELECT * FROM {$table} WHERE id = ?", [$id]);
    }
}
