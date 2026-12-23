# Fiche de synthèse — Product Backlog, estimation et MoSCoW

## 1. Définitions simples

- **Epic :** grand thème qui regroupe plusieurs User Stories liées.
- **Product Backlog :** liste ordonnée des besoins à réaliser, classés par valeur métier.
- **Story Points :** estimation relative de la difficulté d’une story (suite de Fibonacci : `1, 2, 3, 5, 8`), et non des heures.
- **MoSCoW :** méthode de tri par priorité :
  - **Must :** indispensable pour le MVP.
  - **Should :** important, mais non bloquant.
  - **Could :** bonus si le temps le permet.
  - **Won’t :** reporté à plus tard.
- **DoR (Ready) :** critères à vérifier avant de prendre une story en Sprint.
- **DoD (Done) :** critères à valider pour dire qu’une story est terminée.

---

## 2. Exemple sur le Projet Technique — Plateforme d’offres d’emploi et de stage

### Epic : `EPIC-1` — Consulter et filtrer les offres

1. **`US1` (`3` pts — Must) :** En tant que jeune diplômé, je veux consulter la liste des offres, afin de voir les emplois et stages disponibles.
2. **`US2` (`5` pts — Must) :** En tant qu’étudiant, je veux filtrer les offres par domaine et par type, afin de trouver les offres adaptées à mon profil.
3. **`US3` (`2` pts — Should) :** En tant que candidat, je veux ouvrir le détail d’une offre, afin de lire la description complète avant de postuler.
4. **`US4` (`3` pts — Could) :** En tant que jeune diplômé, je veux enregistrer des offres en favoris, afin de les retrouver facilement.

*(Exemple hors MVP : `US5` — Recevoir des alertes par email → **Won’t**, `8` pts.)*

---

## 3. Product Backlog ordonné

| Ordre | ID | Epic | User Story | MoSCoW | Valeur | Story Points |
|---:|---|---|---|---|---|---:|
| 1 | `US1` | `EPIC-1` | Consulter la liste des offres | **Must** | Élevée | 3 |
| 2 | `US2` | `EPIC-1` | Filtrer par domaine et par type | **Must** | Élevée | 5 |
| 3 | `US3` | `EPIC-1` | Consulter le détail d’une offre | **Should** | Moyenne | 2 |
| 4 | `US4` | `EPIC-1` | Enregistrer des offres en favoris | **Could** | Moyenne | 3 |
| 5 | `US5` | `EPIC-2` | Recevoir des notifications | **Won’t** | Faible | 8 |

> **MVP visé (Sprint 1) :** `US1` + `US2` (**Must**), en s’appuyant sur la gestion des domaines déjà présente dans la branche `S3`.

---

## 4. Critères DoR et DoD

| Definition of Ready (Avant le Sprint) | Definition of Done (Fin du Sprint) |
| --- | --- |
| Story claire (« En tant que… je veux… afin de… ») | Critères d’acceptation vérifiés |
| Au moins 2 critères d’acceptation | Cas limites gérés (liste vide, aucun résultat) |
| Données et dépendances connues (API / JSON) | Interface responsive (mobile et ordinateur) |
| Estimée en Story Points (`1, 2, 3, 5, 8`) | Code testé, relu et intégré sans erreur |
