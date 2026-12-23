# Diagramme de contexte — Itération 1

Ce diagramme délimite le périmètre du **Blog des Lauréats** lors de l'Itération 1 (`US-01` — consultation publique des articles publiés).

```mermaid
flowchart LR
    V["Visiteur / Lecteur<br/>(Apprenant Solicode)"] -->|"Consulte l'accueil<br/>et lit un article publié"| SYS["Système : Blog des Lauréats<br/>(Laravel 13 + Blade + MySQL)"]
    SYS -->|"Page d'accueil paginée,<br/>article complet ou page 404"| V

    L["Lauréat<br/>(hors Sprint 1)"] -.->|"Rédaction / Profil<br/>(Sprints suivants)"| SYS
    A["Administrateur<br/>(hors Sprint 1)"] -.->|"Modération / Catégories<br/>(Sprints suivants)"| SYS
```

## Acteurs

| Acteur | Statut Sprint 1 | Interactions |
| --- | --- | --- |
| **Visiteur / Lecteur** | **Actif** | Parcourt les articles publiés paginés et ouvre la fiche complète d'un article. |
| **Lauréat** | Hors périmètre S1 | Prévu dans les prochains sprints (connexion, profil, rédaction d'articles). |
| **Administrateur** | Hors périmètre S1 | Prévu dans les prochains sprints (gestion des catégories, modération, rôles). |
