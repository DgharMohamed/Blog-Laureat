# PV de Sprint Review 0 — Validation du Cadrage et de la Maquette

## 1. Identification de la séance

- **Projet :** Blog des Lauréats
- **Sprint :** Sprint 0 — Cadrage, Design et Socle Laravel
- **Participants :** Formateur référent (Product Owner) et Dghar Mohamed (Apprenant)
- **Objectif rappelé :** Valider le cadrage, la stack Laravel 13 / MySQL, la page `/hello` avec PHPUnit, le Product Backlog MoSCoW, l’UI Kit et la maquette d’accueil.

## 2. Démonstration de la maquette

La démonstration porte sur [maquettes/index.html](../docs/conception/maquettes/index.html) selon le parcours défini dans [user-flow.md](../docs/conception/user-flow.md) :
- **Scénario 1 — Navigation et Hero Section :** affichage clair du titre, de la présentation et des chiffres clés de la communauté.
- **Scénario 2 — Filtrage par catégorie :** clic sur les catégories et sur *Tous* avec mise à jour immédiate sans recharger la page.
- **Scénario 3 — Recherche par mot-clé :** saisie dans la barre de recherche filtrant directement les cartes d’articles.
- **Scénario 4 — Modale de lecture rapide :** ouverture et fermeture de l’aperçu complet au clic sur une carte, plus gestion de l’état vide (*Aucun article trouvé*).
- **Scénario 5 — Affichage mobile :** menu repliable dans la barre de navigation et cartes affichées sur une seule colonne.
- **Remarque du Product Owner :** la séparation entre l’espace lecteur et l’Espace Lauréat est claire ; la suite logique en Sprint 1 est de réaliser la page de lecture complète d’un article avec gestion d’erreur `404`.

## 3. Vérification de la Definition of Done (DoD)

- **Qualité documentaire :** fichiers en français simple, lisibles et reliés par des liens relatifs valides.
- **Maquette et UI Kit :** respect des couleurs, typographies et règles *Mobile First* décrites dans [ui-kit.md](../docs/conception/ui-kit.md).
- **Socle technique et tests :** Laravel `13.47.0` sous PHP `8.5.10`, MySQL `8.0` (`blog_laureats` et `blog_laureats_test`), assets Vite compilés et `php artisan test` validé (`3 passed, 4 assertions`).

## 4. Bilan des livrables du Sprint 0

- **Cadrage et stack technique :** [note-cadrage.md](../docs/cadrage/note-cadrage.md) et [stack-technique.md](../docs/cadrage/stack-technique.md) — **Accepté**.
- **Vision, empathie et personas :** [vision-produit.md](../docs/produit/vision-produit.md), [empathie.md](../docs/analyse/empathie.md) et [personas.md](../docs/analyse/personas.md) — **Accepté**.
- **Product Backlog et Sprint 0 :** [product-backlog.md](../scrum/product-backlog.md) et [sprint-0.md](./sprint-0.md) — **Accepté**.
- **User Flow, UI Kit et maquette :** [user-flow.md](../docs/conception/user-flow.md), [ui-kit.md](../docs/conception/ui-kit.md) et [maquettes/index.html](../docs/conception/maquettes/index.html) — **Accepté**.

## 5. Décision finale : GO

- **Décision :** **GO** — tous les critères du Sprint 0 sont validés.
- **Prochaine étape :** lancement du **Sprint 1** pour développer l’architecture en couches, les données d’articles sous MySQL et la page de lecture d’un article.
