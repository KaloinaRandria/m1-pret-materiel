# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU002571 |
| **Nom et prénom** | RANDRIAMBOLOLONA Kaloina |
| **Date** | 29/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/KaloinaRandria/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de Composer et PHP** | macOS , Composer 2.11.4 , PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | Section `autoload` ajoutée dans `composer.json` (`App\` vers `app/`), puis `composer dump-autoload`. `app/autoload.php` supprimé et remplacé par `vendor/autoload.php` dans `public/index.php`, `init.php` et `tests/modeles.php`. `vendor/` ajouté au `.gitignore` | Clé `PSR-4` refusée par Composer, puis constante `RACINE` utilisée avant sa définition dans `public/index.php` | Clé écrite `psr-4`, et `config.php` chargé avec `__DIR__` |
| | 2 | `public/index.php` démarre Flight. Trois routes déclarées dans `config/routes.php`. Fonctions `afficher()` et `erreur()` ajoutées dans `app/helpers.php`. `AccueilController` et `EquipementController` transformés en classes simples. `Router.php` et `Request.php` supprimés | Les pages répondaient 500 : les contrôleurs héritaient encore de `Controller`, puis `detail()` refusait l'identifiant | Retrait de `extends Controller`, puis `string $id` converti avec `(int)` dans `detail()` |
| | 3 | Trois routes `/prets/...` ajoutées. `PretController` migré : lecture avec `Flight::request()->query` et `->data`, redirection avec `Flight::redirect()`. Page introuvable avec `Flight::map('notFound', ...)`. `chemin_courant()` utilise `Flight::request()->url`. `app/Core/Controller.php` supprimé | `/prets/nouveau` répondait 404. Un nom composé seulement d'espaces était accepté. Après `Flight::redirect()`, la méthode continuait | Route déclarée dans `config/routes.php`. `trim()` sur chaque champ texte, car Flight ne le fait pas. `return;` après la redirection |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient la version exacte de chaque bibliothèque installée (ici `flightphp/core` en `v3.19.6`), avec son adresse de téléchargement. `composer.json` donne seulement une contrainte (`^3.19`), qui accepte plusieurs versions. On versionne `composer.lock` pour que tout le monde installe exactement les mêmes versions.
>
> `composer install` lit `composer.lock` et installe les versions notées dedans. `composer update` cherche les versions les plus récentes autorisées par `composer.json`, les installe et réécrit `composer.lock`.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet contrôleur. On lui donne seulement le nom de la classe et de la méthode dans `config/routes.php`, et il exécute `new $class($this->engine)` (`Dispatcher.php`, ligne 341).
>
> Avec `int $id`, la page `/equipements/2` répond 500 avec ce message :
> `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in vendor/flightphp/core/flight/core/Dispatcher.php on line 344`
>
> Un paramètre d'URL est toujours une chaîne : Flight transmet `'2'` et non `2`. L'appel part d'un fichier en `declare(strict_types=1)`, donc PHP refuse de convertir la chaîne en entier. À la séance 4, le routeur faisait la conversion avec `array_map('intval', ...)`. Correction : déclarer `string $id` et convertir avec `(int) $id` dans la méthode.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/2` | 200, détail et historique des prêts | Oui |
| `GET /equipements/abc` | 404, « Page introuvable » dans la mise en page | Oui |
| `GET /equipements/999` | 404, « Équipement introuvable » | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire réaffiché avec « email n'est pas valide » et les champs remplis | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers `/equipements/1` (302 à la séance 4) | Oui, mais code différent de la séance 4 |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, page brute de Flight « Method Not Allowed » | Oui, sans la mise en page |
| `php tests/modeles.php` | 10 vérifications réussies sur 10 | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Commencons par la partie 1 » avec l'énoncé, « Je n'ai pas compris ce qu'il faut faire et pourquoi le faire », puis des demandes de vérification après chaque modification
- **Réponse retenue (résumé)** : rôle du chargeur automatique, exemple de section `autoload` pour un autre projet (`Boutique\` vers `src/`), chemin différent pour `init.php`, cause des erreurs `PSR-4` et `RACINE`. L'IA a aussi créé le `.gitignore` et rédigé les textes de la partie 1 de ce journal
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `composer validate`, présence de `App\` dans `vendor/composer/autoload_psr4.php`, 10 tests réussis avec `php tests/modeles.php` et pages du site ouvertes (vérifications lancées par l'IA)
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Guide-moi partie 2 », puis des demandes de vérification après chaque étape et de documentation sur `Flight::render()` et `Flight::request()`
- **Réponse retenue (résumé)** : explication des étapes, structure à trous de `afficher()` et `erreur()`, cause des deux erreurs 500, ligne de conversion `$id = (int) $id;`. L'IA a aussi rédigé les textes de la partie 2 de ce journal
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : `/`, `/equipements`, `/equipements?q=cam` et `/equipements/2` répondent 200, `/equipements/abc` et `/equipements/999` répondent 404, et les 10 tests de `tests/modeles.php` passent (vérifications lancées par l'IA)
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : « Guide-moi partie 3 », puis une demande de vérification après chaque étape
- **Réponse retenue (résumé)** : ordre des étapes, choix entre `query` et `data`, structure de `Flight::map('notFound', ...)`, relecture du code (`trim()` et `return;` manquants). L'IA a aussi rédigé les textes de la partie 3 de ce journal
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : six routes testées sur une copie du projet (formulaire valide et invalide, retour, 404, 405), recherche de `$_GET`, `$_POST` et `$_SERVER` sans résultat, modèles identiques à la séance 4, 10 tests réussis (vérifications lancées par l'IA)
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `autoload : invalid value (PSR-4), must be one of psr-0, psr-4, classmap, files, exclude-from-classmap` (`composer.json`, ligne 14, affiché par `composer validate`) | La clé était écrite `PSR-4` en majuscules. Composer ne la reconnaît pas, donc `App\` était absent du chargeur généré et les classes restaient introuvables | Écrire `psr-4` en minuscules, puis relancer `composer dump-autoload` | Lancer `composer validate` après chaque modification de `composer.json` et vérifier que `App\` apparaît dans `vendor/composer/autoload_psr4.php` |
| `PHP Fatal error:  Uncaught Error: Undefined constant "RACINE"` (`public/index.php`, ligne 2) | `RACINE` est définie dans `config.php`, mais elle était utilisée pour charger ce même fichier | `require __DIR__ . '/../config/config.php';` | Charger `config.php` avec `__DIR__` avant d'utiliser `RACINE`, et ouvrir le site en plus de lancer les tests, qui ne passent pas par `index.php` |
| `App\Core\Controller::__construct(): Argument #1 ($request) must be of type App\Core\Request, flight\Engine given` (`Dispatcher.php`, ligne 341) | Flight crée le contrôleur en lui passant son moteur, alors que la classe de base `Controller` attendait un objet `Request` | Retirer `extends Controller` et utiliser les fonctions `afficher()` et `erreur()` | Ne plus hériter de l'ancienne classe de base quand Flight crée les contrôleurs |
| `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given` (`Dispatcher.php`, ligne 344) | Flight transmet les paramètres d'URL sous forme de chaînes et appelle la méthode en mode strict | Déclarer `string $id`, puis `$id = (int) $id;` | Toujours recevoir les paramètres d'URL en `string` et les convertir dans la méthode |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
