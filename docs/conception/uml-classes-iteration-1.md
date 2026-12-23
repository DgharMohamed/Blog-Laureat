# Diagramme de classes statique — Itération 1

Ce diagramme modélise la structure statique retenue pour le **Sprint 1** (`US-01`), alignée sur l'architecture **MVC + Couche Service** ([ADR-01](../architecture/adr-01-consultation-article.md)).

```mermaid
classDiagram
    class HomeController {
        -ArticleService articleService
        +__construct(ArticleService articleService)
        +index() View
    }

    class ArticleController {
        -ArticleService articleService
        +__construct(ArticleService articleService)
        +show(string slug) View
    }

    class ArticleService {
        +int DEFAULT_PER_PAGE = 6
        +getPublishedArticlesPaginated(int perPage) LengthAwarePaginator
        +getPublishedArticleBySlug(string slug) Article
    }

    class Article {
        +int id
        +string title
        +string slug
        +string author_name
        +string category
        +array|null tags
        +string content
        +string status
        +Carbon|null published_at
        +Carbon created_at
        +Carbon updated_at
        +scopePublished(Builder query) Builder
        +getReadingTimeMinutesAttribute() int
    }

    HomeController --> ArticleService : délègue
    ArticleController --> ArticleService : délègue
    ArticleService ..> Article : interroge
```

## Valeurs du champ `status`

| Valeur stockée | Libellé | Visible publiquement ? |
| --- | --- | --- |
| `brouillon` | Brouillon | Non (`404`) |
| `en_attente` | En attente | Non (`404`) |
| `publie` | Publié | **Oui** (si `published_at` non nul) |
| `archive` | Archivé | Non (`404`) |

> **Note d'évolution** : dans les prochains sprints, `author_name`, `category` et `tags` pourront être normalisés en entités dédiées (`User`, `Category`, `Tag`) tout en conservant le contrat de `ArticleService`.
