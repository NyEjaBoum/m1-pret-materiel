# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003383|
| **Nom et prénom** | RAZANATSIMBA Ny Eja Asaramanitra |
| **Date** | 22/12/2026|
| **Durée réelle** | |
| **Dépôt public** | https://github.com/NyEjaBoum/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | windows php 8.6|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | x | x | x | x |
| Connexion et requêtes avec PDO | x | x | ☐ | ☐ |
| Requêtes préparées | x | x | ☐ | ☐ |
| Traitement d'un formulaire POST | x | x | x | x |
| Échappement et failles XSS | x | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | | | |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : a la premiere fois le fichier .sqlite n'existe pas, il est creer et les tables sont creer et remplis. A la 2e tables existent deja, elle sont supprimees puis recrees.
> PDO::ERRMODE_EXCEPTION permet que tout erreur sql leve une Exception PDOException.
> le .sqlite n'est pas versionnes car elle va contenir les donnees de la base (publier donnees reelles).

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : il y a pas de difference entre les 2 le <?= est juste la forme courte, et le int devant la permet de forcer la valeur en int.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : a l'actualisation f5, il recharge la page liste, si sans redirection il recharge le formulaire et renvoie le meme POST

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 34 lignes identique entre liste.php et formulaire.php et detail.php avant la factorisation
> include met un warning quand c'est invalide mais tout continue, mais require provoque une erreur comme une exception et tout s'arrete. C'est fragile car si il y a un changement du nom de la variable tout peut se casser

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non elle ne suffit pas a proteger l'application elle protege contre injection sql mais pas contre faille xss.Non il ne sont pas interchangeables : requete protege la base echappement html protege le navigateur.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |erreur | oui |
| E-mail invalide |erreur | oui |
| Retour antérieur à la sortie | erreur | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié |correct |  oui|
| Actualisation (F5) après enregistrement | rechargement de liste | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | erreur| |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $recherche . "%' ORDER BY reference";
- **Recherche normale** (valeur saisie et résultat) : v -> video projecteur
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference, tout les equiments car le ' que j'ai saisi ferme la chaîne du LIKE, puis OR ajoute une condition en plus, et comme LIKE '%' est déjà vrai pour toutes les lignes, la requête renvoie tout.
- **Correction appliquée** (copiez la ligne de code) : $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');

- **Résultat après correction** :  la recherche ' OR '1'='1 n'affiche aucun équipement : la requête préparée traite la saisie comme une simple valeur de texte, donc elle cherche une désignation qui contient cette chaîne, et il n'y en a pas.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <?= $p['emprunteur'] ?>
- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : Une boîte d'alerte « XSS » s'ouvre à chaque chargement de detail.php, et le nom n'apparaît pas dans l'historique.
- **Explication** : Le texte est inséré tel quel dans le HTML, donc le navigateur le lit comme une balise <script> et l'exécute au lieu de l'afficher.
- **Correction appliquée et résultat** : <?= e($p['emprunteur']) ?>. htmlspecialchars transforme < et > en &lt; et &gt;. Le navigateur affiche maintenant le texte <script>alert('XSS')</script> sans l'exécuter, et plus aucune alerte ne s'ouvre.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1
- **Essai seul avant le prompt** : 20
- **Prompt envoyé** : « Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? »
- **Réponse retenue** (résumé) :  `ERRMODE_EXCEPTION` lève une `PDOException` à chaque erreur SQL au lieu de l'ignorer. 
- **Réponse rejetée ou modifiée**, avec la raison : 
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture de `init.php`, `schema.sql` et `inc/db.php`.
- **Apprentissage** (une phrase, avec vos mots) : sans `ERRMODE_EXCEPTION`, une requête qui échoue ne dit rien, avec ce mode j'obtiens une erreur claire.

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 1
- **Essai seul avant le prompt** : 
- **Prompt envoyé** : « Pourquoi le mail invalide ne met pas d'erreur, je ne comprends pas. »
- **Réponse retenue** : le champ `type="email"` est contrôlé par le navigateur, qui bloque l'envoi avant que le POST n'arrive à PHP. Pour tester la validation serveur, il faut ajouter `novalidate` au `<form>` ou modifier le champ dans les outils de développement.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : relecture du code de `formulaire.php` 
- **Apprentissage** : la validation du navigateur n'est qu'une aide, elle peut être contournée, donc le serveur doit toujours revérifier.

### Échange n° 3

- **Partie / niveau** : Partie 6, niveau 1
- **Essai seul avant le prompt** : 20
- **Prompt envoyé** : « Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ? »
- **Réponse retenue** : non. La requête préparée protège contre l'injection SQL, l'échappement HTML (`htmlspecialchars`) protège l'affichage contre la faille XSS. Ils ne sont pas interchangeables, il faut les deux.
- **Réponse rejetée ou modifiée** : j'ai demandé des réponses plus simples, dans le style de mon journal, car la première version était trop détaillée.
- **Vérification effectuée** : expériences A et B de la partie 6 dans le navigateur : l'injection `' OR '1'='1` ne renvoie plus rien avec la requête préparée, et le script `<script>alert('XSS')</script>` s'affiche comme du texte avec `e()`.
- **Apprentissage** : l'une protège la base, l'autre protège le navigateur, la requête préparée ne m'empêche pas d'avoir une faille XSS si j'oublie `e()`.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET envoie les données dans l'url, POST les envoie dans le corps de la requete

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

>  Avec la concatenation la saisie est collee dans le SQL et peut etre lue comme du code (injection SQL). Avec une requete preparee la valeur est envoyee a part, elle reste du texte.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> elle corrige le texte pourque ca soit du texte que le navigateur lit mais n'execute pas 

**4. Pourquoi rediriger après un POST réussi ?**

> pour eviter doublon 

**5. Différence entre `include` et `require`**

> include donne un warning si le fichier manque et le script continue, require s'arrete avec une erreur fatale.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> le sql et le html dans meme fichier melanger dans une meme page donc difficulte de relire et modifier, 
> repetition de connexion a la base avec pdo 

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
| Écrire du SQL (CREATE, INSERT, SELECT) | x | x| x | x |
| Connexion et requêtes avec PDO | x | x | x | ☐ |
| Requêtes préparées | x | x | x | ☐ |
| Traitement d'un formulaire POST | x | x | x | x |
| Échappement et failles XSS | x | x | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ x] `php init.php` recrée la base sans erreur
- [ x] Numéro ETU renseigné en tête de journal
- [ x] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
