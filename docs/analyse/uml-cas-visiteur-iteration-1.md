# Diagramme de cas d'utilisation — Acteur Visiteur (Itération 1)

Ce diagramme représente les fonctionnalités accessibles à l'acteur **Visiteur / Lecteur** sur l'ensemble de l'application (périmètre cible de l'Epic 1 — *Lecture & Recherche*, avec mise en évidence de `US-01`).

```mermaid
usecase
direction LR

actor V("Visiteur / Lecteur")

systemBoundary BLOG["Blog des Lauréats — Espace Public"]
    UC1("Lister les articles publiés (paginés)")
    UC2("Lire un article publié complet [US-01]")
    UC3("Recevoir une erreur 404 si article absent ou non publié")
    UC4("Filtrer par catégorie (Sprints suivants)")
    UC5("Rechercher par mot-clé (Sprints suivants)")
end

V -- UC1
V -- UC2
UC3 ..> : extend UC2
V -- UC4
V -- UC5
```

## Règles métier associées

- Seuls les articles au statut **`publie`** (avec `published_at` renseigné) sont visibles publiquement.
- Toute tentative d'accès direct à un article **`brouillon`**, **`en_attente`**, **`archive`** ou à un `slug` inconnu déclenche une réponse HTTP **`404`**.
