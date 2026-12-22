# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU002571|
| **Nom et prénom** | RANDRIAMBOLOLONA Kaloina|
| **Date** | 21/12/2026|
| **Durée réelle** | 3h30|
| **Dépôt public** | https://github.com/KaloinaRandria/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Extension : page detail.html|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☒ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☒ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13:50| 1 |Squelette liste.html complété (8 trous), 4 équipements saisis| Validateur HTML (W3C HS)| Chercher une equivalence pour valider la page liste en local (vnu) |
| 15:00| 2 |formulaire.html complété | -| -|
| 21:10| 3 | Barre responsive,liens courante visible , bouton repli sur mobile.Contenu centré dans un conteneur. Lignes rayées, survol , état en couleurs , formulaire bien structurer. pied de page discret | Repli du Bouton sur Mobile (utilisation de `data-bs-*`)| Chercher comment fonctionne les attribut de la balise button pour integrer dans le navbar responsive|
| 21:47| 4 | Capture d'ecran de chaque page| | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. Séparer `thead` et `tbody` pour respecter la sémantique HTML et faciliter la mise en forme CSS.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifiant unique dans toute la page, utilisé par le CSS et le JavaScript. \
> `name` nom de la donnée envoyée au serveur lors de la soumission du formulaire ; il peut être répété dans la page. \
> `name` va servir à PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie a 575px. 
> C'est la classe `navbar-expand-sm` qui commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 3 / niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 10 min. J'ai eu du mal a integrer le bouton de repli sur mobile
- **Prompt envoyé** : "tu peux m'expliquer comment proceder au repli du navbar sur mobile ?"
- **Réponse retenue** (résumé) : `navbar-expand-sm` le seuil, `navbar-toggler` le bouton hamburger, `data-bs-toggle`+`data-bs-target` lien entre le bouton et le menu, `collapse navbar-collapse` la zone qui se replie
- **Réponse rejetée ou modifiée**, avec la raison :l'IA proposait aussi les attributs `aria-*` sert au lecteurs d'ecran.Rejetée: non demandée.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : test dans le navigateur avec `Responsive design mode` (safari) , puis ajuster la largeur de la page html sur 575px
- **Apprentissage** (une phrase, avec vos mots) : l'usage de l'attribut `data-bs-*` , l'element a ouvrir ou a fermer s'identifie par `id` (ex: `id = "menu"` , `data-bs-target = "#menu"`)

### Échange n° 2

- **Partie / niveau** : partie 3 / niveau 7
- **Essai seul avant le prompt** : 5 min. 
- **Prompt envoyé** : comment garder le footer en bas , car elle bouge selon la taille des elements au dessus
- **Réponse retenue** : sticky footer -> https://getbootstrap.com/docs/5.3/examples/sticky-footer/.`<body>` en `d-flex flex-column min-vh-100`, et `mt-auto` sur le `<footer>`
- **Réponse rejetée ou modifiée** : - 
- **Vérification effectuée** : tester
- **Apprentissage** : `d-flex`


---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Le footer bouge en fonction de la longueur de la page|quand la page est courte, le footer suit directement le `<main>` au lieu de rester en bas de l'écran |https://getbootstrap.com/docs/5.3/utilities/flex/| Structurer la page au debut et s'inspirer de l'exemple sticky footer|

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `..`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `main` contenu principal de la page. `footer` pied de page . `nav` module de navigation

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> `container` centralise les elements. `container-fluid` prend la largeur de l'ecran

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `https://github.com/KaloinaRandria/m1-pret-materiel` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `..`
- [x] Sources placées dans `../../seance-01`, commits poussés
- [x] Tag `seance-01` créé et poussé
