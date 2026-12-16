# User Flow — Page d’accueil du Blog des Lauréats

Parcours utilisateur de la page d’accueil, basé sur [personas.md](../analyse/personas.md).

---

## 1. Acteurs et objectifs

| Acteur | Objectif sur la page d’accueil |
| --- | --- |
| **Youssef (Apprenant)** | Rechercher, filtrer et lire des articles pour son stage ou entretien. |
| **Sara (Lauréate)** | Accéder à l’**Espace Lauréat** (`/login`) pour publier son expérience. |
| **Visiteur** | Découvrir le blog, les derniers articles et les profils des lauréats. |

---

## 2. Diagramme User Flow

```mermaid
flowchart TD
    A(["Arrivée sur l'accueil /"]) --> B["Navbar"]
    B -->|Espace Lauréat| C["Page /login"]
    C --> D(["Connexion Espace Lauréat"])

    B -->|Découvrir le blog| E["Hero Section"]
    E --> F["Afficher les articles"]
    F --> G{"Filtrer ou rechercher ?"}
    G -->|Catégorie| H["Sélectionner une catégorie"]
    G -->|Mot-clé| I["Saisir une recherche"]
    G -->|Tout voir| J["Liste complète"]

    H --> K{"Articles trouvés ?"}
    I --> K
    J --> K

    K -->|Non| L["État vide : Aucun article trouvé"]
    L --> M["Réinitialiser / modifier le filtre"]
    M --> G

    K -->|Oui| N["Cartes d'articles"]
    N --> O{"Action utilisateur"}
    O -->|Lecture rapide| P["Modale d'aperçu"]
    O -->|Lire l'article| Q["Fiche article complète"]
    O -->|Voir l'auteur| R["Fiche lauréat"]
```

---

## 3. Étapes du parcours

- **Navbar :** logo, liens (*Accueil*, *Articles*) et bouton **Espace Lauréat** vers `/login`.
- **Hero Section :** titre du blog, courte présentation et appel à découvrir les articles.
- **Filtres & Recherche :** choix d’une catégorie ou saisie d’un mot-clé sans recharger la page.
- **Cartes d’articles :** titre, extrait, catégorie, auteur et date de publication.
- **Lecture & Profil :** aperçu rapide en modale, lecture complète sur la fiche article, ou accès au profil du lauréat.
- **Pagination :** boutons *Précédent / Suivant* et numéros de pages pour parcourir la liste.

---

## 4. Cas limites

- **État vide :** affiche *« Aucun article trouvé »* avec un bouton pour réinitialiser les filtres.
- **Mobile :** menu hamburger dans la Navbar, cartes sur une seule colonne (`grid-cols-1`).
- **Erreur de chargement :** message clair avec option pour réessayer, sans page blanche.
