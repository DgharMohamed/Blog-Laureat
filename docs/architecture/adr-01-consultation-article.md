# ADR-01 — Architecture MVC + Couche Service pour la consultation d'un article (`US-01`)

- **Statut** : Accepté
- **Date** : 2026-12-23
- **Sprint** : Sprint 1 (`US-01` — Lire un article publié complet)
- **Décideur** : Dghar Mohamed (apprenant), validé dans le cadre pédagogique Solicode Tanger

---

## 1. Contexte

Dans le cadre de **US-01** (*« En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat »*), l'application **Blog des Lauréats** sous **Laravel 13 / MySQL** doit :

- Afficher sur la page d'accueil (`/`) la liste paginée des articles **publiés** uniquement.
- Afficher sur la page de détail (`/articles/{slug}`) l'article publié complet (titre, auteur, catégorie, tags, date de publication, temps de lecture, contenu).
- Rejeter tout article inexistant ou non public (**brouillon**, **en attente**, **archivé**) avec une page d'erreur **404** personnalisée.
- Rester simple à maintenir, facile à tester avec **PHPUnit** et prête à accueillir les fonctionnalités des prochains sprints (catégories, recherche, rédaction, modération, API).

---

## 2. Options envisagées

### Option A — MVC classique (requêtes Eloquent dans les contrôleurs)
- **Avantages** : rapide à écrire au départ, moins de fichiers.
- **Inconvénients** : contrôleurs qui grossissent vite, duplication des règles de filtrage (`publié`), logique métier difficile à tester unitairement sans passer par HTTP.

### Option B — Architecture 3 couches complète (Controller -> Service -> Repository -> Model)
- **Avantages** : découplage maximal vis-à-vis de l'ORM.
- **Inconvénients** : sur-ingénierie pour un projet de Sprint 1 reposant exclusivement sur Eloquent/MySQL ; multiplie les interfaces et le code répétitif.

### Option C — MVC + Couche Service (Contrôleur mince -> Classe Service -> Modèle Eloquent) ✅ *(retenue)*
- **Avantages** :
  - Séparation claire des responsabilités sans sur-ingénierie.
  - Contrôleurs minces et lisibles (`HomeController`, `ArticleController`).
  - Règles métier centralisées dans `ArticleService` (ex. exclusion systématique des statuts non publiés et pagination).
  - Testabilité directe de `ArticleService` via `ArticleServiceTest` (Unit) et du flux HTTP via `ArticleConsultationTest` (Feature).
  - Chargement côté serveur (SSR Blade + Eloquent) optimal pour la rapidité, le référencement et la sécurité des statuts non publics.

---

## 3. Décision

Nous adoptons l'architecture **MVC + Couche Service** avec rendu **Blade côté serveur** et persistance **MySQL via Eloquent** :

```mermaid
flowchart LR
    U["Lecteur (Navigateur)"] --> R["Routes web.php"]
    R --> C["Contrôleurs minces<br/>HomeController / ArticleController"]
    C --> S["Couche Service<br/>ArticleService"]
    S --> M["Modèle Eloquent<br/>Article (scopePublished)"]
    M --> DB[("MySQL<br/>articles")]
    C --> V["Vues Blade<br/>layouts/app, home, articles/show, errors/404"]
    V --> U
```

### Répartition stricte des responsabilités

| Couche | Classe / Fichier | Responsabilité |
| --- | --- | --- |
| **Routes** | `routes/web.php` | Associe les URLs nommées (`home`, `articles.show`) aux contrôleurs. |
| **Contrôleur** | `HomeController`, `ArticleController` | Reçoit la requête HTTP, délègue à `ArticleService`, retourne la vue Blade (aucune requête Eloquent directe). |
| **Service** | `app/Services/ArticleService.php` | Porte les règles métier de lecture : filtrage `publié`, tri décroissant, pagination, résolution par `slug` (`findOrFail` -> `404`). |
| **Modèle** | `app/Models/Article.php` | Représente la table `articles`, définit `$fillable`, `$casts`, `scopePublished()` et les accesseurs (`reading_time_minutes`). |
| **Vue** | `resources/views/**/*.blade.php` | Affiche les données HTML responsives avec Tailwind CSS et l'UI Kit, sans logique métier ni SQL. |

---

## 4. Conséquences

### Positives
- Code clair, évolutif et conforme aux bonnes pratiques Laravel.
- Garantie que les statuts **brouillon**, **en attente** et **archivé** sont filtrés en un seul point (`scopePublished()` + `ArticleService`).
- Couverture de tests rapide et fiable (Unit sur `ArticleService`, Feature sur les routes et codes `200`/`404`).

### À surveiller / Compromis
- Une classe supplémentaire (`ArticleService`) par domaine fonctionnel — acceptable et très bénéfique dès que le filtrage par catégorie, la recherche et la modération arriveront dans les prochains sprints.
