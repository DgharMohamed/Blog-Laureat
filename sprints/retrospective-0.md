# Rétrospective 0 — Blog des Lauréats

- **Projet :** Blog des Lauréats
- **Sprint :** Sprint 0

---

## 1. Bilan du Sprint

### Ce qui a bien fonctionné
- Enchaînement clair entre le cadrage, l’analyse (Empathie / Personas), le User Flow et la maquette HTML responsive.
- Mise en place d’un environnement Laravel 13 relié à deux bases MySQL séparées (`blog_laureats` et `blog_laureats_test`).
- Exécution des premiers tests automatisés PHPUnit (`php artisan test` au vert).

### Ce qui a posé difficulté
- Quelques blocages techniques lors de l’installation de Composer/Vite et de la configuration du mot de passe MySQL local.
- Nécessité d’adapter `phpunit.xml` pour qu’il utilise bien `.env.testing` sous MySQL au lieu de SQLite en mémoire.

### Ce que j’ai appris
- Préparer le User Flow et l’UI Kit avant de coder rend la conception des vues beaucoup plus rapide.
- Vérifier tôt la configuration de test (`.env.testing` et `phpunit.xml`) évite les erreurs en fin de Sprint.

---

## 2. Plan d’actions pour le Sprint 1

| Action concrète | Objectif | Critère de réussite |
| --- | --- | --- |
| **1. Écrire les tests Feature dès chaque nouvelle route** | Vérifier automatiquement chaque fonctionnalité livrée en Sprint 1 (à partir de `US-01`). | Chaque nouvelle route ou page dispose d’un test PHPUnit qui passe au vert. |
| **2. Commiter et pousser régulièrement après chaque étape** | Garder un historique propre sur Git et éviter d’accumuler les fichiers en attente. | Un commit clair par tâche/séquence sur la branche du Sprint. |
| **3. Vérifier chaque page sur mobile et ordinateur avant la Review** | Maintenir la qualité responsive de l’UI Kit tout au long du Sprint 1. | Aucun débordement visuel détecté lors de la Sprint Review 1. |
