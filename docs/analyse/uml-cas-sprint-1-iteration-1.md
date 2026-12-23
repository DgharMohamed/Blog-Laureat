# Diagramme de cas d'utilisation — Sprint 1 (Itération 1)

Ce diagramme se concentre exclusivement sur le périmètre livré au **Sprint 1** autour de **US-01 — Lire un article publié complet**.

```mermaid
flowchart LR
    V(["Visiteur / Lecteur"])

    subgraph S1["Périmètre Sprint 1 — US-01"]
        UC1(("Consulter la page d'accueil<br/>(articles publiés)"))
        UC2(("Parcourir la pagination"))
        UC3(("Ouvrir un article publié complet"))
        UC4(("Afficher la page 404<br/>(absent / brouillon / en attente / archivé)"))
    end

    V --> UC1
    UC1 -.->|"«extend»"| UC2
    V --> UC3
    UC1 -.->|"lien route()"| UC3
    UC3 -.->|"«extend»"| UC4
```

## Traçabilité Sprint 1

| Cas d'utilisation | Route | Contrôleur | Service | Vue |
| --- | --- | --- | --- | --- |
| Consulter la page d'accueil + pagination | `GET /` (`home`) | `HomeController@index` | `ArticleService::getPublishedArticlesPaginated()` | `home.blade.php` |
| Ouvrir un article publié complet | `GET /articles/{slug}` (`articles.show`) | `ArticleController@show` | `ArticleService::getPublishedArticleBySlug()` | `articles/show.blade.php` |
| Afficher la page 404 | `GET /articles/{slug}` (absent / non publié) | `ArticleController@show` | `firstOrFail()` -> `ModelNotFoundException` | `errors/404.blade.php` |
