# Diagramme de cas d'utilisation — Sprint 1 (Itération 1)

- **Phase :** Analyse
- **Périmètre :** Fonctionnalités livrées dans le **Sprint 1** (`US-01` — consultation publique des articles sur `/` et `/articles/{slug}`).
- **Itération du diagramme :** Itération 1.
- **Vue par Acteur :** [uml-cas-visiteur-iteration-1.md](./uml-cas-visiteur-iteration-1.md).

```mermaid
usecase-beta
direction LR

actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary S1["Périmètre : Sprint 1 — US-01"]
    UC1("Consulter la page d'accueil (articles publiés)")
    UC2("Parcourir la pagination")
    UC3("Ouvrir un article publié complet")
    UC4("Afficher la page 404 (absent / brouillon / en attente / archivé)")
end

Visiteur -- UC1
Visiteur -- UC3
UC2 ..> : extend UC1
UC1 -- "lien route()" --> UC3
UC4 ..> : extend UC3
```

## Traçabilité Sprint 1

| Cas d'utilisation | Route | Contrôleur | Service | Vue |
| --- | --- | --- | --- | --- |
| Consulter la page d'accueil + pagination | `GET /` (`home`) | `HomeController@index` | `ArticleService::getPublishedArticlesPaginated()` | `home.blade.php` |
| Ouvrir un article publié complet | `GET /articles/{slug}` (`articles.show`) | `ArticleController@show` | `ArticleService::getPublishedArticleBySlug()` | `articles/show.blade.php` |
| Afficher la page 404 | `GET /articles/{slug}` (absent / non publié) | `ArticleController@show` | `firstOrFail()` -> `ModelNotFoundException` | `errors/404.blade.php` |
