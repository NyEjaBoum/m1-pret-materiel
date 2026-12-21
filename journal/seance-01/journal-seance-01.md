# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003383 |
| **Nom et prénom** |RAZANATSIMBA Ny Eja Asaramanitra|
| **Date** |21/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/NyEjaBoum/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

### j'ai oublier de commiter par partie 
---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | x | x | x | |
| Formulaire HTML | x | x | x | ☐ |
| CSS (sélecteurs, boîte, priorité) | x | x | x | ☐ |
| Grille Bootstrap | x | x |  | ☐ |
| Tests responsive | x | x | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | | | |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport est une balise qui permet de rendre responsive l'application. On separe thead et tbody car ca permet de distinguer les entete et les donnees du tableau, et de les donner des styles apart plus facilement

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id c'est pour le style css et name c'est pour le nom de la cle recu par PHP : $_POST['nom'], c'est name qui sert a PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : 768 px < largeur < 992 px, c'est la classe navbar-expand-md qui commande ce seuil

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 · Niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 20 min - Centrage réussi avec `container`, mais essai avec `class="grid"` pour le formulaire : les deux dates restaient empilées et les champs sans style Bootstrap.
- **Prompt envoyé** : « Champs pleine largeur , 2 champs cote a cote largeur md que dois je rechercher dans le doc de bootstrap»
- **Réponse retenue** (résumé) : Utiliser `form-label`, `form-control`, `form-select` et remplacer `grid` par `row` + deux `col-md-6`, sans aucun CSS dans `style.css`.
- **Réponse rejetée ou modifiée**, avec la raison : Remplacement de `grid` (inactif par défaut en Bootstrap 5.3) par `row` et `col-md-6`.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Documentation Bootstrap (*Forms* et *Grid*) et test responsive à 768 px dans le navigateur.
- **Apprentissage** (une phrase, avec vos mots) : En Bootstrap, il faut combiner `row` et `col-md-6` pour placer deux champs côte à côte dès `md` sans écrire de CSS personnalisé.

### Échange n° 2

- **Partie / niveau** : Partie 5 (Bonus — Mode sombre)
- **Essai seul avant le prompt** : 10 min — Repérage de `data-bs-theme=dark` dans Bootstrap 5.3, mais blocage sur la façon de le basculer dynamiquement en JavaScript.
- **Prompt envoyé** : « Activer data-bs-theme="dark" avec un bouton de bascule en JavaScript (une dizaine de lignes) comment on fait ca»
- **Réponse retenue** : Ajout d'un bouton `#themeToggle` et d'un script JS de 7 lignes qui alterne l'attribut `data-bs-theme` entre `light` et `dark` sur `document.documentElement` (`<html>`).
- **Réponse rejetée ou modifiée** : Aucune modification, le script court fonctionne directement avec le thème Bootstrap.
- **Vérification effectuée** : Documentation Bootstrap (*Customize > Color modes*) et test du clic sur le bouton dans le navigateur.
- **Apprentissage** : Bootstrap 5.3 bascule toute la page en mode sombre simplement en modifiant l'attribut `data-bs-theme` sur la balise `<html>` en JavaScript.


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Consultation de la section *Color modes* de la documentation Bootstrap 5.3, ajout d'un bouton de bascule (`#themeToggle`) dans la barre de navigation et écriture d'un script JavaScript court modifiant l'attribut `data-bs-theme` (`light` / `dark`) sur la balise `<html>` (`document.documentElement`).
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : theme non conserve lors de changement de page ou rechargement de page

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**
<footer> : contiend pied de la page ex copyright
<nav> : lien de navigation
<main> : contient contenu principal de la page
<header> : contient entete de la page
> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**
 
> pour mieux presenter les champs (ergonomie)

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 500 px : colonne prend 100% de la largeur et 900 px elle prend 50% de la largeur

**4. Différence entre `container` et `container-fluid`**

>  container : centre le contenu avec largeur max max-width
> container fluid occupe 100 % de la largeur de l'ecran en permanence

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> ici ca sera style.css car elle est declarer apres le bootstrap. La derniere ecrase la precedente

**6. Intérêt et coût d'un framework CSS**

> interet: gain de temps considerable plus besoin de creer un fichier css on appelle, 
> cout : apprentissage du framework peut etre long 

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
| Structure d'une page HTML | x | x | x | x |
| Formulaire HTML | x | x | x | ☐ |
| CSS (sélecteurs, boîte, priorité) | x | x | x | ☐ |
| Grille Bootstrap | x | x | x | ☐ |
| Tests responsive | x| x | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ x] Pages validées sans erreur
- [ x] Numéro ETU renseigné en tête de journal
- [x ] Journal placé dans `journal/seance-01/` du dépôt public
- [ x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ x] Sources placées dans `seance-01/`, commits poussés
- [ x] Tag `seance-01` créé et poussé
