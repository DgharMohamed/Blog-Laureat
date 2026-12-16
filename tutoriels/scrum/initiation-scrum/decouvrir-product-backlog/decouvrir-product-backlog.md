# Fiche de synthèse — Product Backlog, estimation et MoSCoW

## 1. Concepts clés

- **Epic :** grand thème fonctionnel qui regroupe plusieurs User Stories liées autour d’un même objectif.
- **Product Backlog :** liste unique et ordonnée de tous les besoins à réaliser pour le produit, classés par valeur métier.
- **Story Points :** mesure relative de la taille, de la complexité et de l’effort nécessaires pour réaliser une User Story, souvent estimée avec la suite de Fibonacci (`1, 2, 3, 5, 8`).
- **MoSCoW :** méthode de priorisation qui distingue ce qui est indispensable de ce qui est secondaire ou reporté (`Must`, `Should`, `Could`, `Won’t`).
- **Definition of Ready (DoR) :** liste de contrôle en entrée qui garantit qu’une User Story est suffisamment claire et préparée avant d’être sélectionnée en Sprint Planning.
- **Definition of Done (DoD) :** liste de critères de qualité en sortie qu’un travail doit satisfaire pour être considéré comme terminé et intégré à l’incrément.

---

## 2. L’Epic

Un **Epic** est un grand besoin ou un thème général trop vaste pour être réalisé en une seule petite tâche ou un seul Sprint. On le découpe en plusieurs **User Stories** plus petites, indépendantes et testables.

Dans le **Projet Technique individuel** (*Plateforme d’offres d’emploi et de stage*), un Epic regroupe par exemple tout ce qui concerne la recherche et la consultation des offres par les candidats.

---

## 3. Le Product Backlog

Le **Product Backlog** est la liste centrale et ordonnée des fonctionnalités, améliorations et besoins techniques du produit.

- Il est maintenu et priorisé par le **Product Owner**.
- Les éléments en haut du backlog ont la plus forte valeur métier et sont les plus détaillés.
- L’ordre du backlog évolue au fil des retours et de l’avancement du projet.

---

## 4. L’estimation en Story Points (Suite de Fibonacci)

Les **Story Points** ne mesurent pas un nombre exact d’heures, mais l’**effort relatif** d’une User Story par rapport à une autre (complexité technique, volume de travail, incertitude).

On utilise souvent les premières valeurs de la **suite de Fibonacci** :

| Valeur | Signification pratique |
| --- | --- |
| **1** | Très simple, rapide et sans incertitude |
| **2** | Simple, faible complexité |
| **3** | Moyenne, demande un peu de logique ou plusieurs vérifications |
| **5** | Assez complexe, implique plusieurs interactions ou filtres |
| **8** | Complexe ou volumineuse ; il est souvent utile de la découper |

---

## 5. La priorisation MoSCoW

La méthode **MoSCoW** permet de décider ce qui doit être livré en priorité dans la version visée (MVP) :

- **M — Must have :** indispensable. Sans cette fonctionnalité, le produit ne répond pas au besoin principal.
- **S — Should have :** important, apporte une forte valeur, mais n’empêche pas une première mise en service.
- **C — Could have :** souhaitable (confort). À réaliser si le temps et la capacité du Sprint le permettent.
- **W — Won’t have (this time) :** exclu de cette version et reporté à une prochaine étape.

---

## 6. Application au Projet Technique — Plateforme d’offres d’emploi et de stage

Dans le prolongement de la fiche sur la vision produit (où la gestion des domaines professionnels existe déjà dans la branche `S3`), voici un **Epic** regroupant **4 User Stories**, estimées en Story Points et classées avec MoSCoW.

### Epic : `EPIC-1` — Découverte et consultation des offres d’emploi et de stage

Cet Epic regroupe les besoins permettant aux étudiants en fin d’études et aux jeunes diplômés de parcourir et trouver des offres adaptées à leur domaine.

### Les 4 User Stories de l’Epic

#### US1 — Consulter la liste des offres d’emploi et de stage
> **En tant que** jeune diplômé, **je veux** consulter la liste des offres disponibles avec leur intitulé, leur type (emploi ou stage) et leur domaine professionnel, **afin de** voir rapidement les opportunités publiées.

- **Estimation :** `3` Story Points *(récupération des offres depuis l’API/fichier JSON et affichage structuré dans l’interface).*
- **Priorité MoSCoW :** **Must** *(sans affichage des offres, la plateforme ne remplit pas sa fonction de base).*

#### US2 — Filtrer les offres par domaine professionnel et par type
> **En tant qu’étudiant** en fin d’études ou jeune diplômé, **je veux** filtrer les offres par domaine professionnel et par type (emploi ou stage), **afin de** trouver facilement les opportunités correspondant à mon profil.

- **Estimation :** `5` Story Points *(combinaison de deux critères de filtrage, mise à jour dynamique des résultats et gestion du cas « aucun résultat »).*
- **Priorité MoSCoW :** **Must** *(cœur du besoin identifié dans le MVP pour orienter la recherche par domaine).*

#### US3 — Consulter le détail d’une offre
> **En tant que** candidat, **je veux** ouvrir la fiche détaillée d’une offre depuis la liste, **afin de** lire les informations complètes (description, mission, lieu, profil recherché).

- **Estimation :** `2` Story Points *(navigation vers une vue détail ou affichage d’une fiche dédiée à partir d’une offre existante).*
- **Priorité MoSCoW :** **Should** *(très utile pour postuler, mais la liste de base apporte déjà une première valeur).*

#### US4 — Enregistrer des offres en favoris
> **En tant que** jeune diplômé, **je veux** marquer des offres comme favorites, **afin de** les retrouver facilement lors de mes prochaines visites.

- **Estimation :** `3` Story Points *(gestion d’un bouton de sauvegarde et persistance locale ou côté données).*
- **Priorité MoSCoW :** **Could** *(fonctionnalité de confort pour l’utilisateur, non indispensable au MVP).*

*(À titre complémentaire, une fonctionnalité comme l’envoi de notifications sur les nouvelles offres serait classée **Won’t** pour cette première version.)*

---

## 7. Product Backlog ordonné par valeur métier

Les **Story Points** sont des estimations relatives et non des heures. La **valeur métier** (`Élevée`, `Moyenne`, `Faible`) guide l’ordre de priorité dans chaque niveau MoSCoW. Les 4 premières User Stories forment `EPIC-1`, et `US5` illustre un besoin classé en `Won’t` pour cette première version.

| Ordre | ID | Epic | User Story | MoSCoW | Valeur métier | Story Points |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | `US1` | `EPIC-1` | Consulter la liste des offres d’emploi et de stage | **Must** | Élevée — accès de base aux offres | 3 |
| 2 | `US2` | `EPIC-1` | Filtrer les offres par domaine professionnel et par type | **Must** | Élevée — cœur de la recherche | 5 |
| 3 | `US3` | `EPIC-1` | Consulter le détail d’une offre | **Should** | Moyenne — complète la consultation | 2 |
| 4 | `US4` | `EPIC-1` | Enregistrer des offres en favoris | **Could** | Moyenne — confort utilisateur | 3 |
| 5 | `US5` | `EPIC-2` | Recevoir des notifications sur les nouvelles offres | **Won’t** | Faible pour le MVP — reporté | 8 |

### Proposition de MVP (Sprint 1)

Les stories **`US1`** et **`US2`** (classées **Must**) constituent le cœur fonctionnel du MVP : afficher les offres disponibles et permettre de les filtrer par domaine professionnel et par type, en s’appuyant sur la gestion des domaines déjà présente dans la branche `S3`. **`US3`** peut être ajoutée si la capacité du Sprint le permet et si la story respecte la DoR.

---

## 8. Definition of Ready (DoR)

Une User Story est prête pour le Sprint Planning lorsque ces critères sont vérifiés :

| Critère | Condition de validation |
| --- | --- |
| **Valeur utilisateur** | La story suit le format « En tant que…, je veux…, afin de… » et exprime un bénéfice clair. |
| **Périmètre** | L’objectif est précis et ses limites sont comprises. |
| **Critères d’acceptation** | Au moins deux conditions observables et testables sont rédigées (y compris le cas « aucun résultat »). |
| **Dépendances et données** | Les données nécessaires (offres, domaines, format JSON/API) et dépendances techniques sont identifiées. |
| **Estimation** | La story est estimée en Story Points selon la suite de Fibonacci (`1, 2, 3, 5, 8`). |
| **Taille** | La story est suffisamment petite pour être terminée en un seul Sprint. |

---

## 9. Definition of Done (DoD)

Une User Story est considérée comme terminée (**Done**) lorsque tous ces points sont validés :

| Critère | Condition de validation |
| --- | --- |
| **Critères d’acceptation** | Tous les critères d’acceptation sont vérifiés et passent sans erreur. |
| **Fonctionnement** | L’affichage, le filtrage ou la sauvegarde fonctionne pour les cas normaux et les cas limites (liste vide, erreur API). |
| **Interface responsive et accessible** | Les pages s’affichent correctement sur mobile et ordinateur avec des libellés clairs. |
| **Qualité et intégration** | Le code est relu, testé et intégré sur la branche prévue sans erreur bloquante. |
| **Documentation** | La documentation ou les fiches associées sont à jour si nécessaire. |

---

## 10. Note de planification

Les **Story Points** restent des estimations relatives qui s’ajustent avec l’expérience du projet : ils ne doivent pas être convertis en heures. L’ordre du Product Backlog et les priorités **MoSCoW** peuvent être révisés après chaque Sprint Review selon les retours du Product Owner.
