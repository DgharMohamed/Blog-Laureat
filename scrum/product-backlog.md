# Product Backlog initial — Blog des Lauréats

Ce document présente le **Product Backlog initial** du **Blog des Lauréats**, établi en cohérence avec [note-cadrage.md](../docs/cadrage/note-cadrage.md) et [vision-produit.md](../docs/produit/vision-produit.md), et ordonné selon la valeur métier pour les apprenants, les lauréats et l’équipe pédagogique de Solicode Tanger.

---

## 1. Règles du Product Backlog

### Format des User Stories
Chaque besoin est formulé du point de vue de l’utilisateur selon le modèle :

> **En tant que** [rôle], **je veux** [action ou besoin], **afin de** [bénéfice attendu].

### Critères INVEST
Chaque User Story doit être :
- **I — Indépendante :** réalisable sans blocage inutile par une autre story.
- **N — Négociable :** ouverte à la discussion avec le Product Owner.
- **V — Valuable (Utile) :** porteuse de valeur pour les utilisateurs.
- **E — Estimable :** suffisamment claire pour être estimée.
- **S — Small (Petite) :** réalisable dans la durée d’un Sprint.
- **T — Testable :** vérifiable grâce à des critères d’acceptation précis.

### Estimation en Story Points (Fibonacci)
L’effort relatif est estimé à l’aide de la suite de Fibonacci (**`1, 2, 3, 5, 8`**), en tenant compte de la complexité technique, du volume de travail et de l’incertitude.

### Priorisation MoSCoW
- **Must Have :** indispensable pour le MVP et le cœur du produit.
- **Should Have :** important pour enrichir l’expérience, mais non bloquant pour une première livraison.
- **Could Have :** souhaitable / confort, réalisé si la capacité des sprints le permet.
- **Won’t Have (pour cette version) :** exclu du périmètre actuel (cohérent avec le *Out-of-Scope* de la note de cadrage).

---

## 2. Les 4 Epics du Blog des Lauréats

| ID Epic | Nom de l’Epic | Description |
| --- | --- | --- |
| `EPIC-1` | **Lecture & Recherche** | Consultation des articles sur l’accueil, lecture complète, filtrage par catégorie et recherche dynamique. |
| `EPIC-2` | **Auteurs & Profils** | Connexion des lauréats, gestion du profil professionnel et annuaire des lauréats. |
| `EPIC-3` | **Rédaction & Modération** | Création et modification d’articles avec tags, et cycle de validation (`brouillon -> en attente -> publié -> archivé`). |
| `EPIC-4` | **Administration & API** | Gestion des rôles/permissions, modération globale et exposition de données via API JSON Sanctum. |

---

## 3. Vue d’ensemble ordonnée du Product Backlog

| Ordre | ID | Epic | User Story (résumé) | MoSCoW | Story Points |
|---:|---|---|---|---|---:|
| 1 | `US-01` | `EPIC-1` | Lire un article complet | **Must Have** | 3 |
| 2 | `US-02` | `EPIC-1` | Voir les derniers articles sur l’accueil | **Must Have** | 3 |
| 3 | `US-03` | `EPIC-1` | Filtrer par catégorie et gérer les catégories | **Must Have** | 5 |
| 4 | `US-04` | `EPIC-2` | Se connecter et modifier son profil lauréat | **Must Have** | 5 |
| 5 | `US-05` | `EPIC-3` | Rédiger et modifier un article avec des tags | **Must Have** | 5 |
| 6 | `US-06` | `EPIC-3` | Gérer le cycle de validation d’un article | **Must Have** | 5 |
| 7 | `US-07` | `EPIC-1` | Rechercher et filtrer sans recharger la page | **Must Have** | 5 |
| 8 | `US-08` | `EPIC-4` | Modérer les articles et gérer les rôles et permissions | **Must Have** | 8 |
| 9 | `US-09` | `EPIC-2` | Consulter l’annuaire des lauréats | **Should Have** | 3 |
| 10 | `US-10` | `EPIC-1` | Afficher le temps de lecture estimé | **Should Have** | 1 |
| 11 | `US-11` | `EPIC-4` | Exposer les articles et profils via API JSON Sanctum | **Should Have** | 5 |
| 12 | `US-12` | `EPIC-1` | Partager un article facilement | **Could Have** | 2 |
| 13 | `US-13` | `EPIC-2` | Messagerie instantanée entre utilisateurs | **Won’t Have** | 8 |

---

## 4. Détail des User Stories

### User Stories prioritaires — `Must Have`

#### `US-01` — Lire un article complet (`EPIC-1` | `3` SP | **Must Have**)
> **En tant que** visiteur ou apprenant, **je veux** consulter la page détaillée d’un article publié, **afin de** lire l’intégralité du retour d’expérience et des conseils d’un lauréat.

**Critères d’acceptation :**
- La page affiche le titre, le contenu complet, la catégorie, les tags, la date de publication et le nom de l’auteur.
- Seuls les articles ayant le statut **Publié** sont accessibles publiquement.
- Un identifiant inexistant ou un article non publié renvoie une page d’erreur `404`.

---

#### `US-02` — Voir les derniers articles sur l’accueil (`EPIC-1` | `3` SP | **Must Have**)
> **En tant que** visiteur ou apprenant, **je veux** voir les derniers articles publiés sur la page d’accueil, **afin de** découvrir rapidement les retours d’expérience les plus récents.

**Critères d’acceptation :**
- La page d’accueil affiche une liste responsive des derniers articles publiés, triés du plus récent au plus ancien.
- Chaque carte d’article affiche le titre, un extrait, la catégorie, l’auteur et un lien vers l’article complet.
- Si aucun article n’est publié, un message clair s’affiche.

---

#### `US-03` — Filtrer par catégorie et gérer les catégories (`EPIC-1` | `5` SP | **Must Have**)
> **En tant que** visiteur et administrateur, **je veux** pouvoir filtrer les articles par catégorie côté lecteur et gérer les catégories côté administration, **afin d’**organiser les retours d’expérience par thématique.

**Critères d’acceptation :**
- L’utilisateur peut sélectionner une catégorie pour afficher uniquement les articles correspondants.
- L’administrateur peut créer, modifier et supprimer une catégorie avec son nom et son slug.
- Une catégorie sans article affiche un message indiquant l’absence de résultats.

---

#### `US-04` — Se connecter et modifier son profil lauréat (`EPIC-2` | `5` SP | **Must Have**)
> **En tant que** lauréat, **je veux** me connecter à mon compte et mettre à jour mon profil professionnel, **afin de** présenter mon parcours, mon CV et mes liens (GitHub, LinkedIn) aux apprenants et recruteurs.

**Critères d’acceptation :**
- L’authentification sécurisée permet d’accéder à l’espace personnel du lauréat.
- Le lauréat peut modifier ses informations générales, sa biographie, son parcours, son CV et ses liens professionnels.
- Les champs saisis sont validés avant enregistrement et un message confirme la mise à jour.

---

#### `US-05` — Rédiger et modifier un article avec des tags (`EPIC-3` | `5` SP | **Must Have**)
> **En tant que** lauréat ou membre de l’équipe pédagogique, **je veux** rédiger et modifier un article en lui associant une catégorie et des tags, **afin de** partager un témoignage structuré et facile à retrouver.

**Critères d’acceptation :**
- Le formulaire permet de saisir le titre, le contenu, la catégorie et un ou plusieurs tags.
- Un auteur ne peut modifier que ses propres articles (sauf autorisation d’administration).
- Les données obligatoires sont validées côté serveur avec messages d’erreur clairs.

---

#### `US-06` — Gérer le cycle de validation d’un article (`EPIC-3` | `5` SP | **Must Have**)
> **En tant que** auteur et modérateur, **je veux** gérer le cycle de vie d’un article selon les statuts **brouillon → en attente → publié → archivé**, **afin de** garantir la qualité des contenus mis en ligne.

**Critères d’acceptation :**
- Un auteur peut enregistrer un article en **brouillon**, le soumettre en **en attente** ou l’**archiver**.
- L’équipe pédagogique / l’administrateur peut approuver un article **en attente** pour le passer à **publié**, ou le renvoyer en **brouillon**.
- Chaque changement de statut est immédiatement reflété dans les listes publiques et d’administration.

---

#### `US-07` — Rechercher et filtrer sans recharger la page (`EPIC-1` | `5` SP | **Must Have**)
> **En tant que** visiteur ou apprenant, **je veux** rechercher un article par mot-clé et combiner le filtre de catégorie sans recharger la page, **afin de** trouver instantanément les sujets qui m’intéressent.

**Critères d’acceptation :**
- La saisie d’un mot-clé ou le changement de catégorie met à jour la liste des articles dynamiquement (Alpine.js / requête asynchrone) sans rechargement complet.
- Un message clair s’affiche lorsqu’aucun article ne correspond à la recherche.
- Un bouton permet de réinitialiser facilement la recherche et les filtres.

---

#### `US-08` — Modérer les articles et gérer les rôles et permissions (`EPIC-4` | `8` SP | **Must Have**)
> **En tant qu’**administrateur, **je veux** modérer l’ensemble des articles et gérer les rôles et permissions des utilisateurs, **afin de** sécuriser l’accès et maintenir la qualité éditoriale du blog.

**Critères d’acceptation :**
- L’administrateur peut attribuer des rôles (ex. *Apprenant*, *Lauréat*, *Équipe pédagogique / Modérateur*, *Administrateur*).
- Les routes et actions sensibles sont protégées par les permissions correspondantes.
- L’administrateur peut consulter, publier, archiver ou désactiver tout article depuis le tableau de modération.

---

### User Stories secondaires — `Should Have` & `Could Have`

#### `US-09` — Consulter l’annuaire des lauréats (`EPIC-2` | `3` SP | **Should Have**)
> **En tant que** visiteur, apprenant ou recruteur, **je veux** consulter un annuaire des lauréats et accéder à leurs profils publics, **afin de** découvrir les anciens apprenants par promotion ou spécialité.

**Critères d’acceptation :**
- Une page liste les profils publics des lauréats avec leur nom, spécialité/promotion et lien vers leur fiche détaillée.
- La fiche publique affiche la biographie, le parcours, les liens professionnels (GitHub…) et les articles publiés par ce lauréat.

---

#### `US-10` — Afficher le temps de lecture estimé (`EPIC-1` | `1` SP | **Should Have**)
> **En tant que** lecteur, **je veux** voir le temps de lecture estimé sur chaque article, **afin de** savoir combien de temps prévoir avant de commencer la lecture.

**Critères d’acceptation :**
- Le temps de lecture estimé (en minutes) est calculé automatiquement à partir du nombre de mots de l’article.
- L’information est affichée sur les cartes d’articles et sur la page de lecture complète.

---

#### `US-11` — API JSON Sanctum (`EPIC-4` | `5` SP | **Should Have**)
> **En tant que** client externe ou application mobile future, **je veux** consommer des endpoints API JSON sécurisés avec Laravel Sanctum, **afin d’**accéder aux articles publiés et aux profils des lauréats.

**Critères d’acceptation :**
- Des endpoints JSON retournent la liste des articles publiés, le détail d’un article et les profils publics des lauréats.
- Les endpoints protégés utilisent l’authentification par jeton **Laravel Sanctum**.
- Les réponses suivent un format JSON cohérent avec codes HTTP appropriés (`200`, `401`, `404`).

---

#### `US-12` — Partager un article (`EPIC-1` | `2` SP | **Could Have**)
> **En tant que** lecteur ou lauréat, **je veux** copier facilement le lien d’un article ou le partager sur mes réseaux professionnels, **afin de** diffuser les retours d’expérience utiles.

**Critères d’acceptation :**
- Un bouton permet de copier l’URL de l’article avec une confirmation visuelle.
- Des liens de partage rapide (ex. LinkedIn) sont disponibles sur la page de l’article.

---

### Hors périmètre pour cette version — `Won’t Have`

#### `US-13` — Messagerie instantanée entre utilisateurs (`EPIC-2` | `8` SP | **Won’t Have**)
> **En tant qu’**utilisateur, **je veux** discuter en messagerie instantanée avec un lauréat directement sur la plateforme, **afin de** poser des questions en temps réel.

*Classée **Won’t Have** conformément à la section Out-of-Scope de [note-cadrage.md](../docs/cadrage/note-cadrage.md) : les échanges directs passent par les coordonnées professionnelles affichées sur le profil du lauréat.*
