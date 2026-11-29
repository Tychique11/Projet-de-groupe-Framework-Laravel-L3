# Captures de recette

Captures prises sur l’environnement local (`http://127.0.0.1:8000`) en largeur 1440 px, avec le thème Rhombus/Hummingbird.

| Fichier | Page | Profil |
|---|---|---|
| `01-connexion.png` | `auth/login` — message « Pas d'inscription… » et encadré d’aide ouvert | invité |
| `02-tableau-de-bord-da.png` | Tableau de bord, cartes et raccourcis | directeur adjoint |
| `03-recherche-filtres.png` | `pv.index` avec filtres et résultats | directeur adjoint |
| `04-formulaire-depot.png` | `pv.create` avec la zone de glisser-déposer | directeur adjoint |
| `05-depot-multiple-aide.png` | `pv.depot-multiple` avec l’encadré d’avertissement déplié | directeur adjoint |
| `06-depot-multiple-tableau.png` | Tableau après sélection de 7 fichiers : tailles, statuts `✓ Reconnu` / `✗ À corriger`, bouton `Retirer` | directeur adjoint |
| `08-detail-pv.png` | `pv.show` avec badges et informations | directeur adjoint |
| `09-corbeille.png` | `pv.corbeille` avec actions de restauration | directeur adjoint |
| `10-recherche-cd.png` | `pv.index` — seules l’année et la filière autorisée sont visibles | chef de département |
| `11-tableau-de-bord-cd.png` | Tableau de bord du chef de département | chef de département |
| `12-profil.png` | `profile.edit` sans suppression de compte | directeur adjoint |
| `13-administration.png` | `admin.utilisateurs.index` — liste des comptes et actions | directeur adjoint |
| `14-audit.png` | `admin.audit.index` — filtres et entrées du journal | directeur adjoint |

## Captures à compléter avant la PR

- `07-depot-multiple-resume.png` : résumé final du dépôt multiple après soumission réelle. Non généré ici pour ne pas créer de PV de test supplémentaires.

## Responsive

Vérification effectuée en 390 px de large sur le tableau de bord, la recherche, le formulaire de dépôt, le dépôt multiple, le détail d’un PV et le profil. Le menu latéral se replie derrière le bouton « Ouvrir le menu » et s’ouvre avec la classe `show` du composant Hummingbird ; les tableaux défilent horizontalement dans leur conteneur sans débordement de la page.
