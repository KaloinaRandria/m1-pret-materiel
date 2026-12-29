<?php
namespace App\Models;

use App\Core\Database;

class Pret {
    public static function deEquipement(int $equipement_id) : array|false {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $stmt->execute([$equipement_id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs) : array {
        $erreurs = [];
        if (empty($valeurs['emprunteur'])) {
            $erreurs [] = 'nom de l\'emprunteur est obligatoire';
        }
        if (empty($valeurs['email'])) {
            $erreurs[] = 'email est obligatoire';
        }
        if (!empty($valeurs['email']) && !filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "email n'est pas valide";
        }
        if (empty($valeurs['date_sortie'])) {
            $erreurs[] = 'date sortie est obligatoire';
        }
        if (empty($valeurs['date_retour_prevue'])) {
            $erreurs[] = 'date retour prevue est obligatoire';
        }
        if (!empty($valeurs['date_retour_prevue']) && $valeurs['date_sortie'] > $valeurs['date_retour_prevue']) {
            $erreurs[] = 'date sortie est plus grande que la date retour prevue';
        }
        if (!Equipement::estDisponible($valeurs['equipement_id'])) {
            $erreurs [] = 'equipement non disponible';
        }
        return $erreurs;
    }

    public static function enregistrer(array $valeurs) : void {
        $pdo = Database::connexion();
        try {
            $pdo->beginTransaction();
            $insert_prets = $pdo->prepare('INSERT INTO prets(equipement_id,
                   emprunteur,
                   email,
                   date_sortie,
                   date_retour_prevue,
                   remarques)
                   VALUES (?,?,?,?,?,?)');
            $insert_prets->execute([$valeurs['equipement_id'], $valeurs['emprunteur'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour_prevue'],
            $valeurs['remarques']
            ]);

            $maj_etat = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $maj_etat->execute([$valeurs['equipement_id']]);

            $pdo->commit();
        } catch (\Exception $e) {
            $pdo->rollback();
            throw $e;
        }
    }

    public static function rendre(int  $id) : int|false {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
        $stmt->execute([$id]);
        $pret = $stmt->fetch();

        if (empty($pret)) {
            return false;
        }

        $date_retour = date('Y-m-d');

        if (empty($pret['date_retour_effective'])) {
            try {
                $pdo->beginTransaction();
                $maj_pret = $pdo->prepare("UPDATE prets 
            SET date_retour_effective = ? 
            WHERE id = ?");
                $maj_pret->execute([$date_retour, $pret['id']]);

                $maj_etat_equipement = $pdo->prepare("UPDATE equipements
            SET etat = 'Disponible' 
            WHERE id = ?");
                $maj_etat_equipement->execute([$pret['equipement_id']]);

                $pdo->commit();
            } catch (\Exception $e) {
                $pdo->rollback();
                throw $e;
            }
        }
        return $pret['equipement_id'];
    }
}
