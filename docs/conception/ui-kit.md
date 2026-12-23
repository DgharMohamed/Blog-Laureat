# UI Kit — Blog des Lauréats

Guide visuel du **Blog des Lauréats** conçu avec **Tailwind CSS** et **Alpine.js** (approche *Mobile First*).

---

## 1. Palette de couleurs

| Élément | Couleur | Classe Tailwind |
| --- | --- | --- |
| **Couleur principale** | Indigo | `bg-indigo-600` / `hover:bg-indigo-700` |
| **Fond principal / secondaire** | Blanc / Gris ardoise | `bg-white` / `bg-slate-50` |
| **Texte principal / secondaire** | Ardoise foncé / gris | `text-slate-900` / `text-slate-500` |
| **Bordures** | Gris clair | `border-slate-200` |

### Couleurs des catégories

| Catégorie | Classe Tailwind |
| --- | --- |
| **Conseils Carrière** | `bg-blue-100 text-blue-700` |
| **Tutoriels Laravel** | `bg-red-100 text-red-700` |
| **Insertion Professionnelle** | `bg-green-100 text-green-700` |
| **Architecture & Bonnes Pratiques** | `bg-purple-100 text-purple-700` |

---

## 2. Typographie et composants

| Composant | Classes Tailwind principales | Rôle |
| --- | --- | --- |
| **Titre Hero / Section** | `text-4xl md:text-5xl font-bold` / `text-2xl font-semibold` | Hiérarchie des titres |
| **Texte normal / petit** | `text-base` / `text-sm text-slate-500` | Contenu et métadonnées |
| **Bouton principal** | `bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-indigo-700` | Action principale (*Espace Lauréat*) |
| **Bouton secondaire** | `border border-slate-300 text-slate-700 px-5 py-2.5 rounded-xl hover:bg-slate-50` | Action secondaire |
| **Badge catégorie** | `px-3 py-1 rounded-full text-xs font-semibold` | Identifier la catégorie |
| **Champ de recherche** | `w-full bg-white border border-slate-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500` | Filtrer en direct |
| **Carte d’article** | `bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition` | Afficher résumé, auteur, date |
| **Navbar** | `bg-white border-b border-slate-200` | Logo, liens, recherche, menu mobile |
| **Footer** | `bg-indigo-950 text-white py-12` | Liens utiles et infos Solicode |

---

## 3. Grille Responsive

- **Mobile :** 1 colonne (`grid-cols-1`) + menu hamburger dans la Navbar.
- **Tablette (`sm:`):** 2 colonnes (`sm:grid-cols-2`).
- **Ordinateur (`lg:`):** 3 colonnes (`lg:grid-cols-3 gap-6`).
