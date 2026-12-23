# Sprint 0 — Cadrage et Maquette de la Page d’Accueil

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** S0 — Cadrage et Maquette de la Page d’Accueil
- **Apprenant :** Dghar Mohamed
- **Product Owner :** Formateur référent (ES-SARRAJ Fouad)

## 2. Objectif

Préparer les bases du projet avant de coder les fonctionnalités :
- Comprendre les besoins des utilisateurs du blog.
- Définir les fonctionnalités principales et organiser le Product Backlog.
- Concevoir le parcours utilisateur, l’UI Kit et la maquette de la page d’accueil.
- Installer Laravel 13, connecter MySQL et vérifier l’environnement avec un premier test PHPUnit.

## 3. Travail à réaliser

### 3.1. Préparation du projet
- Organiser le dépôt Git, les branches et la structure des dossiers (`docs/`, `scrum/`, `sprints/`, `tutoriels/`, `src/`).
- Présenter le projet et le rôle des outils de la stack technique.

### 3.2. Étude des utilisateurs et fonctionnalités
- Réaliser les cartes d’empathie et les fiches Personas (`Youssef`, `Sara`, `Karim`).
- Rédiger la Vision Produit et construire le Product Backlog initial priorisé avec MoSCoW.

### 3.3. Conception de l’interface
- Dessiner le User Flow de la page d’accueil et définir l’UI Kit avec Tailwind CSS.
- Créer une maquette HTML interactive (`docs/conception/maquettes/index.html`) adaptée aux écrans ordinateur et mobile.

### 3.4. Préparation technique
- Installer Laravel 13 dans `src/` et configurer les deux bases MySQL (`blog_laureats` et `blog_laureats_test`).
- Créer la route `/hello` et vérifier son fonctionnement avec `HelloWorldTest` sous PHPUnit.

## 4. Productions attendues

### Documentation
- Fiche du Sprint 0 ([sprint-0.md](./sprint-0.md))
- Cadrage et stack technique ([note-cadrage.md](../docs/cadrage/note-cadrage.md), [stack-technique.md](../docs/cadrage/stack-technique.md))
- Analyse et produit ([vision-produit.md](../docs/produit/vision-produit.md), [empathie.md](../docs/analyse/empathie.md), [personas.md](../docs/analyse/personas.md))
- Product Backlog initial ([product-backlog.md](../scrum/product-backlog.md))
- Conception et maquette ([user-flow.md](../docs/conception/user-flow.md), [ui-kit.md](../docs/conception/ui-kit.md), [maquettes/index.html](../docs/conception/maquettes/index.html))

### Application
- Environnement Laravel 13 prêt avec MySQL connecté et migrations exécutées sur les deux bases.
- Route `/hello` fonctionnelle et suite de tests `php artisan test` au vert.

## 5. Vérification du travail

À la fin du Sprint 0, vérifier que :
- Le dépôt Git est propre et toute la documentation de départ est complète.
- Les besoins des utilisateurs et les User Stories du Product Backlog sont clairs.
- La maquette de la page d’accueil fonctionne sur ordinateur et sur mobile.
- La page `/hello` répond sans erreur et les tests PHPUnit réussissent.

## 6. Bilan

- **Travail réalisé :** cadrage, analyse utilisateurs, Product Backlog, User Flow, UI Kit, maquette d’accueil, installation Laravel/MySQL et tests PHPUnit validés.
- **Travail restant :** démarrage des fonctionnalités du Sprint 1 (à partir de `US-01`).
- **Difficultés rencontrées :** configuration des dépendances Composer/Vite en local et réglage de `phpunit.xml` pour pointer vers `.env.testing` sous MySQL.
