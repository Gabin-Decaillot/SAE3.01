# Tailwind CSS

Tailwind v4 est utilisé via la CLI (Node requis, pas de serveur).

## Installation

```bash
cd frontend
npm install
```

## Commandes

| Commande | Effet |
| :-- | :-- |
| `npm run build` | Génère `assets/css/style.css` (minifié) |
| `npm run dev` | Idem en mode watch : à laisser tourner pendant le développement |

## Fichiers

- `src/input.css` : point d'entrée, contient le thème (couleurs `accent`, `page`, `ink`, `muted`…).
- `assets/css/style.css` : CSS généré, ne pas le modifier à la main.
- Les classes sont lues dans `view/` : après en avoir ajouté, relancer le build.

## Utilisation

Les vues chargent `assets/css/style.css`. Les couleurs du thème s'utilisent comme n'importe quelle classe : `bg-accent`, `text-muted`, `border-line`…
