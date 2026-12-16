---
marp: true
theme: default
paginate: true
size: 16:9
---

# Product Backlog, estimation et MoSCoW
## Plateforme d’offres d’emploi et de stage

---

## Qu’est-ce qu’un Epic et un Product Backlog ?

- **Epic :** grand thème qui regroupe plusieurs User Stories liées autour d’un même besoin.
- **Product Backlog :** liste unique, évolutive et ordonnée des besoins du produit.
- Le **Product Owner** en pilote l’ordre selon la valeur métier et les retours utilisateurs.

---

## Estimer avec les Story Points (Fibonacci)

Les **Story Points** mesurent l’**effort relatif** (complexité, volume, incertitude), et non des heures.

Échelle utilisée : **1 · 2 · 3 · 5 · 8**

Plus la taille augmente, plus l’incertitude grandit : une story trop grande doit être découpée.

---

## Prioriser avec MoSCoW

- **Must :** indispensable pour le MVP.
- **Should :** important, mais non bloquant pour une première version.
- **Could :** souhaitable si la capacité du Sprint le permet.
- **Won’t (pour cette version) :** reporté à plus tard.

---

## Epic : Découverte et consultation des offres (`EPIC-1`)

Regroupe 4 User Stories pour les étudiants en fin d’études et jeunes diplômés :

| Ordre | ID | User Story | MoSCoW | Valeur métier | SP |
|---:|---|---|---|---|---:|
| 1 | `US1` | Consulter la liste des offres | **Must** | Élevée | 3 |
| 2 | `US2` | Filtrer par domaine et par type | **Must** | Élevée | 5 |
| 3 | `US3` | Consulter le détail d’une offre | **Should** | Moyenne | 2 |
| 4 | `US4` | Enregistrer des offres en favoris | **Could** | Moyenne | 3 |

---

## Hors MVP pour cette version (`Won’t`)

| Ordre | ID | Epic | User Story | MoSCoW | Valeur métier | SP |
|---:|---|---|---|---|---|---:|
| 5 | `US5` | `EPIC-2` | Recevoir des notifications sur les nouvelles offres | **Won’t** | Faible (MVP) | 8 |

> **Proposition MVP (Sprint 1) :** prioriser `US1` et `US2` (`Must`) en s’appuyant sur les domaines déjà gérés dans la branche `S3`.

---

## Definition of Ready (DoR) — Entrée

Avant d’entrer en Sprint Planning, une story doit avoir :

- Une formulation claire (« En tant que…, je veux…, afin de… »)
- Un périmètre précis et sans ambiguïté
- Au moins deux critères d’acceptation testables
- Des données et dépendances identifiées (API, JSON, domaines)
- Une estimation en Story Points (`1, 2, 3, 5, 8`)
- Une taille réalisable en un seul Sprint

---

## Definition of Done (DoD) — Sortie

Pour qu’une story soit considérée comme terminée :

- Tous les critères d’acceptation passent
- Les cas normaux et les cas limites (aucun résultat, erreur) sont gérés
- L’interface est responsive sur mobile et ordinateur
- Le code est testé, relu et intégré sans erreur bloquante
- La documentation associée est à jour

---

## Bonnes pratiques de planification

- **DoR** prépare le travail ; **DoD** vérifie le résultat livré.
- Ne jamais convertir les **Story Points** en heures.
- Réordonner le **Product Backlog** après chaque Sprint Review selon les retours.
