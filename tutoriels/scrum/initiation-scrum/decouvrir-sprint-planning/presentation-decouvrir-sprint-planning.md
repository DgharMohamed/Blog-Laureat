---
marp: true
theme: default
paginate: true
size: 16:9
---

# Planification et suivi d’un Sprint
## Plateforme d’offres d’emploi et de stage

**D’un objectif commun à un suivi quotidien visible**

---

## Plan de la présentation

1. Définir le **Sprint Goal** et le **Sprint Backlog**.
2. Découper les User Stories en tâches techniques (`1–3 h`).
3. Suivre l’avancement sur un tableau **Kanban** avec limites WIP.
4. Utiliser le **Daily Scrum** pour détecter et lever les blocages.

---

## Le rôle du Sprint Planning

Au début du Sprint, l’équipe :

- Vérifie que les User Stories sélectionnées respectent la **DoR**.
- Formule un **Sprint Goal** clair et mesurable.
- Construit le **Sprint Backlog** avec des tâches courtes (**1 à 3 heures**).

---

## Sprint Goal proposé

> **Permettre aux étudiants et jeunes diplômés de consulter les offres d’emploi et de stage disponibles et de les filtrer par domaine professionnel et par type.**

Le Sprint Goal donne le cap : l’équipe peut ajuster ses tâches sans perdre l’objectif de valeur utilisateur.

---

## User Stories sélectionnées (`Must`)

- **`US1` — Consulter la liste des offres**  
  Afficher les offres disponibles (intitulé, type, domaine) et gérer la liste vide.

- **`US2` — Filtrer les offres par domaine et par type**  
  Filtrer dynamiquement par domaine professionnel et type (`emploi` / `stage`) avec un message si aucun résultat.

---

## Les 3 tâches techniques découpées

| Tâche | Description | Estimation |
| --- | --- | --- |
| **Tâche 1 (`US1`)** | Récupérer les offres via l’API / fichier JSON (`GET`) | 2 h |
| **Tâche 2 (`US1`)** | Créer la vue liste responsive des offres + état vide | 3 h |
| **Tâche 3 (`US2`)** | Implémenter le filtrage par domaine et par type + message aucun résultat | 3 h |

---

## Tableau Kanban et limites WIP

| À faire (WIP 3) | En cours (WIP 2) | En revue (WIP 2) | Terminé |
| --- | --- | --- | --- |
| Tâche 3 — Filtrage | Tâche 2 — Vue liste | Tâche 1 — API `GET` | Tâches validées (DoD) |

Quand une colonne atteint sa limite WIP, l’équipe aide à **terminer ou débloquer** les tâches actives avant d’en démarrer une nouvelle.

---

## Daily Scrum : 3 questions en 15 minutes

1. Qu’ai-je accompli vers le Sprint Goal ?
2. Que vais-je faire aujourd’hui ?
3. Y a-t-il un blocage ?

> Le débogage détaillé se fait **juste après** le Daily Scrum avec les personnes concernées.

---

## Exemple de blocage résolu

- **Blocage :** Les offres utilisent `domaine_id` tandis que le filtre compare `nom`, donc aucun résultat ne s’affiche.
- **Action :** Aligner le contrat de données juste après le Daily Scrum, corriger le filtre et tester les cas normal, combiné et sans résultat.

---

## Critères de fin du Sprint (DoD)

- Affichage de la liste des offres et gestion de l’état vide.
- Filtrage fonctionnel par domaine et par type avec gestion « aucun résultat ».
- Interface responsive sur mobile et ordinateur.
- Code testé, relu et intégré sans erreur.
