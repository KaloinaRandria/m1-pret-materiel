<?php
function action_accueil(): void {
    vue('accueil', [], 'Accueil');
}

function action_liste(): void {
    $pdo = connecter();
    $q = $_GET['q'] ?? '';
    $q = is_string($q) ? trim($q) : '';

    $sql = "SELECT * 
FROM equipements";
    $parametres = [];
    if ($q !== '') {
        $sql .= " WHERE designation LIKE ?";
        $parametres[] = "%$q%";
    }
    $sql .= " ORDER BY reference";

    $query = $pdo->prepare($sql);
    $query->execute($parametres);
    $equipements = $query->fetchAll();

    vue('liste', ['q'=>$q , 'equipements'=>$equipements], 'Équipements');
}

function action_detail(int $id): void {
    $pdo = connecter();
    $requete = $pdo->prepare("SELECT * 
                                FROM equipements 
                                WHERE id = ?");
    $requete->execute([$id]);
    $equipement = $requete->fetch();

    if ($equipement === false) {
        erreur(404,'Équipement introuvable');
    }

    $requete_historique = $pdo->prepare("SELECT * 
                                            FROM prets 
                                            WHERE equipement_id = ? 
                                            ORDER BY date_sortie DESC ");
    $requete_historique->execute([$id]);
    $prets = $requete_historique->fetchAll();

    $classe = classe_etat($equipement['etat']);

    vue('detail', ['equipement'=>$equipement,'prets'=>$prets, 'classe'=>$classe], 'Détail');
}

function action_formulaire(): void {
    $pdo = connecter();
    $erreurs = [];
    $equipement_id = (int) ($_GET['equipement'] ?? 0);
    $emprunteur = '';
    $email = '';
    $date_sortie = '';
    $retour_prevu = '';
    $remarque = '';
    $equipements = $pdo->query("SELECT * 
                                    FROM equipements 
                                    WHERE etat = 'Disponible' 
                                    ORDER BY reference")->fetchAll();

    vue('formulaire', ['equipements'=>$equipements,
        'equipement_id'=>$equipement_id,
        'emprunteur'=>$emprunteur,
        'email'=>$email,
        'date_sortie'=>$date_sortie,
        'retour_prevu'=>$retour_prevu,
        'remarque'=>$remarque,'erreurs'=>$erreurs], 'Nouveau prêt');
}

function action_enregistrer(): void {
    $pdo = connecter();
    $erreurs = [];

        $emprunteur = trim($_POST['emprunteur'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $equipement_id = (int) ($_POST['equipement'] ?? 0);
        $date_sortie = trim($_POST['date_sortie'] ?? '');
        $retour_prevu = trim($_POST['date_retour'] ?? '');
        $remarque = trim($_POST['remarques'] ?? '');
        if (empty($emprunteur)) {
            $erreurs[] = "nom de l'emprunteur est obligatoire";
        }
        if (empty($email)) {
            $erreurs[] = "email est obligatoire";
        }
        if (empty($date_sortie)) {
            $erreurs[] = "date de sortie est obligatoire";
        }
        if (empty($retour_prevu)) {
            $erreurs[] = "retour prevu est obligatoire";
        }
        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "email n'est pas valide";
        }
        if (!empty($retour_prevu) && $date_sortie > $retour_prevu) {
            $erreurs[] = "date de sortie plus grand que retour prevu";
        }


        $requete = $pdo->prepare("SELECT * FROM equipements WHERE id = ? AND etat = 'Disponible'");
        $requete->execute([$equipement_id]);

        $equipement = $requete->fetch();
        if ($equipement === false) {
            $erreurs[] = "équipement non disponible";
        }

        if (empty($erreurs)) {
            try {
                $pdo->beginTransaction();
                $insert_prets = $pdo->prepare("INSERT INTO prets (
                   equipement_id,
                   emprunteur,
                   email,
                   date_sortie,
                   date_retour_prevue,
                   remarques)
            VALUES(?,?,?,?,?,?)");
                $insert_prets->execute([$equipement_id,
                    $emprunteur,
                    $email,
                    $date_sortie,
                    $retour_prevu,
                    $remarque]);

                $maj_etat = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
                $maj_etat->execute([$equipement_id]);

                $pdo->commit();

                rediriger('/equipements/' . $equipement_id);
            } catch (Exception $e) {
                $pdo->rollback();
                throw $e;
            }
        }
    $equipements = $pdo->query("SELECT * 
                                FROM equipements 
                                WHERE etat = 'Disponible' 
                                ORDER BY reference")->fetchAll();
    vue('formulaire',
        ['equipements'=>$equipements, 'equipement_id'=>$equipement_id,
        'emprunteur'=>$emprunteur,
        'email'=>$email,
        'date_sortie'=>$date_sortie,
        'retour_prevu'=>$retour_prevu,
        'remarque'=>$remarque,
        'erreurs'=>$erreurs],
        'Nouveau prêt');
}

function action_retour(int $id): void {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
       erreur(405,'Méthode non autorisée');
    }

    $pdo = connecter();
    $requete = $pdo->prepare("SELECT * FROM prets WHERE id = ?");
    $requete->execute([$id]);
    $pret = $requete->fetch();

    if ($pret === false) {
        erreur(404,'Prêt introuvable');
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
        } catch (Exception $e) {
            $pdo->rollback();
            throw $e;
        }
    }
    rediriger('/equipements/' . $pret['equipement_id']);
}