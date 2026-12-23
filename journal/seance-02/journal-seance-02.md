# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU002571|
| **Nom et prénom** | RANDRIAMBOLOLONA Kaloina|
| **Date** | 22/12/2026|
| **Durée réelle** | |
| **Dépôt public** | https://github.com/KaloinaRandria/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | Extension : page detail.html|
| **Système et version de PHP** | macOS , PHP 8.6.1|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 11h10| 1 | Completer le schema.sql et inc/db.php . Completer init.php puis lancer la commande `php init.php`| Completion de db.php | Documentation officielle de php SQLite https://www.php.net/manual/fr/ref.pdo-sqlite.connection.php https://www.php.net/manual/fr/pdo.exec.php|
| 15h09| 2 | Dynamisation de la page liste.php : tableau des equipements, badge dynamique pour les etats en utilisant la fonction `match()` de php| dynamisation de la `class` de badge de etat|Documentation officielle de php https://www.php.net/manual/fr/control-structures.match.php |
| 21hł4| 3 | Utilisation de GET et POST dans le formulaire.php.Validation cote serveur et affichage des erreurs. Transaction : INSERT/UPDATE , redirection vers liste.php si enregistrement reussi| | https://www.php.net/manual/fr/reserved.variables.server.php|
| 22h54| 4 | Dynamisation de detail.php : ref , designation ,etat . Affichage de l'historique de pret par la date la plus recente. | | |
| 23h19| 5 | Refactorisation : header/footer| la navigation variable| Ajout de la variable `$page` et `$titre` pour chaque page.|
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Au premier lancement de `php.init`, les tables n'existent pas encore, au deuxieme lancement , le script efface les tables qui existent puis les recreent avec la commande `DROP TABLE IF EXISTS`. `PDO::ERRMODE_EXCEPTION` leve une exception quand la table appelee n'existe pas. le fichier `.sqlite` n'est pas versionne car elle est cree a partir de `php.init` qui appelle `schema.sql`

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :`<?= ... ?>` est juste la raccourci de `<?php echo ... ?>`. `(int)` devant `$eq['id']` est une precaution au cas ou la valeur n'est pas un entier.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Sans redirection , l'actualisation permet de re transmettre le formulaire au serveur pour une deuxieme insertion.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 34 lignes identique avant la factorisation. Les deux inserent db.php , si le fichier est introuvable , include affiche un `warning` tandis que require un `fatat error`. Php ne retourne pas d'erreur meme si la variable appeler est introuvable , header.php ne trouvait pas `$titre` et `$page` , d'ou les commentaire `@var` au debut.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : 
```php
$pdo = connecter();
$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM equipements";
if ($q !== '') {
    $sql .= " WHERE designation = '" . $q . "'";
}

$sql .= " ORDER BY reference";
$equipements = $pdo->query($sql)->fetchAll();
```
  - **Recherche normale** (valeur saisie et résultat) : 
    - valeur saisie : Caméra , resultat : une seule ligne apparait
  - **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : 
    - SELECT * FROM equipements WHERE designation = '' OR '1'='1' ORDER BY reference
    - Affiche tous les lignes d'equipement 
    - l'apostrophe se ferme , la suite est lue comme `OR '1'='1'`.
- **Correction appliquée** (copiez la ligne de code) :
```php
$pdo = connecter();
$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM equipements";
$parametres = [];
if ($q !== '') {
    $sql .= " WHERE designation LIKE ?";
    $parametres[] = "%$q%";
}
$sql .= " ORDER BY reference";

$query = $pdo->prepare($sql);
$query->execute($parametres);
$equipements = $query->fetchAll();
```
- **Résultat après correction** : 
  - `' OR '1'='1` retourne 0 ligne

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
 ```php
 <?= $pret['emprunteur'] ?> (<?= e($pret['email']) ?>)
 ```
- **Valeur enregistrée** : 
  - emprunteur : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : 
  - les equipements contenant l'historique de l'emprunteur `<script>alert('XSS')</script>` ne s'affichent plus 
- **Explication** : 
  - sans e() , le navigateur execute le nom de l'emprunteur comme du code.
- **Correction appliquée et résultat** :
  - Correction appliquee :
 ```php
  <?= e($pret['emprunteur']) ?> (<?= e($pret['email']) ?>)
``` 
  - Resultat : 
    - L'alerte ne s'affiche plus , le nom apparait.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 5 min, les variables $titre et $page sont introuvable dans header.php
- **Prompt envoyé** : titre et page ne sont pas trouver dans header.php , explique moi pourquoi
- **Réponse retenue** (résumé) : l'avertissement venait de l'editeur mais le code etait correct , l'IA proposait des commentaires @var
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A : retour de pret
- **Démarche suivie** : 
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
