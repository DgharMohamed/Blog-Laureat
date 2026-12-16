# Product Backlog initial — Blog des Lauréats

Document établi en cohérence avec [note-cadrage.md](../docs/cadrage/note-cadrage.md) et [vision-produit.md](../docs/produit/vision-produit.md).

---

## 1. Règles appliquées

- **Format User Story :** *En tant que [rôle], je veux [action], afin de [bénéfice].*
- **Critères INVEST :** Indépendante, Négociable, Utile (*Valuable*), Estimable, Petite (*Small*), Testable.
- **Estimation :** Story Points (Fibonacci : `1, 2, 3, 5, 8`).
- **Priorisation MoSCoW :** **Must Have** (MVP), **Should Have** (important), **Could Have** (confort), **Won’t Have** (hors version).

---

## 2. Les 4 Epics

| ID | Epic | Contenu |
| --- | --- | --- |
| `EPIC-1` | **Lecture & Recherche** | Accueil, lecture d’article, catégories, recherche dynamique, temps de lecture, partage. |
| `EPIC-2` | **Auteurs & Profils** | Connexion, profil lauréat, annuaire des lauréats. |
| `EPIC-3` | **Rédaction & Modération** | Création/édition d’articles avec tags et statuts (`brouillon → en attente → publié → archivé`). |
| `EPIC-4` | **Administration & API** | Modération globale, rôles/permissions et API JSON Sanctum. |

---

## 3. Backlog ordonné

| Ordre | ID | Epic | User Story | MoSCoW | SP |
|---:|---|---|---|---|---:|
| 1 | `US-01` | `EPIC-1` | En tant que visiteur, je veux lire un article complet, afin de consulter le témoignage d’un lauréat. | **Must Have** | 3 |
| 2 | `US-02` | `EPIC-1` | En tant que visiteur, je veux voir les derniers articles sur l’accueil, afin de découvrir les nouveautés. | **Must Have** | 3 |
| 3 | `US-03` | `EPIC-1` | En tant que visiteur/admin, je veux filtrer par catégorie et gérer les catégories, afin d’organiser les articles. | **Must Have** | 5 |
| 4 | `US-04` | `EPIC-2` | En tant que lauréat, je veux me connecter et modifier mon profil, afin de présenter mon parcours et mon CV. | **Must Have** | 5 |
| 5 | `US-05` | `EPIC-3` | En tant que lauréat, je veux rédiger et modifier un article avec des tags, afin de publier mon expérience. | **Must Have** | 5 |
| 6 | `US-06` | `EPIC-3` | En tant qu’auteur/modérateur, je veux gérer le statut d’un article (`brouillon -> en attente -> publié -> archivé`), afin de contrôler la publication. | **Must Have** | 5 |
| 7 | `US-07` | `EPIC-1` | En tant que visiteur, je veux rechercher et filtrer sans recharger la page, afin de trouver un article rapidement. | **Must Have** | 5 |
| 8 | `US-08` | `EPIC-4` | En tant qu’admin, je veux modérer les articles et gérer les rôles et permissions, afin de sécuriser le blog. | **Must Have** | 8 |
| 9 | `US-09` | `EPIC-2` | En tant que visiteur, je veux consulter l’annuaire des lauréats, afin de découvrir leurs profils publics. | **Should Have** | 3 |
| 10 | `US-10` | `EPIC-1` | En tant que lecteur, je veux voir le temps de lecture estimé, afin de savoir la durée d’un article. | **Should Have** | 1 |
| 11 | `US-11` | `EPIC-4` | En tant que client externe, je veux consommer une API JSON Sanctum, afin d’accéder aux articles et profils. | **Should Have** | 5 |
| 12 | `US-12` | `EPIC-1` | En tant que lecteur, je veux partager un article, afin de diffuser les conseils utiles. | **Could Have** | 2 |
| 13 | `US-13` | `EPIC-2` | En tant qu’utilisateur, je veux utiliser une messagerie instantanée, afin de discuter en direct *(hors périmètre)*. | **Won’t Have** | 8 |

---

## 4. Critères d’acceptation clés (MVP — Must Have)

- **`US-01` :** Affiche titre, contenu, auteur, catégorie, tags ; renvoie `404` si introuvable ou non publié.
- **`US-02` :** Liste triée du plus récent au plus ancien sur l’accueil, avec message si aucun article.
- **`US-03` :** Filtrage par catégorie côté lecteur + CRUD des catégories côté administration.
- **`US-04` :** Connexion sécurisée et mise à jour des infos, CV et lien GitHub avec validation.
- **`US-05` :** Formulaire titre, contenu, catégorie et tags ; édition limitée à l’auteur (ou admin).
- **`US-06` :** Transition claire entre **brouillon**, **en attente**, **publié** et **archivé**.
- **`US-07` :** Filtrage dynamique sans rechargement de page + message « aucun résultat ».
- **`US-08` :** Contrôle d’accès par rôles/permissions et modération des articles.
