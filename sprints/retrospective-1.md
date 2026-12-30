# Rétrospective du Sprint 1

## 1. Fiche d'identification

- **Projet :** Blog des Lauréats
- **Sprint évalué :** Sprint 1 — Socle persistant et consultation publique d'un article (`US-01`)
- **Date :** 2026-12-30
- **Participants :** Dghar Mohamed (Apprenant) et Formateur référent (Product Owner) *(validation de séance à confirmer)*
- **Documents associés :** [sprint-1.md](./sprint-1.md), [pv-review-1.md](./pv-review-1.md), [rapport-dod-sprint-1.md](../docs/qualite/rapport-dod-sprint-1.md), [backlog-refinement-s2.md](../scrum/backlog-refinement-s2.md)

## 2. Analyse selon les quatre piliers

### Ce qui a fonctionné

- L'architecture **MVC + Couche Service** (`ADR-01`) a été respectée de bout en bout : `HomeController` et `ArticleController` délèguent toute la logique Eloquent à `ArticleService`.
- Le découpage en 17 Issues GitHub (`#6` à `#22`) a permis des commits atomiques et traçables avec `Closes #<numéro>` sur toutes les tâches `#6` à `#19`.
- La couverture de tests automatisés est solide et vérifiée : **15 tests PHPUnit / 46 assertions** au vert (dont l'isolation MySQL `blog_laureats_test` et le temps de lecture) et build Vite réussi en `308 ms`.
- La révision finale inspirée du parcours de référence a ajouté `ArticleService::calculateReadingTime()`, simplifié `ArticleService` et complété les tests d'isolation BDD.

### Ce qui a freiné

- Quelques écarts visuels (section Hero en `bg-white` sans indicateurs clés) n'ont pas été vérifiés systématiquement face à la maquette Sprint 0 (`bg-indigo-950`) avant la fin du développement.
- Le test dédié `DatabaseConnectionTest` et la méthode `calculateReadingTime()` dans `ArticleService` manquaient initialement lors de la première passe.
- Les livrables de clôture Scrum (`#20` à `#22` : DoD, Review, test utilisateur, refinement S2, rétrospective) ont été finalisés en fin de cycle plutôt qu'alimentés au fil de l'eau.
- Le fichier de présentation [presentation-sprint1.md](../presentation/presentation-sprint1.md) contient encore un gabarit non renseigné (hors sujet « Online competition platform »).

### Ce qu'on a appris

- Comparer chaque vue Blade à la maquette et à l'UI Kit avant la fin du sprint évite les écarts UX tardifs lors de la Sprint Review.
- Les tests automatisés doivent aussi vérifier l'environnement de test lui-même (`SELECT DATABASE()`).
- Réutiliser une méthode métier unique (`calculateReadingTime()` dans `ArticleService`) améliore l'alignement avec les tutoriels (`T.321.131`) et facilite les tests unitaires.

### Opportunités

- Formaliser une checklist de revue visuelle maquette / Blade avant chaque Sprint Review.
- Mettre à jour le rapport DoD et le diaporama de présentation progressivement dès qu'une série d'Issues est terminée.
- Préparer la normalisation `Category` / `Article` (diagramme de classes itération 2) dès le début du Sprint 2.

## 3. Actions d'amélioration pour le Sprint 2

### Action 1 — Contrôle visuel maquette / implémentation avant Review

- **Responsable :** Dghar Mohamed (validation avec le Product Owner).
- **Mise en œuvre :** vérifier systématiquement chaque écran développé face à la maquette validée (Hero, palette, espacements, mobile `375 px`, états vides).
- **Critère de mesure :** 100 % des écrans livrés au Sprint 2 possèdent une ligne de comparaison dans le rapport de test utilisateur.

### Action 2 — Maintenir la traçabilité Git (`Closes #`) et les tests cas limites

- **Responsable :** Dghar Mohamed.
- **Mise en œuvre :** conserver les commits conventionnels liés aux Issues et ajouter systématiquement les tests de dates futures, de doublons, d'états vides et d'accès non autorisés.
- **Critère de mesure :** 100 % des Issues fermées au Sprint 2 sont liées à un commit `Closes #<numéro>` et `php artisan test` passe au vert avant chaque push.

### Action 3 — Renseigner la DoD et la présentation au fil du sprint

- **Responsable :** Dghar Mohamed.
- **Mise en œuvre :** compléter le rapport DoD et remplacer le gabarit de présentation dès le milieu du sprint pour éviter l'accumulation en clôture.
- **Critère de mesure :** rapport DoD, test utilisateur et diaporama prêts avant la séance de Sprint Review 2.

### Action 4 — Documenter les évolutions de schéma (`Iteration 2`)

- **Responsable :** Dghar Mohamed.
- **Mise en œuvre :** mettre à jour `uml-classes-iteration-2.md` lors de l'introduction de l'entité `Category` (liée à `Article`) en Sprint 2.
- **Critère de mesure :** diagramme de classes itération 2 cohérent avec les migrations Laravel et `CategoryService`.

## 4. Engagement pour le Sprint 2

Le Sprint 2 démarre par le prototypage des maquettes S2 (`US-02`, `US-03A`, `US-03B`) et la mise en conformité du Hero d'accueil avec la maquette Sprint 0, avant de développer le carrousel, le filtrage par catégorie et le CRUD `/admin/categories`.
