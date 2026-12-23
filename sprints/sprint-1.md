# Sprint 1 — Planification, découpage de US-01 et Issues GitHub

## 1. Cadre du Sprint

- **Projet** : Blog des Lauréats
- **Niveau d'encadrement** : Découvrir (Imiter)
- **Branche Git** : `sprint-1`
- **Durée** : Session de formation S1 — Création de la Page d'Accueil sous Laravel
- **Sprint Goal** : *Mettre en place les fondations de l'application Laravel (conception UML/ADR, base de données MySQL, back-end en couches, front-end Blade et tests PHPUnit) afin de permettre au lecteur de consulter la page d'accueil et de lire un article publié complet, avec une gestion propre de l'erreur 404.*

## 2. User Story prioritaire

### US-01 — Lire un article (Epic 1, 2 pts)

> **En tant que** lecteur, **je veux** lire un article publié complet **afin de** découvrir les conseils d'un lauréat.

**Critères d'acceptation :**

1. Un article publié est accessible depuis la page d'accueil via un lien généré avec `route()`.
2. La page de détail affiche le titre, l'auteur, la date de publication et le contenu complet (ainsi que la catégorie et les tags dès qu'ils sont pris en charge).
3. La page de détail est responsive (lisible sur mobile et desktop) et conforme à l'UI Kit.
4. Seuls les articles ayant le statut **publié** sont accessibles publiquement.
5. Les articles non publiés (**brouillon**, **en attente**, **archivé**) n'apparaissent pas sur l'accueil et renvoient une page d'erreur **404** personnalisée en accès direct, tout comme une URL inexistante.
6. La liste des articles publiés sur l'accueil est paginée.
7. Les tests unitaires et Feature couvrant la consultation et les règles d'accès passent (`php artisan test`).

## 3. Découpage de US-01 en tâches techniques (Issues GitHub)

Chaque tâche technique est publiée dans une **Issue GitHub** du dépôt [DgharMohamed/Blog-Laureat](https://github.com/DgharMohamed/Blog-Laureat/issues) avec les labels `sprint-1` et `us-01`, ainsi qu'un label d'axe (`conception`, `base-de-donnees`, `back-end`, `front-end`, `tests`, `cloture`). Chaque Issue est fermée automatiquement par le commit de sa tâche grâce à `Closes #<numéro>`.

Les modèles détaillés se trouvent dans [sprint-1-issues.md](../issues/sprint-1-issues.md).

### 3.1 Conception (UML, ADR-01)

| Issue | Tâche technique | Message de commit |
| --- | --- | --- |
| [#6](https://github.com/DgharMohamed/Blog-Laureat/issues/6) | Rédiger l'ADR-01 : architecture MVC + Couche Service | `docs(adr): rédiger ADR-01 architecture MVC + couche service (Closes #6)` |
| [#7](https://github.com/DgharMohamed/Blog-Laureat/issues/7) | Modéliser les diagrammes UML de l'itération 1 (contexte, cas d'utilisation, classes) | `docs(uml): modéliser contexte, cas d'utilisation et classes itération 1 (Closes #7)` |

### 3.2 Base de données

| Issue | Tâche technique | Message de commit |
| --- | --- | --- |
| [#8](https://github.com/DgharMohamed/Blog-Laureat/issues/8) | Configurer MySQL et créer la migration `articles` | `feat(db): créer la migration articles (Closes #8)` |
| [#9](https://github.com/DgharMohamed/Blog-Laureat/issues/9) | Créer le modèle Eloquent `Article` (`fillable`, `casts`, `scope`) | `feat(model): créer le modèle Article avec fillable, casts et scope (Closes #9)` |
| [#10](https://github.com/DgharMohamed/Blog-Laureat/issues/10) | Générer les articles de test avec `ArticleFactory` et `ArticleSeeder` | `feat(seed): ajouter ArticleFactory et ArticleSeeder (Closes #10)` |

### 3.3 Back-end

| Issue | Tâche technique | Message de commit |
| --- | --- | --- |
| [#11](https://github.com/DgharMohamed/Blog-Laureat/issues/11) | Créer `ArticleService` (lecture et pagination des articles publiés) | `feat(service): créer ArticleService pour la lecture des articles (Closes #11)` |
| [#12](https://github.com/DgharMohamed/Blog-Laureat/issues/12) | Créer `HomeController`, `ArticleController` et les routes | `feat(routes): créer HomeController, ArticleController et les routes (Closes #12)` |

### 3.4 Front-end

| Issue | Tâche technique | Message de commit |
| --- | --- | --- |
| [#13](https://github.com/DgharMohamed/Blog-Laureat/issues/13) | Créer le layout Blade maître et compiler les assets | `feat(ui): créer le layout Blade maître et compiler les assets (Closes #13)` |
| [#14](https://github.com/DgharMohamed/Blog-Laureat/issues/14) | Créer la page d'accueil avec `@forelse` et `route()` | `feat(ui): créer la page d'accueil avec @forelse et route() (Closes #14)` |
| [#15](https://github.com/DgharMohamed/Blog-Laureat/issues/15) | Créer la page de détail d'un article et la page d'erreur 404 | `feat(ui): créer la page de détail d'un article et la page 404 (Closes #15)` |
| [#16](https://github.com/DgharMohamed/Blog-Laureat/issues/16) | Ajouter la pagination sur la page d'accueil | `feat(ui): ajouter la pagination sur la page d'accueil (Closes #16)` |

### 3.5 Tests

| Issue | Tâche technique | Message de commit |
| --- | --- | --- |
| [#17](https://github.com/DgharMohamed/Blog-Laureat/issues/17) | Préparer la base de test avec `RefreshDatabase` | `test(db): configurer la base de test avec RefreshDatabase (Closes #17)` |
| [#18](https://github.com/DgharMohamed/Blog-Laureat/issues/18) | Écrire le test unitaire `ArticleServiceTest` | `test(unit): écrire ArticleServiceTest (Closes #18)` |
| [#19](https://github.com/DgharMohamed/Blog-Laureat/issues/19) | Écrire le test Feature `ArticleConsultationTest` | `test(feature): écrire ArticleConsultationTest (Closes #19)` |

### 3.6 Clôture (DoD, Review, Rétrospective)

| Issue | Tâche technique | Message de commit |
| --- | --- | --- |
| [#20](https://github.com/DgharMohamed/Blog-Laureat/issues/20) | Contrôler la DoD et rédiger le rapport DoD du Sprint 1 | `docs(dod): rédiger le rapport DoD du Sprint 1 (Closes #20)` |
| [#21](https://github.com/DgharMohamed/Blog-Laureat/issues/21) | Animer la Sprint Review 1 et tester l'application | `docs(review): documenter la Sprint Review 1 (Closes #21)` |
| [#22](https://github.com/DgharMohamed/Blog-Laureat/issues/22) | Affiner le backlog du Sprint 2 et animer la Rétrospective 1 | `docs(retro): animer la rétrospective 1 et affiner le backlog S2 (Closes #22)` |

## 4. Definition of Done (DoD) du Sprint 1

Une tâche est considérée comme terminée lorsque :

- [x] Les 17 tâches techniques sont publiées en Issues GitHub (`#6` à `#22`) et reliées à `US-01`.
- [ ] Le code ou le document respecte l'architecture **MVC + Couche Service** (Contrôleur mince -> Classe Service) définie dans l'ADR-01.
- [ ] Le modèle et les données de test permettent de lire un article **publié** et de rejeter les statuts non publics (**brouillon**, **en attente**, **archivé**).
- [ ] La route publique applique le filtre de publication et renvoie une erreur **404** pour tout article absent ou non publié.
- [ ] Les vues affichent les informations attendues, respectent l'UI Kit et sont lisibles sur mobile et desktop.
- [ ] Les tests automatiques PHPUnit couvrent les accès autorisés et refusés et passent (`php artisan test`).
- [ ] La documentation (ADR, UML, DoD, comptes rendus) est à jour et versionnée.
- [ ] Chaque changement est commité sur la branche `sprint-1` avec `Closes #<numéro>` pour fermer l'Issue correspondante.
- [ ] La Sprint Review 1 est réalisée avec le Product Owner et la Rétrospective 1 enregistre les améliorations pour le Sprint 2.
