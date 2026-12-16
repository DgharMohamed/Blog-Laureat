# Comprendre le Design Thinking

## 1. Introduction

Le **Design Thinking** est une démarche de conception centrée sur l’humain qui permet de comprendre les besoins réels des utilisateurs avant d’écrire du code ou de concevoir des écrans. Elle évite de développer des fonctionnalités inutiles en transformant les observations du terrain en idées concrètes et testées.

Les étapes sont **itératives** : les retours obtenus pendant les tests peuvent amener l’équipe à revoir une idée, un prototype ou même la formulation du problème.

---

## 2. Les 5 étapes du Design Thinking

1. **Empathie :** observer et écouter les utilisateurs pour comprendre leurs besoins réels, leurs habitudes et leurs difficultés.
2. **Définition :** rassembler et analyser les observations pour formuler clairement le problème principal à résoudre.
3. **Idéation :** générer un large éventail d’idées de solutions sans les juger trop tôt.
4. **Prototypage :** créer rapidement une représentation concrète d’une idée retenue (croquis, *wireframe* ou maquette).
5. **Test :** montrer le prototype à de vrais utilisateurs, recueillir leurs retours et améliorer la solution.

```mermaid
flowchart LR
    E["1. Empathie"] --> D["2. Définition"]
    D --> I["3. Idéation"]
    I --> P["4. Prototypage"]
    P --> T["5. Test"]
    T -. "Retours / ajustements" .-> I
    T -. "Nouvelle compréhension" .-> D
```

---

## 3. Le modèle du Double Diamant

Le **Double Diamant** organise la démarche en deux grands temps : d’abord **identifier le bon problème** (Diamant 1), puis **concevoir la bonne solution** (Diamant 2). Chaque diamant alterne entre **divergence** et **convergence** :

- **Divergence :** ouvrir la réflexion au maximum — explorer largement, observer et proposer plusieurs pistes sans filtrer prématurément.
- **Convergence :** trier ce qui a été recueilli, synthétiser, décider et retenir les meilleures pistes.

### Diamant 1 — Trouver le bon problème
- **Divergence 1 — Empathie (Découvrir) :** recueillir un maximum d’observations, d’entretiens et de retours utilisateurs.
- **Convergence 1 — Définition (Définir) :** analyser ces éléments pour formuler un seul problème clair et prioritaire.

### Diamant 2 — Créer la bonne solution
- **Divergence 2 — Idéation (Développer) :** imaginer un grand nombre d’idées de solutions possibles.
- **Convergence 2 — Prototypage et Test (Livrer) :** sélectionner une solution, la prototyper, la tester auprès des utilisateurs et l’ajuster grâce aux retours.

```mermaid
flowchart LR
    Defi(["Défi initial"]) --> Div1["Divergence 1<br/>Empathie"]
    Div1 --> Conv1["Convergence 1<br/>Définition"]
    Conv1 --> Prob(["Problème défini"])
    Prob --> Div2["Divergence 2<br/>Idéation"]
    Div2 --> Conv2["Convergence 2<br/>Prototypage & Test"]
    Conv2 --> Sol(["Solution validée"])
```

| Phase | Étape du Design Thinking | Ce que l’on fait |
| --- | --- | --- |
| **Divergence 1** | Empathie | Explorer les besoins, habitudes et difficultés des utilisateurs. |
| **Convergence 1** | Définition | Trier les observations et choisir le problème à résoudre. |
| **Divergence 2** | Idéation | Imaginer différentes solutions possibles sans se limiter. |
| **Convergence 2** | Prototypage et Test | Choisir une idée, créer une maquette, la tester et l’améliorer. |

---

## 4. Application au Projet Technique individuel — Plateforme d’offres d’emploi et de stage

En continuité avec les fiches précédentes (où la gestion des domaines professionnels est déjà en place sur la branche `S3`), voici comment appliquer les 5 étapes du Design Thinking :

- **Empathie :** discuter avec des étudiants en fin d’études et de jeunes diplômés pour comprendre comment ils cherchent aujourd’hui un emploi ou un stage et quelles difficultés ils rencontrent.
- **Définition :** formuler le problème principal : *un jeune diplômé perd du temps à repérer les opportunités adaptées à son profil parce que les offres ne sont pas regroupées ni filtrées par domaine professionnel et par type (emploi ou stage)*.
- **Idéation :** proposer plusieurs idées de fonctionnalités : liste claire des offres, filtre par domaine et par type, fiche détaillée de l’offre, enregistrement en favoris, alertes.
- **Prototypage :** réaliser un *wireframe* simple de la page des offres incluant la barre de filtres (domaine + type) et les cartes d’offres.
- **Test :** demander à quelques étudiants ou jeunes diplômés de rechercher un stage dans leur domaine sur la maquette, observer leurs hésitations et ajuster l’interface avant le développement.
