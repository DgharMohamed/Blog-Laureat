# Procès-verbal de Sprint Review 1 — Consultation d'article

## 1. Fiche d'identification de la séance

- **Projet :** Blog des Lauréats
- **Sprint évalué :** Sprint 1 — Socle persistant et consultation publique d'un article (`US-01`)
- **Date de préparation :** 2026-12-30 *(date de séance à confirmer)*
- **Participants prévus :** Product Owner (Formateur référent) et Dghar Mohamed (Apprenant)
- **Sprint Goal rappelé :** Mettre en place les fondations Laravel 13 / MySQL en architecture MVC + Couche Service afin de permettre la consultation de l'accueil paginé et la lecture d'un article publié complet, avec erreur `404` personnalisée.
- **Statut de la revue :** **Préparé — en attente de démonstration et validation finale du Product Owner**

## 2. Parcours à démontrer

- **Parcours 1 — Page d'accueil (`/`) :** affichage des articles publiés (9 seedés, paginés 6 par page) triés par `published_at` décroissant ; les articles `brouillon`, `en_attente` et `archive` sont exclus.
- **Parcours 2 — Détail d'un article (`/articles/{slug}`) :** affichage complet (titre, auteur, catégorie, tags, date de publication, temps de lecture et contenu) avec lien de retour vers `route('home')`.
- **Parcours 3 — Gestion des erreurs `404` :** accès direct à un `slug` inconnu ou à un article non publié retournant HTTP `404` avec `errors/404.blade.php`.

### Test utilisateur et conformité maquette

- **Document associé :** [test-utilisateur-sprint-1.md](../docs/design-thinking/test-utilisateur-sprint-1.md).
- **Constat factuel avant séance :** la grille responsive, les badges catégories et le footer respectent l'UI Kit, mais la section Hero de `home.blade.php` (`bg-white`, sans indicateurs clés) s'écarte de la maquette validée au Sprint 0 (`bg-indigo-950 text-white` avec indicateurs).
- **Verdict utilisateur :** *À renseigner après exécution de la séance.*

## 3. Audit de conformité à la Definition of Done

- **Rapport détaillé :** [rapport-dod-sprint-1.md](../docs/qualite/rapport-dod-sprint-1.md).
- **Architecture MVC + Couche Service :** conforme à ADR-01 (`ArticleService` injecté dans `HomeController` et `ArticleController`).
- **Tests PHPUnit :** **15 tests réussis, 46 assertions, 0 échec** (`php artisan test`).
- **Build Vite :** réussi en **`308 ms`** (`npm run build`, Vite `v8.4.4`).
- **Couverture ajoutée lors de la clôture :** `ArticleService::calculateReadingTime()` (200 mots/min, `str_word_count`) est implémenté et testé, et `DatabaseConnectionTest` vérifie la base dédiée `blog_laureats_test`.

## 4. Bilan des User Stories et des Issues

- **`US-01` — Lire un article publié complet :**
  - Livrables techniques `#6` à `#19` réalisés et commités avec `Closes #<numéro>`.
  - Documents de clôture `#20` à `#22` préparés localement.
  - Validation fonctionnelle et UX finale : *À prononcer par le Product Owner lors de la Review.*
- **Observations du Product Owner :** *À compléter pendant la séance.*

## 5. Décision collégiale

- **Statut actuel :** **EN ATTENTE** *(GO / GO conditionnel / NO GO à cocher lors de la Sprint Review 1)*.
- **Actions déjà identifiées pour le Sprint 2 :**
  - Aligner le Hero de `home.blade.php` avec la maquette validée au Sprint 0 (`bg-indigo-950`, indicateurs clés).
  - Lancer la planification de `US-02` et `US-03` selon [backlog-refinement-s2.md](../scrum/backlog-refinement-s2.md).
  - Fermer et pousser les Issues `#20`, `#21` et `#22` après relecture.
