# Backlog Refinement — Sprint 2

Document aligné sur [product-backlog.md](./product-backlog.md) et sur l'audit UX issu de [test-utilisateur-sprint-1.md](../docs/design-thinking/test-utilisateur-sprint-1.md).

## 1. Objectif du Sprint 2

Livrer une page d'accueil dynamique et fidèle aux maquettes validées, mettant en avant les derniers articles publiés et permettant de filtrer les articles par catégorie avec un état vide explicite. Ajouter ensuite l'administration complète des catégories sur `/admin/categories` pour normaliser le domaine (`Category`).

**Sprint Goal proposé :**

> Permettre au lecteur de découvrir rapidement les dernières publications et de filtrer les articles par catégorie, tout en permettant à l'administrateur de créer, modifier et supprimer les catégories depuis une interface dédiée.

## 2. Périmètre priorisé

| User Story | Référence Backlog | Résultat attendu |
| --- | --- | --- |
| **Correctif UX S1** | Suite Sprint 1 | Aligner le Hero de `home.blade.php` sur la maquette Sprint 0 (`bg-indigo-950`, indicateurs clés) |
| **`US-02`** | `EPIC-1` (3 pts) | Mise en avant / carrousel des 3 derniers articles publiés sur la page d'accueil |
| **`US-03A`** | `EPIC-1` (inclus dans `US-03`, 5 pts) | Filtrage public des articles par catégorie et état vide explicite |
| **`US-03B`** | `EPIC-1` (inclus dans `US-03`, 5 pts) | CRUD d'administration des catégories sur `/admin/categories` |

## 3. Critères d'acceptation testables

### US-02 — Derniers articles / Carrousel des 3 derniers publiés

1. La section de mise en avant affiche au maximum **3 articles publiés** (`status = 'publie'` et `published_at` non nul).
2. Le tri est antéchronologique sur `published_at`, avec un tri secondaire déterministe sur `id` décroissant en cas d'égalité.
3. Si au moins 4 articles publiés existent, seuls les 3 plus récents apparaissent dans cette section (le 4e n'y figure pas).
4. Chaque carte affiche au minimum le titre, la date de publication lisible, la catégorie et un lien `route()` vers le détail.
5. Les contrôles précédent/suivant (si carrousel) restent accessibles au clavier.
6. Avec moins de 3 articles publiés, aucune carte factice vide n'est rendue.
7. Un test Feature vérifie le tri, la limite à 3 et l'exclusion des statuts non publiés.

### US-03A — Filtrage public par catégorie et état vide

1. La page d'accueil expose les catégories disponibles sous forme de filtres (`Tous` + catégories).
2. Sélectionner une catégorie affiche uniquement les articles publiés rattachés à cette catégorie.
3. Le filtre sélectionné est reflété dans l'URL (paramètre de requête) afin de survivre au rechargement.
4. Une catégorie sans article publié affiche un état vide lisible avec un bouton/lien de réinitialisation vers `Tous`.
5. Une catégorie inexistante ne provoque pas d'erreur `500` : elle est traitée proprement (aucun résultat / état vide ou redirection documentée).
6. Les tests Feature couvrent : filtrage nominal, catégorie vide, catégorie invalide et réinitialisation.

### US-03B — CRUD des catégories sur `/admin/categories`

1. Une catégorie dispose au minimum d'un `name` unique et d'un `slug` unique (migration + modèle `Category` + relation avec `Article`).
2. `GET /admin/categories` affiche la liste paginée des catégories avec nom, slug et actions.
3. Un administrateur autorisé peut créer et modifier une catégorie valide.
4. La création et la modification échouent avec des messages de validation clairs si le nom ou le slug est vide, invalide ou déjà utilisé.
5. La suppression demande une confirmation explicite et applique une règle documentée lorsqu'une catégorie est encore liée à des articles (détachement `nullOnDelete` ou blocage contrôlé).
6. Les routes `/admin/categories` refusent l'accès aux utilisateurs non autorisés (`403` / redirection authentification selon le socle auth).
7. Les tests Feature couvrent : création valide, validation, unicité, modification, suppression et contrôle d'accès.

## 4. Checklist DoR — Ready for Sprint 2

- [x] **Objectif Sprint 2 formulé** : accueil dynamique fidèle à la maquette, filtres par catégorie et CRUD catégories.
- [x] **Périmètre découpé** : `US-02`, `US-03A` et `US-03B` avec critères d'acceptation testables.
- [x] **Dépendance MySQL vérifiée** : bases séparées (`blog_laureats` et `blog_laureats_test`) et `DatabaseConnectionTest` opérationnel.
- [x] **Architecture cible claire** : MVC + Couche Service (`ArticleService`, futur `CategoryService`).
- [x] **Environnement de test prêt** : PHPUnit (`15/15` au vert) et Vite (`npm run build` OK).
- [x] **Écarts UX du Sprint 1 recensés** : alignement du Hero consigné dans [test-utilisateur-sprint-1.md](../docs/design-thinking/test-utilisateur-sprint-1.md).
- [ ] **Maquettes Sprint 2** : à réaliser au démarrage du Sprint 2 (écrans carrousel, filtres et `/admin/categories`).
- [ ] **Décision sur l'authentification admin** : confirmer si un socle auth minimal est introduit dès le Sprint 2 pour protéger `/admin/categories`.
