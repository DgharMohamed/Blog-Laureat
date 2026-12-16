# Découvrir l’UI Kit avec Tailwind CSS et Preline UI

**Projet Technique :** Plateforme d’offres d’emploi et de stage  
**Approche :** interface simple, cohérente et **Mobile First** avec **Tailwind CSS** et **Preline UI**.

---

## 1. Couleurs, textes et styles (Tailwind CSS)

| Élément | Classes Tailwind CSS | Usage |
| --- | --- | --- |
| **Couleur principale** | `bg-blue-600 text-white` | Boutons et actions principales |
| **Badge Emploi / Stage** | `bg-emerald-100 text-emerald-800` / `bg-amber-100 text-amber-800` | Distinguer le type d’offre |
| **Fond principal / Cartes** | `bg-gray-50` / `bg-white` | Fond de page et cartes |
| **Grand titre (Hero)** | `text-2xl md:text-4xl font-bold text-gray-900` | Titre principal |
| **Titre de carte** | `text-lg font-semibold text-gray-900` | Titre d’une offre |
| **Texte normal** | `text-base text-gray-600` | Descriptions |
| **Cartes** | `rounded-lg border border-gray-200 shadow-sm` | Bordures et ombre légère |

---

## 2. Les 4 composants (Preline UI)

| Composant | Rôle | Mobile (par défaut) | Grand écran (`md:` / `lg:`) |
| --- | --- | --- | --- |
| **Header** | Logo + liens de navigation | Menu hamburger (`hs-collapse`) | Menu horizontal (`flex justify-between`) |
| **Hero** | Titre + filtres (domaine et type) | Empilé (`flex-col gap-4`) | Aligné (`md:flex-row`) |
| **Carte (Card)** | Titre, badge type/domaine, bouton voir | 1 carte par ligne (`grid-cols-1`) | Grille (`md:grid-cols-2 lg:grid-cols-3`) |
| **Footer** | Infos du site et liens utiles | Empilé (`flex-col`) | En colonnes (`md:grid-cols-3`) |
