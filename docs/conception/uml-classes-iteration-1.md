# Modélisation — Phase Conception : Diagramme de classes statique (Itération 1)

- **Itération du diagramme :** Itération 1 *(introduite au Sprint 1)*.
- **Itération précédente :** Aucune *(première modélisation statique issue des besoins de `US-01` et de [l'ADR-01](../architecture/adr-01-consultation-article.md))*.
- **Périmètre :** Vue **statique** du domaine métier (*aucune classe technique Contrôleur/Service ; la vue dynamique des échanges entre composants relève du diagramme de séquence*).

## 1. Diagramme de classes statique (Itération 1)

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +string author_name
        +string category
        +json tags
        +text content
        +string status
        +datetime published_at
        +datetime created_at
        +datetime updated_at
    }
```

## 2. Règles structurelles et valeurs du champ `status`

- Un `Article` possède un identifiant unique `id`, un `slug` unique utilisé dans l'URL (`/articles/{slug}`), un `status` indexé (défaut : `brouillon`) et un `published_at` nullable indexé.
- `tags` est stocké en JSON nullable (casté en `array` dans `Article.php`).
- Le temps de lecture (`reading_time_minutes`, `>= 1`) est calculé dynamiquement par un accesseur sur le modèle `Article` (non stocké en base).

| Valeur stockée | Libellé | Visible publiquement ? |
| --- | --- | --- |
| `brouillon` | Brouillon | Non (`404`) |
| `en_attente` | En attente | Non (`404`) |
| `publie` | Publié | **Oui** (si `published_at` non nul) |
| `archive` | Archivé | Non (`404`) |

> **Note d'évolution** : dans les prochains sprints, ce diagramme évoluera en nouvelle itération lorsque `author_name`, `category` et `tags` seront normalisés en entités métier dédiées (`User`, `Category`, `Tag`).
