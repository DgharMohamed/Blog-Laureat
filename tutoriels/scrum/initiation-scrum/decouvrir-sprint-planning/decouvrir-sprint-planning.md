# Fiche de synthèse — Planification et suivi d’un Sprint

## 1. Concepts clés

- **Sprint Planning :** réunion au début du Sprint durant laquelle l’équipe choisit l’objectif du Sprint, sélectionne les User Stories prêtes du Product Backlog et découpe le travail en tâches techniques.
- **Sprint Goal :** objectif principal et mesurable à atteindre à la fin du Sprint ; il donne une direction commune à l’équipe.
- **Sprint Backlog :** ensemble composé du Sprint Goal, des User Stories sélectionnées pour le Sprint en cours et du plan des tâches techniques pour les réaliser.
- **Kanban :** tableau en colonnes (par exemple **À faire → En cours → En revue → Terminé**) qui rend visible l’avancement quotidien du travail.
- **Règle des micro-tâches (1–3 heures) :** découper chaque User Story en petites tâches concrètes réalisables en quelques heures ; si une tâche dépasse 3 heures, il faut la diviser.
- **Daily Scrum :** court point quotidien de 15 minutes permettant aux Développeurs de suivre la progression vers le Sprint Goal et de signaler tout blocage.

---

## 2. Rôle du Sprint Planning, du Sprint Goal, du Sprint Backlog et du Kanban

### Le Sprint Planning
C’est le point de départ du Sprint. L’équipe vérifie que les User Stories sélectionnées respectent la **Definition of Ready (DoR)**, évalue sa capacité et s’accorde sur le travail à livrer.

### Le Sprint Goal
Le **Sprint Goal** exprime la **valeur utilisateur** à obtenir à la fin du Sprint, et non une simple liste de tâches. Si un imprévu survient, l’équipe peut ajuster ses tâches tout en gardant le Sprint Goal comme cap.

### Le Sprint Backlog
Le **Sprint Backlog** appartient aux Développeurs. Il rassemble les User Stories retenues et les tâches techniques découpées, mises à jour tout au long du Sprint.

### Le tableau Kanban et les limites WIP
Le **Kanban** permet à toute l’équipe de voir où se trouve chaque tâche :
- **À faire :** tâches prêtes et planifiées pour le Sprint.
- **En cours :** tâches activement développées.
- **En revue :** tâches terminées en attente de vérification ou de relecture.
- **Terminé :** tâches validées selon la Definition of Done (DoD).

Des **limites WIP (Work In Progress)** limitent le nombre de tâches simultanées dans une colonne (par exemple maximum `2` tâches **En cours**) afin de finir ce qui est commencé avant d’ouvrir une nouvelle tâche.

---

## 3. Application au Projet Technique — Plateforme d’offres d’emploi et de stage

Dans le prolongement de [decouvrir-product-backlog.md](../decouvrir-product-backlog/decouvrir-product-backlog.md), ce Sprint cible les deux premières User Stories classées **Must** (`US1` et `US2`), en s’appuyant sur la gestion des domaines déjà présente dans la branche `S3`.

### Sprint Goal proposé

> **Permettre aux étudiants et jeunes diplômés de consulter les offres d’emploi et de stage disponibles et de les filtrer par domaine professionnel et par type.**

### User Stories sélectionnées dans le Sprint Backlog

| ID | User Story | Critère principal de validation |
| --- | --- | --- |
| `US1` | Consulter la liste des offres d’emploi et de stage | Les offres s’affichent avec leur intitulé, leur type et leur domaine ; un message clair apparaît si la liste est vide. |
| `US2` | Filtrer les offres par domaine professionnel et par type | Le choix d’un domaine et/ou d’un type met à jour les résultats ; un message indique si aucune offre ne correspond. |

### Les 3 tâches techniques découpées (exemple concret)

1. **Tâche 1 (`US1`) — Récupérer les offres depuis l’API / fichier JSON (`2 h`)**
   - Vérifier la structure des champs d’une offre (`titre`, `type`, `domaine`) et mettre en place la requête `GET` pour charger les offres disponibles.
2. **Tâche 2 (`US1`) — Créer la vue liste des offres responsive (`3 h`)**
   - Afficher chaque offre avec son intitulé, son type (`emploi` ou `stage`) et son domaine professionnel, ainsi qu’un état vide si aucune offre n’est enregistrée.
3. **Tâche 3 (`US2`) — Implémenter le filtrage par domaine professionnel et par type (`3 h`)**
   - Ajouter les sélecteurs de filtre (domaine issu de la branche `S3` + type d’offre), filtrer la liste dynamiquement et afficher un message lorsqu’aucune offre ne correspond aux critères.

---

## 4. Exemple de suivi sur le tableau Kanban

| Colonne | Rôle | Limite WIP | Exemple d’état en cours de Sprint |
| --- | --- | --- | --- |
| **À faire** | Tâche prête à être prise | 3 | Tâche 3 — Filtrage par domaine et par type (`3 h`) |
| **En cours** | Tâche en cours de réalisation | 2 | Tâche 2 — Vue liste des offres responsive (`3 h`) |
| **En revue** | Tâche prête pour test / relecture | 2 | Tâche 1 — Récupération des offres via `GET` (`2 h`) |
| **Terminé** | Tâche validée (DoD respectée) | Sans limite | — |

---

## 5. Daily Scrum : les 3 questions et simulation d’un blocage

Chaque jour pendant **15 minutes**, chaque membre répond à trois questions :
1. **Qu’ai-je accompli hier pour avancer vers le Sprint Goal ?**
2. **Sur quoi vais-je travailler aujourd’hui ?**
3. **Est-ce que quelque chose bloque mon avancement ?**

### Exemple concret de blocage sur le Projet Technique
- **Blocage signalé (Jour 2) :** *« Hier j’ai connecté la récupération des offres (`Tâche 1`). Aujourd’hui je veux implémenter le filtrage (`Tâche 3`), mais les offres utilisent le champ `domaine_id` alors que la liste des domaines utilise `nom`, donc le filtre ne renvoie aucun résultat. »*
- **Réaction de l’équipe :** Le blocage est noté sur le tableau Kanban. Juste après le Daily Scrum, les personnes concernées alignent le format des données entre les offres et les domaines, corrigent la correspondance dans le filtre, puis testent un filtre valide, un filtre combiné et le cas « aucun résultat ».

---

## 6. Definition of Done (DoD) du Sprint

- La liste des offres affiche les données attendues et gère le cas d’une liste vide.
- Le filtrage par domaine professionnel et par type fonctionne et affiche un message si aucun résultat n’est trouvé.
- L’interface reste lisible et responsive sur mobile et ordinateur.
- Le code est testé, relu et intégré sur la branche sans erreur bloquante.
