# Rétrospective 0 — Blog des Lauréats

## 1. Identification

- **Projet :** Blog des Lauréats
- **Sprint :** Sprint 0 — Cadrage, Design et Socle Laravel
- **Apprenant :** Dghar Mohamed

## 2. Bilan du Sprint (Les 4 points clés)

- **Ce qui a bien fonctionné :**
  - La progression entre le cadrage, les cartes d’empathie, les Personas, le User Flow et la maquette HTML a permis de valider le design avant de coder.
  - L’installation de Laravel 13 avec MySQL (`blog_laureats` et `blog_laureats_test`) et les premiers tests PHPUnit ont sécurisé la base technique dès le départ.
- **Ce qui a posé difficulté :**
  - Quelques lenteurs et blocages techniques lors de l’installation des dépendances Composer et Vite sur le poste local.
  - La configuration par défaut de `phpunit.xml` utilisait SQLite en mémoire ; il a fallu l’adapter pour utiliser `.env.testing` sous MySQL.
- **Ce que j’ai appris :**
  - Rédiger des fiches simples, vérifier les liens relatifs et préparer le User Flow et l’UI Kit avant le code fait gagner beaucoup de temps.
  - Conserver le dossier natif `src/tests/` simplifie l’exécution des tests avec PHPUnit et VS Code Test Explorer.
- **Opportunités d’amélioration :**
  - Écrire systématiquement les tests Feature et Unit dès chaque nouvelle fonctionnalité ajoutée en Sprint 1.

## 3. Plan d’actions concrètes pour le Sprint 1

- **Action 1 — Contrôler les documents et les liens :**
  - **Responsable :** Dghar Mohamed.
  - **Critère de réussite :** des documents simples, lisibles et sans aucun lien relatif cassé lors de la Sprint Review 1.
- **Action 2 — Tester chaque route et règle métier avec PHPUnit :**
  - **Responsable :** Dghar Mohamed.
  - **Critère de réussite :** garder les contrôleurs légers, isoler la logique dans des services et couvrir chaque cas normal et erreur `404` par un test au vert.
- **Action 3 — Commiter et vérifier régulièrement :**
  - **Responsable :** Dghar Mohamed.
  - **Critère de réussite :** exécuter `php artisan test` et `npm run build` puis faire un commit clair après chaque tâche terminée.

## 4. Règles retenues pour le Sprint 1

- Respecter l’ordre Scrum (réalisation des tâches puis bilan en fin de sprint).
- Toujours vérifier `php artisan test` et le rendu responsive (mobile et ordinateur) avant de valider une User Story.
