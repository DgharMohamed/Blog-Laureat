# Diagramme de contexte — Itération 1

Ce diagramme délimite le périmètre du **Blog des Lauréats** lors de l'Itération 1 (`US-01` — consultation publique des articles publiés).

```mermaid
usecase-beta
direction LR

actor V("Visiteur / Lecteur (Apprenant Solicode)")
actor L("Lauréat (hors Sprint 1)")
actor A("Administrateur (hors Sprint 1)")

SYS["Système : Blog des Lauréats (Laravel 13, Blade, MySQL)"]

V -- "Consulte l'accueil et lit un article publié" --> SYS
SYS -- "Page d'accueil paginée, article complet ou page 404" --> V
L -- "Rédaction / Profil (sprints suivants)" --> SYS
A -- "Modération / Catégories (sprints suivants)" --> SYS
```

## Acteurs

| Acteur | Statut Sprint 1 | Interactions |
| --- | --- | --- |
| **Visiteur / Lecteur** | **Actif** | Parcourt les articles publiés paginés et ouvre la fiche complète d'un article. |
| **Lauréat** | Hors périmètre S1 | Prévu dans les prochains sprints (connexion, profil, rédaction d'articles). |
| **Administrateur** | Hors périmètre S1 | Prévu dans les prochains sprints (gestion des catégories, modération, rôles). |
