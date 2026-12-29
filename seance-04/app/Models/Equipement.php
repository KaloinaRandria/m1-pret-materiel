<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array|false {
        $sql = 'SELECT * FROM equipements';
        $designation = [];
        if ($recherche !== '') {
            $sql .= " WHERE designation LIKE ?";
            $designation[] = "%$recherche%";
        }
        $sql .= ' ORDER BY reference';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($designation);

        return $stmt->fetchAll();
    }

    public static function disponibles(): array|false {
        $etat = 'Disponible';
        $sql = 'SELECT * FROM equipements WHERE etat = ? ORDER BY reference';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute([$etat]);

        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool {
        $etat = 'Disponible';
        $sql = 'SELECT * FROM equipements WHERE id = ? AND etat = ?';
        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute([$id, $etat]);

        return $stmt->fetch() !== false;
    }

    public static function decompte(): array|false
    {
        $sql = 'SELECT etat, COUNT(*) FROM equipements GROUP BY etat';

        return Database::connexion()->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}