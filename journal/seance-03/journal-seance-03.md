# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** |  ETU002571|
| **Nom et prénom** |  RANDRIAMBOLOLONA Kaloina|
| **Date** |  23/12/2026|
| **Durée réelle** | |
| **Dépôt public** |  https://github.com/KaloinaRandria/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** |  macOS , PHP 8.6.1|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20h16| 1 | creation de index.php dans le dossier `/public`. Creation de helpers.php avec la fonction `chemin_courant()` pour enleve la `/` a la fin d'un chemin puis tester si la route est trouvee ou pas en utilisant cette fonction  | Le test pour voir la difference avec ou sans la fonction chemin_courant| Dans index.php : ``` require __DIR__ . '/../src/helpers.php'; echo 'chemin_courant : ' . chemin_courant() . "\n"; echo 'Route liste    : ' . (preg_match('#^/equipements$#', chemin_courant()) ? 'trouvée' : 'introuvable') . "\n";```|
| 21h29| 2 | Constantes `RACINE`, `DB_FILE` et `NOM_APPLICATION` dans config.php. Une seule connexion a la base dans db.php avec `static $pdo`. Deplacement de la fonction `e()` dans helpers.php | | |
| 23h18| 2 | Table des routes dans routes.php, fonction `repartir()` dans router.php avec les erreurs 404 et 405, actions provisoires qui affichent leur nom pour tester les routes | | |
| 26/12 13h17| 3 | Fonctions `vue()`, `rediriger()`, `url()` et `classe_etat()` dans helpers.php. Test de `vue()` avec la page d'accueil. Deplacement de style.css dans `public/css` | | |
| 26/12 17h18| 3 | Page d'accueil complete avec le gabarit commun layout.php (menu et pied de page) | | |
| 26/12 18h30| 3 | Migration de la liste, du detail et du formulaire : le SQL passe dans actions.php, les gabarits ne gardent que l'affichage | `action_enregistrer` ne fonctionne pas encore | Corrige le 28/12 (ligne suivante) |
| 28/12 12h01| 3 | `action_enregistrer` fonctionne | Variables manquantes dans la vue formulaire et `$` oublie devant `equipement_id` | Envoyer toutes les variables a la vue (`equipements`, `erreurs`, valeurs saisies) et utiliser `rediriger()` apres l'enregistrement |
| 28/12 15h44| 3 | Migration de retour.php dans `action_retour`, suppression de `inc/header.php`, `inc/footer.php` et retour.php | | |
| 28/12 15h58| 3 | Les erreurs s'affichent avec le gabarit erreur.php au lieu de `echo` | | |
| 28/12 21h19| 4 | Tests du routeur : resultats notes dans la section 3 | | |
| 28/12 21h19| 5 | Reponse a la question sur l'exposition de `pret.sqlite` dans `public/` | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Sans rtrim, la route /equipements est trouvée, mais /equipements/ est introuvable, car le motif #^/equipements$# exige que le chemin se termine juste après equipements : la barre finale empêche la correspondance. Avec rtrim, la barre finale est retirée.


**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` signifie que les valeurs du tableau envoyer par array_map devient les arguments de la fonction dont le nom est dans $action. On evoque 404 si la page est introuvable , Mais 405 quand la methode (GET ou POST) est incorrecte. 

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : 1 seul fichiers accessible depuis le navigateur (index.php). Avant, on ecrit require a chaque page , maintenant , on le fait qu'une seule fois dans index.php

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Quand les fichiers etaient public , le navigateur peux telecharger les fichiers on ecrivant juste le lien http://localhost:8000/pret.sqlite. Maintenant il redirige vers la page d'erreur 404 page introuvable.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | page d'accueil| |
| `GET /equipements/` | Liste equipement| |
| `GET /equipements/3?q=x` | detail equipement avec id=3| |
| `GET /equipements/999` | 404 equipement introuvable| |
| `GET /equipements/abc` | 404 Page introuvable| |
| `POST /equipements` | 405 methode non autorise| |
| `GET /prets/3/retour` | 405 methode non autorise| |
| `POST /prets/3/retour` (prêt déjà rendu) | 302 found| |
| `GET /index.php` | 404 page introuvable| |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
