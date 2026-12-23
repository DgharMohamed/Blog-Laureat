# Comprendre le Design Thinking

## 1. Définition

Le **Design Thinking** est une méthode centrée sur l’utilisateur pour comprendre ses besoins réels avant de coder. C’est une démarche **itérative** : les retours des tests permettent d’ajuster les idées ou le problème.

---

## 2. Les 5 étapes

1. **Empathie :** observer et écouter les utilisateurs pour comprendre leurs besoins et difficultés.
2. **Définition :** synthétiser les observations pour formuler le problème principal.
3. **Idéation :** chercher un maximum d’idées de solutions sans juger trop tôt.
4. **Prototypage :** réaliser une maquette simple (croquis ou wireframe) de la solution choisie.
5. **Test :** faire essayer le prototype à de vrais utilisateurs et l’améliorer selon leurs retours.

```mermaid
flowchart LR
    E["1. Empathie"] --> D["2. Définition"] --> I["3. Idéation"] --> P["4. Prototypage"] --> T["5. Test"]
    T -. "Retours" .-> I
    T -. "Ajustements" .-> D
```

---

## 3. Le Double Diamant

Le **Double Diamant** alterne entre **divergence** (ouvrir et explorer largement) et **convergence** (trier et choisir) :

```mermaid
flowchart LR
    Defi(["Défi"]) --> Div1["Divergence 1 : Empathie"]
    Div1 --> Conv1["Convergence 1 : Définition"]
    Conv1 --> Prob(["Problème clair"])
    Prob --> Div2["Divergence 2 : Idéation"]
    Div2 --> Conv2["Convergence 2 : Prototypage & Test"]
    Conv2 --> Sol(["Solution validée"])
```

| Phase | Étape | Rôle |
| --- | --- | --- |
| **Divergence 1** | Empathie | Explorer un maximum de besoins et d’observations. |
| **Convergence 1** | Définition | Choisir le problème prioritaire à résoudre. |
| **Divergence 2** | Idéation | Imaginer un maximum d’idées de solutions. |
| **Convergence 2** | Prototypage & Test | Tester l’idée retenue et la valider ou l’ajuster. |

---

## 4. Exemple sur le Projet Technique — Plateforme d’offres d’emploi et de stage

- **Empathie :** écouter des jeunes diplômés sur leur manière de chercher un emploi ou un stage.
- **Définition :** les offres sont dispersées et difficiles à filtrer par domaine et par type.
- **Idéation :** liste d’offres, filtres (domaine + type), fiche détaillée, favoris.
- **Prototypage :** dessiner un wireframe de la page des offres avec la barre de filtres.
- **Test :** faire tester la recherche d’un stage par un étudiant et ajuster la maquette avant le code.
