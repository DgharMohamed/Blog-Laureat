# Comprendre le User Flow

## 1. Scénario principal (Projet Technique — Offres d’emploi et de stage)

Le visiteur arrive sur la page d’accueil, voit les offres disponibles, filtre par domaine ou par type (`emploi` / `stage`), puis consulte le détail d’une offre.

---

## 2. Diagramme Mermaid

```mermaid
flowchart TD
    A["Ouvrir le site"] --> B["Page d'accueil"]
    B --> C{"Des offres disponibles ?"}
    C -->|Non| D["Afficher : aucune offre disponible"]
    C -->|Oui| E["Afficher la liste des offres"]
    E --> F["Choisir un domaine / type"]
    F --> G{"Offres trouvées ?"}
    G -->|Oui| H["Afficher les offres filtrées"]
    H --> I["Consulter le détail d'une offre"]
    G -->|Non| J["Afficher : aucun résultat"]
    J --> F
```

---

## 3. Cas particuliers gérés

- **Liste vide :** afficher un message clair (*Empty State*) s’il n’y a aucune offre.
- **Aucun résultat :** afficher un message explicatif et laisser l’utilisateur modifier ses filtres.
- **Offre trouvée :** afficher les informations clés puis ouvrir le détail au clic.
