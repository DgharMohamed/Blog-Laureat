# Fiche de synthèse — Planification et suivi d’un Sprint

## 1. Définitions simples

- **Sprint Planning :** réunion au début du Sprint pour choisir l’objectif, sélectionner les stories et découper les tâches.
- **Sprint Goal :** objectif principal à atteindre à la fin du Sprint.
- **Sprint Backlog :** liste des stories et des tâches choisies pour le Sprint en cours.
- **Kanban :** tableau en colonnes (**À faire → En cours → En revue → Terminé**) pour suivre l’avancement chaque jour.
- **Règle 1–3 h :** chaque tâche technique doit durer entre 1 et 3 heures (sinon on la découpe).
- **Daily Scrum :** point quotidien de 15 minutes (*fait hier / prévu aujourd’hui / blocages*).

---

## 2. Exemple sur le Projet Technique — Plateforme d’offres d’emploi et de stage

### Sprint Goal
> **Permettre aux jeunes diplômés de consulter la liste des offres et de les filtrer par domaine et par type.**

### Les 3 tâches découpées (à partir de `US1` et `US2`)

1. **Tâche 1 (`US1` — `2 h`) :** Charger les offres depuis l’API / fichier JSON (`GET`).
2. **Tâche 2 (`US1` — `3 h`) :** Créer la vue liste des offres responsive + message si liste vide.
3. **Tâche 3 (`US2` — `3 h`) :** Ajouter les filtres par domaine et par type + message « aucun résultat ».

---

## 3. Suivi sur le tableau Kanban (avec limites WIP)

| À faire (max 3) | En cours (max 2) | En revue (max 2) | Terminé |
| --- | --- | --- | --- |
| Tâche 3 — Filtrage (`3 h`) | Tâche 2 — Vue liste (`3 h`) | Tâche 1 — API `GET` (`2 h`) | Tâches validées (DoD) |

> Si une colonne atteint sa limite **WIP**, on aide à finir les tâches en cours avant d’en commencer une nouvelle.

---

## 4. Exemple de blocage en Daily Scrum

- **Blocage (Jour 2) :** les offres utilisent `domaine_id` alors que le filtre cherche `nom`, donc aucun résultat ne s’affiche.
- **Solution :** on note le blocage sur le Kanban, puis juste après le Daily Scrum on aligne le nom du champ et on reteste les filtres.

---

## 5. Critères de fin du Sprint (DoD)

- Liste des offres affichée + cas « liste vide » géré.
- Filtrage par domaine et type fonctionnel + message « aucun résultat ».
- Interface lisible sur mobile et ordinateur.
- Code testé, relu et intégré sans erreur.
