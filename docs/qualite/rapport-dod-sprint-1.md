# Rapport de Conformité DoD : Sprint 1

## 1. Fiche d'identification

- **Projet :** Blog des Lauréats
- **Sprint :** Sprint 1 — Socle persistant et consultation publique d'un article
- **Branche Git :** `sprint-1`
- **Date du rapport :** 2026-12-30
- **Périmètre :** `US-01` — Lire un article publié complet (avec accueil paginé et erreur `404`)
- **Documents de référence :** [sprint-1.md](../../sprints/sprint-1.md), [adr-01-consultation-article.md](../architecture/adr-01-consultation-article.md)
- **État global :** **OK sur les preuves techniques — validations humaines (test utilisateur et Sprint Review 1) à finaliser avec le Product Owner**

## 2. Contrôles techniques et qualité

### 2.1 Architecture MVC + couche Service

- **Statut : OK.**
- `HomeController` injecte `ArticleService` et ne contient aucune requête Eloquent directe.
- `ArticleController` injecte `ArticleService` et transmet uniquement le `slug` au service.
- `ArticleService` centralise `getPublishedArticlesPaginated()`, `getPublishedArticleBySlug()` et `calculateReadingTime()`.
- L'ensemble respecte l'architecture retenue dans [adr-01-consultation-article.md](../architecture/adr-01-consultation-article.md).

### 2.2 Base de données MySQL

- **Statut : OK.**
- Base de développement (`.env`) : `blog_laureats`.
- Base de test (`.env.testing`) : `blog_laureats_test`.
- La migration `2026_12_23_120000_create_articles_table.php` définit `id`, `title`, `slug` (unique), `author_name`, `category`, `tags` (JSON nullable), `content`, `status` (indexé, défaut `brouillon`), `published_at` (nullable, indexé) et les horodatages.
- L'isolation de la base de test est vérifiée automatiquement par `DatabaseConnectionTest`.

### 2.3 Modèle, Factory et Seeder

- **Statut : OK.**
- `Article` utilise `HasFactory`, définit `$fillable`, `casts()` (`tags` en `array`, `published_at` en `datetime`), `scopePublished()` (`status = 'publie'` et `published_at` non nul) et les accesseurs `reading_time_minutes` et `category_badge_classes`.
- `ArticleFactory` fournit les états `published()`, `draft()`, `pending()` et `archived()`.
- `ArticleSeeder` (appelé par `DatabaseSeeder`) est idempotent (`updateOrCreate`) et alimente 9 articles publiés et 3 articles non publiés (`brouillon`, `en_attente`, `archive`).

### 2.4 Page d'accueil, consultation et page 404

- **Statut : OK sur les preuves automatisées.**
- `home.blade.php` affiche les articles publiés paginés (6 par page), gère l'état vide (`@forelse` / `@empty`) et génère les liens avec `route('articles.show', $article->slug)`.
- `articles/show.blade.php` affiche titre, auteur, catégorie, tags, date de publication, temps de lecture et contenu complet, avec lien de retour vers `route('home')`.
- `errors/404.blade.php` fournit une page d'erreur explicite pour les slugs inconnus et les statuts non publiés.
- **Point UX à suivre :** des écarts visuels subsistent entre `home.blade.php` et la maquette Sprint 0 (détaillés dans [test-utilisateur-sprint-1.md](../design-thinking/test-utilisateur-sprint-1.md)).

### 2.5 Tests automatisés PHPUnit

- **Statut : OK.**
- Commande exécutée : `php artisan test` (depuis `src/`).
- Résultat : **15 tests réussis, 46 assertions, 0 échec** (durée : `2,41 s`).
- Répartition :
  - `tests/Unit/ArticleServiceTest.php` (5 tests) : pagination/tri des publiés, exclusion des statuts non publiés et des dates nulles, résolution par `slug`, `ModelNotFoundException` sur slug inconnu ou non publié, calcul du temps de lecture à 200 mots/min.
  - `tests/Feature/ArticleConsultationTest.php` (6 tests) : filtrage accueil, état vide, pagination page 1/2, consultation complète `200`, rejet `404` des statuts non publiés et des URLs inconnues.
  - `tests/Feature/DatabaseConnectionTest.php` (1 test) : vérification de la base dédiée `blog_laureats_test`.
  - `tests/Feature/HelloWorldTest.php` (1 test) et tests d'exemple (2 tests).

### 2.6 Build Front-end Vite

- **Statut : OK.**
- Commande exécutée : `npm run build` (depuis `src/`).
- Résultat : build Vite `v8.4.4` réussi en **`308 ms`**.
- Fichiers générés dans `src/public/build/` : `manifest.json`, `fonts-manifest.json`, `assets/app-B5h2nXyF.css`, `assets/app-B2zKHV9m.js`, `assets/fonts-C9MNnjVw.css` et polices `instrument-sans`.

## 3. Vérification des autres critères de la DoD

| Critère | Statut | Observation |
| --- | --- | --- |
| Tâches techniques `#6` à `#19` réalisées | **OK** | Commitées sur `sprint-1` avec messages conventionnels et `Closes #<numéro>`. |
| Tâches de clôture `#20` à `#22` | **En cours** | Rapports et documents préparés localement ; validation finale, commit et push restants. |
| Test manuel navigateur & UX/UI | **À valider** | Protocole et grille d'écarts maquette prêts dans [test-utilisateur-sprint-1.md](../design-thinking/test-utilisateur-sprint-1.md). |
| Sprint Review 1 avec Product Owner | **À valider** | Procès-verbal préparé dans [pv-review-1.md](../../sprints/pv-review-1.md). |
| Encodage UTF-8 sans BOM | **OK** | Fichiers créés et mis à jour en UTF-8. |
