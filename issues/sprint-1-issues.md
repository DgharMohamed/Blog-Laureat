# Issues du Sprint 1 — US-01

Ce fichier rassemble les 17 Issues publiées sur GitHub (`#6` à `#22`) pour **US-01**, alignées avec [sprint-1.md](../sprints/sprint-1.md).

## Labels créés sur GitHub

| Label | Rôle |
| --- | --- |
| `sprint-1` | Tâches du Sprint 1 |
| `us-01` | Tâches rattachées à `US-01` |
| `conception` | Axe Conception (ADR-01, UML) |
| `base-de-donnees` | Axe Base de données |
| `back-end` | Axe Back-end |
| `front-end` | Axe Front-end |
| `tests` | Axe Tests automatisés |
| `cloture` | Axe Clôture (DoD, Review, Rétrospective) |

---

## 1. Conception (UML, ADR-01)

### [#6](https://github.com/DgharMohamed/Blog-Laureat/issues/6) — `[US-01][Conception] Rédiger l'ADR-01 : architecture MVC + Couche Service`
- **Labels** : `sprint-1`, `us-01`, `conception`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).
> En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.

**Travail à faire**
- [ ] Comprendre les responsabilités de l'architecture MVC.
- [ ] Choisir l'architecture **MVC + Couche Service** (Contrôleur mince -> Classe Service).
- [ ] Rédiger la décision dans l'ADR-01 (contexte, décision, alternatives, conséquences).

**Critères d'acceptation**
- L'ADR-01 est rédigé et versionné dans le dépôt.
- La décision distingue clairement les responsabilités Contrôleur / Service / Modèle / Vue et justifie le chargement côté serveur via Laravel/Eloquent.

**Definition of Done**
- [ ] Documentation relue et conforme.
- [ ] Commit sur la branche `sprint-1` avec `Closes #6`.

**Commit** : `docs(adr): rédiger ADR-01 architecture MVC + couche service (Closes #6)`

---

### [#7](https://github.com/DgharMohamed/Blog-Laureat/issues/7) — `[US-01][Conception] Modéliser les diagrammes UML de l'itération 1 (contexte, cas d'utilisation, classes)`
- **Labels** : `sprint-1`, `us-01`, `conception`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).
> En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.

**Travail à faire**
- [ ] Tracer le diagramme de contexte (Itération 1).
- [ ] Modéliser les cas d'utilisation par acteur et pour le Sprint 1.
- [ ] Modéliser le diagramme de classes statique (incluant `Article` et ses relations utiles à la lecture).

**Critères d'acceptation**
- Le parcours de lecture d'un article publié par le visiteur/lecteur est clairement représenté.
- Les diagrammes UML Mermaid sont versionnés et lisibles dans le dépôt.

**Definition of Done**
- [ ] Diagrammes relus et cohérents avec l'ADR-01 et le périmètre de `US-01`.
- [ ] Commit sur la branche `sprint-1` avec `Closes #7`.

**Commit** : `docs(uml): modéliser contexte, cas d'utilisation et classes itération 1 (Closes #7)`

---

## 2. Base de données

### [#8](https://github.com/DgharMohamed/Blog-Laureat/issues/8) — `[US-01][Base de données] Configurer MySQL et créer la migration articles`
- **Labels** : `sprint-1`, `us-01`, `base-de-donnees`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Vérifier ou configurer l'accès MySQL dans `.env` et `config/database.php`.
- [ ] Créer la migration de la table `articles` (titre, slug, auteur, contenu, statut, date de publication, etc.).
- [ ] Exécuter la migration et vérifier la structure de la table.

**Critères d'acceptation**
- La migration `articles` s'exécute sans erreur (`php artisan migrate`).
- La table contient les colonnes nécessaires à l'affichage d'un article publié complet et à la distinction des statuts.
- La migration est réversible (`php artisan migrate:rollback`).

**Definition of Done**
- [ ] Migration testée sur la base MySQL locale.
- [ ] Commit sur la branche `sprint-1` avec `Closes #8`.

**Commit** : `feat(db): créer la migration articles (Closes #8)`

---

### [#9](https://github.com/DgharMohamed/Blog-Laureat/issues/9) — `[US-01][Base de données] Créer le modèle Eloquent Article (fillable, casts, scope)`
- **Labels** : `sprint-1`, `us-01`, `base-de-donnees`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Créer le modèle `Article` avec `$fillable` et `$casts`.
- [ ] Ajouter le scope Eloquent `published()` pour filtrer uniquement les articles publiés.
- [ ] Préparer les éventuelles relations nécessaires à l'affichage.

**Critères d'acceptation**
- Le modèle reflète fidèlement la migration `articles`.
- Le scope `published()` exclut les articles **brouillon**, **en attente** et **archivé**.

**Definition of Done**
- [ ] Modèle vérifié avec la base MySQL locale (ex. Tinker ou tests).
- [ ] Commit sur la branche `sprint-1` avec `Closes #9`.

**Commit** : `feat(model): créer le modèle Article avec fillable, casts et scope (Closes #9)`

---

### [#10](https://github.com/DgharMohamed/Blog-Laureat/issues/10) — `[US-01][Base de données] Générer les articles de test avec ArticleFactory et ArticleSeeder`
- **Labels** : `sprint-1`, `us-01`, `base-de-donnees`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Créer `ArticleFactory` avec des états (publié, brouillon, et si besoin en attente / archivé).
- [ ] Créer `ArticleSeeder` pour alimenter la base avec plusieurs articles publiés et des articles non publiés.
- [ ] Brancher `ArticleSeeder` dans `DatabaseSeeder`.

**Critères d'acceptation**
- Les données générées sont réalistes et reproductibles (`php artisan migrate:fresh --seed`).
- La base contient suffisamment d'articles publiés pour tester la pagination, ainsi que des articles non publiés pour tester le rejet 404.

**Definition of Done**
- [ ] Seeding exécuté sans erreur sur MySQL locale.
- [ ] Commit sur la branche `sprint-1` avec `Closes #10`.

**Commit** : `feat(seed): ajouter ArticleFactory et ArticleSeeder (Closes #10)`

---

## 3. Back-end

### [#11](https://github.com/DgharMohamed/Blog-Laureat/issues/11) — `[US-01][Back-end] Créer ArticleService (lecture et pagination des articles publiés)`
- **Labels** : `sprint-1`, `us-01`, `back-end`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Créer la classe `ArticleService` dans `app/Services/`.
- [ ] Implémenter la récupération paginée des articles publiés (les plus récents en premier).
- [ ] Implémenter la récupération d'un article publié par son identifiant/slug avec erreur 404 si introuvable ou non publié.

**Critères d'acceptation**
- Toute la logique de requête Eloquent liée à la lecture est isolée dans `ArticleService`.
- Les articles **brouillon**, **en attente** et **archivé** ne sont jamais retournés publiquement.

**Definition of Done**
- [ ] Architecture conforme à l'ADR-01 (Contrôleur mince -> Classe Service).
- [ ] Commit sur la branche `sprint-1` avec `Closes #11`.

**Commit** : `feat(service): créer ArticleService pour la lecture des articles (Closes #11)`

---

### [#12](https://github.com/DgharMohamed/Blog-Laureat/issues/12) — `[US-01][Back-end] Créer HomeController, ArticleController et les routes`
- **Labels** : `sprint-1`, `us-01`, `back-end`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Créer `HomeController` (délègue à `ArticleService` pour l'accueil).
- [ ] Créer `ArticleController` (délègue à `ArticleService` pour le détail d'un article).
- [ ] Déclarer les routes nommées dans `routes/web.php`.

**Critères d'acceptation**
- Les contrôleurs restent minces et injectent `ArticleService`.
- Les routes nommées permettent de générer tous les liens avec `route()`.
- Une URL d'article inexistant ou non publié renvoie un statut HTTP `404`.

**Definition of Done**
- [ ] Routes vérifiées via `php artisan route:list`.
- [ ] Commit sur la branche `sprint-1` avec `Closes #12`.

**Commit** : `feat(routes): créer HomeController, ArticleController et les routes (Closes #12)`

---

## 4. Front-end

### [#13](https://github.com/DgharMohamed/Blog-Laureat/issues/13) — `[US-01][Front-end] Créer le layout Blade maître et compiler les assets`
- **Labels** : `sprint-1`, `us-01`, `front-end`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Créer le layout maître Blade (`resources/views/layouts/app.blade.php`) fidèle à l'UI Kit.
- [ ] Intégrer l'en-tête, la navigation, la zone `@yield('content')` et le pied de page.
- [ ] Compiler les assets frontend avec Vite (`npm run build`).

**Critères d'acceptation**
- Le layout est responsive (mobile et desktop) et reprend les styles de l'UI Kit.
- La compilation des assets se termine sans erreur.

**Definition of Done**
- [ ] Rendu de base vérifié dans le navigateur.
- [ ] Commit sur la branche `sprint-1` avec `Closes #13`.

**Commit** : `feat(ui): créer le layout Blade maître et compiler les assets (Closes #13)`

---

### [#14](https://github.com/DgharMohamed/Blog-Laureat/issues/14) — `[US-01][Front-end] Créer la page d'accueil avec @forelse et route()`
- **Labels** : `sprint-1`, `us-01`, `front-end`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Créer la vue `home.blade.php` étendant le layout maître.
- [ ] Afficher la liste des articles publiés avec `@forelse` et un message propre si la liste est vide (`@empty`).
- [ ] Générer chaque lien vers le détail de l'article avec `route()`.

**Critères d'acceptation**
- Seuls les articles publiés s'affichent sur la page d'accueil.
- Un état vide lisible est prévu si aucun article n'est publié.
- L'affichage est responsive sur mobile et desktop.

**Definition of Done**
- [ ] Navigation accueil -> détail vérifiée dans le navigateur.
- [ ] Commit sur la branche `sprint-1` avec `Closes #14`.

**Commit** : `feat(ui): créer la page d'accueil avec @forelse et route() (Closes #14)`

---

### [#15](https://github.com/DgharMohamed/Blog-Laureat/issues/15) — `[US-01][Front-end] Créer la page de détail d'un article et la page d'erreur 404`
- **Labels** : `sprint-1`, `us-01`, `front-end`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Créer la vue de détail (`articles/show.blade.php`) affichant titre, auteur, date de publication et contenu complet (ainsi que catégorie/tags s'ils sont disponibles).
- [ ] Ajouter un lien de retour vers l'accueil via `route()`.
- [ ] Créer la page d'erreur `errors/404.blade.php` personnalisée et claire.

**Critères d'acceptation**
- Un article publié s'affiche en entier sur sa page de détail.
- Un article inexistant ou non publié renvoie la page 404 personnalisée.
- La page respecte l'UI Kit et reste lisible sur mobile et desktop.

**Definition of Done**
- [ ] Parcours de lecture `US-01` vérifié de bout en bout.
- [ ] Commit sur la branche `sprint-1` avec `Closes #15`.

**Commit** : `feat(ui): créer la page de détail d'un article et la page 404 (Closes #15)`

---

### [#16](https://github.com/DgharMohamed/Blog-Laureat/issues/16) — `[US-01][Front-end] Ajouter la pagination sur la page d'accueil`
- **Labels** : `sprint-1`, `us-01`, `front-end`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Afficher les liens de pagination (`links()`) sur `home.blade.php`.
- [ ] Harmoniser le style de la pagination avec le layout et l'UI Kit.

**Critères d'acceptation**
- Les articles publiés sont répartis sur plusieurs pages si leur nombre dépasse la limite par page.
- Les liens suivant/précédent et numéros de page fonctionnent sans erreur.

**Definition of Done**
- [ ] Pagination testée sur desktop et mobile.
- [ ] Commit sur la branche `sprint-1` avec `Closes #16`.

**Commit** : `feat(ui): ajouter la pagination sur la page d'accueil (Closes #16)`

---

## 5. Tests

### [#17](https://github.com/DgharMohamed/Blog-Laureat/issues/17) — `[US-01][Tests] Préparer la base de test avec RefreshDatabase`
- **Labels** : `sprint-1`, `us-01`, `tests`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Vérifier la configuration PHPUnit (`.env.testing` / `phpunit.xml`) pour isoler la base de test.
- [ ] Activer `RefreshDatabase` sur les classes de test qui accèdent à la base de données.

**Critères d'acceptation**
- Les tests s'exécutent dans une base dédiée sans modifier la base de développement.
- `php artisan test` s'exécute proprement.

**Definition of Done**
- [ ] Base de test isolée et vérifiée.
- [ ] Commit sur la branche `sprint-1` avec `Closes #17`.

**Commit** : `test(db): configurer la base de test avec RefreshDatabase (Closes #17)`

---

### [#18](https://github.com/DgharMohamed/Blog-Laureat/issues/18) — `[US-01][Tests] Écrire le test unitaire ArticleServiceTest`
- **Labels** : `sprint-1`, `us-01`, `tests`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Tester la pagination des articles publiés via `ArticleService`.
- [ ] Vérifier l'exclusion des articles non publiés (**brouillon**, **en attente**, **archivé**).
- [ ] Vérifier le comportement lors de la recherche d'un article absent ou non publié.

**Critères d'acceptation**
- Les tests couvrent le cas nominal et les cas refusés/absents.
- Tous les tests de `ArticleServiceTest` passent au vert.

**Definition of Done**
- [ ] `php artisan test --filter=ArticleServiceTest` au vert.
- [ ] Commit sur la branche `sprint-1` avec `Closes #18`.

**Commit** : `test(unit): écrire ArticleServiceTest (Closes #18)`

---

### [#19](https://github.com/DgharMohamed/Blog-Laureat/issues/19) — `[US-01][Tests] Écrire le test Feature ArticleConsultationTest`
- **Labels** : `sprint-1`, `us-01`, `tests`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Tester l'affichage des articles publiés sur la page d'accueil (et l'exclusion des non publiés).
- [ ] Tester la consultation complète d'un article **publié** (statut `200`, titre, auteur, date et contenu visibles).
- [ ] Tester le rejet `404` pour un article **brouillon**, **en attente**, **archivé** ou une URL inexistante.

**Critères d'acceptation**
- Au moins un test positif couvre la lecture complète d'un article publié.
- Les statuts non publics et les URLs inconnues renvoient `404`.
- Tous les tests ciblés passent au vert.

**Definition of Done**
- [ ] Suite complète `php artisan test` au vert.
- [ ] Commit sur la branche `sprint-1` avec `Closes #19`.

**Commit** : `test(feature): écrire ArticleConsultationTest (Closes #19)`

---

## 6. Clôture (DoD, Review, Rétrospective)

### [#20](https://github.com/DgharMohamed/Blog-Laureat/issues/20) — `[US-01][Clôture] Contrôler la DoD et rédiger le rapport DoD du Sprint 1`
- **Labels** : `sprint-1`, `us-01`, `cloture`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Vérifier chaque point de la Definition of Done du Sprint 1.
- [ ] Rédiger le rapport de contrôle DoD du Sprint 1 avec les preuves (tests, rendu responsive, commits).

**Critères d'acceptation**
- Chaque critère DoD est validé ou assorti d'une action corrective explicite.
- Le rapport DoD est versionné dans le dépôt.

**Definition of Done**
- [ ] Rapport relu et cohérent avec les livrables produits.
- [ ] Commit sur la branche `sprint-1` avec `Closes #20`.

**Commit** : `docs(dod): rédiger le rapport DoD du Sprint 1 (Closes #20)`

---

### [#21](https://github.com/DgharMohamed/Blog-Laureat/issues/21) — `[US-01][Clôture] Animer la Sprint Review 1 et tester l'application`
- **Labels** : `sprint-1`, `us-01`, `cloture`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Démontrer la page d'accueil, la lecture complète d'un article publié et l'erreur 404 au Product Owner.
- [ ] Rédiger le PV de Sprint Review 1 avec les retours observés et la décision de validation.

**Critères d'acceptation**
- Les résultats de la démonstration et les retours du Product Owner sont consignés.
- Les éventuelles actions restantes sont identifiées.

**Definition of Done**
- [ ] PV de Sprint Review 1 versionné dans `sprints/`.
- [ ] Commit sur la branche `sprint-1` avec `Closes #21`.

**Commit** : `docs(review): documenter la Sprint Review 1 (Closes #21)`

---

### [#22](https://github.com/DgharMohamed/Blog-Laureat/issues/22) — `[US-01][Clôture] Affiner le backlog du Sprint 2 et animer la Rétrospective 1`
- **Labels** : `sprint-1`, `us-01`, `cloture`

**Contexte**
Tâche technique du **Sprint 1** rattachée à **US-01 — Lire un article publié complet** (Epic 1, 2 pts).

**Travail à faire**
- [ ] Affiner les User Stories candidates pour le Sprint 2 (`backlog refinement`).
- [ ] Animer et rédiger la Rétrospective 1 (ce qui a bien fonctionné, difficultés, apprentissages, plan d'actions concrètes).

**Critères d'acceptation**
- La rétrospective liste des actions concrètes pour le Sprint 2.
- Les éléments du backlog du Sprint 2 sont prêts à être planifiés.

**Definition of Done**
- [ ] Documents de clôture versionnés dans le dépôt.
- [ ] Commit sur la branche `sprint-1` avec `Closes #22`.

**Commit** : `docs(retro): animer la rétrospective 1 et affiner le backlog S2 (Closes #22)`
