# Diagramme de cas d'utilisation — Acteur Visiteur (Itération 1)

- **Phase :** Analyse
- **Acteur :** `Visiteur / Apprenant (Youssef)`
- **Itération du diagramme :** Itération 1 *(aucune itération précédente)*.
- **Contexte associé :** [uml-contexte-iteration-1.md](./uml-contexte-iteration-1.md).

Ce diagramme représente les fonctionnalités accessibles à l'acteur **Visiteur / Apprenant (Youssef)** sur l'ensemble de l'application (périmètre cible de l'Epic 1 — *Lecture & Recherche*, avec mise en évidence de `US-01`).

```mermaid
usecase-beta
direction LR

actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary BLOG["Blog des Lauréats — Espace Public"]
    UC1("Lister les articles publiés (paginés)")
    UC2("Lire un article publié complet [US-01]")
    UC3("Recevoir une erreur 404 si article absent ou non publié")
    UC4("Filtrer par catégorie (Sprints suivants)")
    UC5("Rechercher par mot-clé (Sprints suivants)")
end

Visiteur -- UC1
Visiteur -- UC2
UC3 ..> : extend UC2
Visiteur -- UC4
Visiteur -- UC5
```

## Règles métier associées

- Seuls les articles au statut **`publie`** (avec `published_at` renseigné) sont visibles publiquement.
- Toute tentative d'accès direct à un article **`brouillon`**, **`en_attente`**, **`archive`** ou à un `slug` inconnu déclenche une réponse HTTP **`404`**.
