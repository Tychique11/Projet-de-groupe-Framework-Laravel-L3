# Tests du parseur de noms de fichiers PV

Fonction testée : `parserNomPv(nomFichier, referentiels)` dans `resources/js/parser-nom-pv.js`.

Référentiels utilisés pour les tests :

| Filière | Code | Cycle | Sous-filière |
|---|---|---|---|
| Physique Chimie | PGP | LICENCE | RH |
| Réseau Informatique | RIM | LICENCE_PRO | — |
| Sciences Économiques | SES | MASTER | — |

Niveaux : L3 (LICENCE), LP (LICENCE_PRO), M1 (MASTER).

| # | Nom de fichier | Attendu | Résultat | Détail |
|---|---|---|---|---|
| 1 | `PGP_L3_A_2025-02-14.pdf` | Valide | Valide | Filière PGP, niveau L3, groupe A |
| 2 | `PGP-RH_L3_B_2025-07-10.pdf` | Valide | Valide | Sous-filière RH reconnue |
| 3 | `SES_M1_X_2025-03-02.pdf` | Valide | Valide | Groupe X sans groupe |
| 4 | `rim_lp_x_2025-03-02.pdf` | Valide | Valide | Minuscules acceptées |
| 5 | `PGP_L3_C_2024-02-29.pdf` | Valide | Valide | Année bissextile |
| 6 | `PGP_L3_A_2025-02-30.pdf` | Invalide | Invalide | Date inexistante |
| 7 | `PGP_M1_A_2025-02-14.pdf` | Invalide | Invalide | Niveau M1 hors cycle LICENCE |
| 8 | `INCONNU_L3_A_2025-02-14.pdf` | Invalide | Invalide | Code de filière inconnu |
| 9 | `PGP_L3_G_2025-02-14.pdf` | Invalide | Invalide | Groupe G non autorisé |
| 10 | `PGP_L3_A_2025-02-14.txt` | Invalide | Invalide | Extension non autorisée |
| 11 | `PGP_L3_A_2025-02-14` | Invalide | Invalide | Extension absente |
| 12 | `PGP_L3_A_2025-2-14.pdf` | Invalide | Invalide | Date mal formatée |

Résultat : 12 cas sur 12 conformes.

Commande PowerShell de reproduction :

```powershell
node docs/test-parser.mjs
```
