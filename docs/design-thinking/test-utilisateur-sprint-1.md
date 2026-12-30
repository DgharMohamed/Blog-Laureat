# Test utilisateur & Audit UX/UI — Incrément du Sprint 1

## 1. Cadre du test

- **Projet :** Blog des Lauréats
- **Incrément évalué :** Sprint 1 — consultation publique des articles (`US-01`)
- **Parcours concernés :** page d'accueil (`/`), page de détail (`/articles/{slug}`) et page d'erreur `404`
- **Date de préparation :** 2026-12-30
- **Documents de référence :** [sprint-1.md](../../sprints/sprint-1.md), [personas.md](../analyse/personas.md), [maquettes/index.html](../conception/maquettes/index.html) et [ui-kit.md](../conception/ui-kit.md)
- **Statut de la séance réelle :** **En attente d'exécution avec les utilisateurs / le Product Owner**

### Participants cibles (d'après les personas)

- **Youssef — Visiteur / Apprenant :** évalue la clarté de l'accueil, la pagination et la lisibilité sur mobile et desktop.
- **Sara — Lauréate / Auteure :** vérifie la mise en valeur du titre, de l'auteur, de la catégorie, des tags et du contenu complet.
- **Karim — Formateur / Modérateur :** contrôle que les articles `brouillon`, `en_attente` ou `archive` renvoient bien une erreur `404`.

## 2. Audit factuel de conformité avec la maquette Sprint 0

Avant la séance utilisateur, la comparaison directe entre [maquettes/index.html](../conception/maquettes/index.html), [ui-kit.md](../conception/ui-kit.md) et les vues Blade actuelles relève les écarts suivants :

| Zone | Maquette Sprint 0 / UI Kit | Implémentation actuelle (`Sprint 1`) | Gravité / Plan |
| --- | --- | --- | --- |
| **Hero d'accueil** | Fond sombre `bg-indigo-950 text-white`, titre *« Partagez votre expérience. Inspirez les apprenants. »* et 3 indicateurs clés (`150+`, `50+`, `4`) | Fond clair `bg-white`, texte différent et absence du bloc d'indicateurs clés dans `home.blade.php` | Écart visuel à aligner (priorité UX du début du Sprint 2) |
| **Barre de navigation** | Champ de recherche intégré et lien *À propos* | Liens `Accueil`, `Articles` et bouton `Espace Lauréat` désactivé dans `layouts/app.blade.php` | Normal : recherche planifiée en `US-07` |
| **Cartes d'articles** | Image de couverture avec badge superposé et modale d'aperçu | Cartes texte sans image de couverture, badge catégorie en haut de carte et navigation vers `/articles/{slug}` | Normal pour la navigation (page complète exigée par `US-01`) ; images à décider |
| **Filtres & recherche** | Barre de filtres par catégorie et champ de recherche Alpine.js | Absents de `home.blade.php` | Normal : reportés au Sprint 2 (`US-03A`) et `US-07` |
| **Grille & badges catégories** | `grid-cols-1 sm:grid-cols-2 lg:grid-cols-3`, badges couleur par catégorie | Identiques dans `home.blade.php` et `Article::getCategoryBadgeClassesAttribute()` | Conforme |
| **Footer** | `bg-indigo-950 text-white py-12` | Identique dans `layouts/app.blade.php` | Conforme |

## 3. Scénarios à évaluer pendant la séance

### Scénario 1 — Parcourir la page d'accueil et la pagination

- **Action :** ouvrir `/` sur desktop puis sur mobile (`375 px`), parcourir les cartes et cliquer sur la page 2.
- **Attendu :** 6 articles publiés sur la page 1, 3 sur la page 2 (avec `ArticleSeeder`), aucun article non publié visible.
- **Résultat utilisateur :** *À renseigner pendant la séance.*

### Scénario 2 — Lire un article publié complet

- **Action :** cliquer sur un article depuis `/` pour ouvrir `/articles/{slug}`.
- **Attendu :** affichage du titre, de l'auteur, de la catégorie, des tags, de la date, du temps de lecture et du contenu intégral, avec lien de retour vers `/`.
- **Résultat utilisateur :** *À renseigner pendant la séance.*

### Scénario 3 — Tester les accès refusés et URLs inconnues (`404`)

- **Action :** ouvrir directement le slug d'un article `brouillon`, `en_attente`, `archive` ou inexistant.
- **Attendu :** réponse HTTP `404` et page personnalisée `errors/404.blade.php` avec bouton de retour à l'accueil.
- **Résultat utilisateur :** *À renseigner pendant la séance.*

## 4. Grille de synthèse à compléter lors du test

- **Points positifs (+) :** *À compléter.*
- **Difficultés et points à améliorer (-) :** écart visuel déjà relevé sur le Hero d'accueil par rapport à la maquette Sprint 0 ; compléter avec les retours utilisateurs.
- **Questions soulevées (?) :** *À compléter.*
- **Idées et décisions (!) :** aligner le Hero de `home.blade.php` sur la maquette avant ou au début du Sprint 2, et intégrer une revue visuelle systématique avant chaque Sprint Review.

## 5. Verdict

- **Vérifications techniques automatisées :** **OK** (`15/15` tests PHPUnit et build Vite réussis).
- **Acceptation utilisateur :** **En attente** — ne sera prononcée qu'après l'exécution réelle des 3 scénarios ci-dessus.
