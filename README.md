# Gestion des PV de délibération — ENEAM

Application Laravel de dépôt, de consultation et d'archivage des procès-verbaux de délibération de l'ENEAM.

## Stack

- Laravel 13 / PHP 8.4 minimum
- MySQL (base locale `bd_gestion_pv`)
- Blade + Vite, Breeze (Blade) sans inscription publique
- `spatie/laravel-activitylog` 5 pour le journal d'audit

La source de vérité commune est [`CONTRAT.md`](CONTRAT.md) : rôles, schéma, routes, variables de vues et règles Git.

## Rôles

- **Directeur adjoint (`da`)** : création/gestion des comptes chefs de département, référentiels, corbeille, journal d'audit, accès à tous les PV.
- **Chef de département (`chef_departement`)** : PV des seules filières qui lui sont affectées (table `filiere_user`). Aucun accès à l'administration.

Le compte initial du directeur adjoint est créé par `database/seeders/UtilisateurDaSeeder.php` à partir des variables `DA_NOM`, `DA_EMAIL` et `DA_MOT_DE_PASSE` définies dans `.env` uniquement (jamais commitées).

## Installation locale (XAMPP / PowerShell)

```powershell
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Renseigner dans `.env` : accès MySQL (`DB_*`), puis `DA_NOM`, `DA_EMAIL` et `DA_MOT_DE_PASSE`. Vérifier que MySQL est démarré, puis :

```powershell
php artisan migrate:fresh --seed
php artisan serve
npm run dev
```

Le disque privé des PV (`config/filesystems.php`, disque `pv`) écrit dans `storage/app/private/pv`. Les fichiers ne sont jamais servis publiquement : l'accès passe par les routes `pv.apercu` et `pv.telecharger`, protégées par la `PvPolicy`.

## Tests

```powershell
php artisan test
```

Les tests utilisent SQLite en mémoire (`phpunit.xml`) : ils ne touchent pas à la base MySQL locale.

## Journal d'audit

- Journal `connexion` : `connexion_reussie`, `deconnexion`, `connexion_echouee` (sans mot de passe journalisé).
- Journal `utilisateur` : création, modification, changement de filières, suppression, bascule et restauration des comptes.
- Journal `pv` : consultations, téléchargements et modifications des PV.
- Consultation en lecture seule : `GET /admin/audit`, réservée au directeur adjoint.

## Travail en équipe

- Branches `feat/<initiales>/<sujet>`, pull request vers `develop`, une relecture minimum par une autre personne.
- Ne jamais pousser directement sur `develop` ou `main`, ni utiliser `git push --force`.
- Ne jamais committer `.env`, `vendor/` ni `node_modules/`.
- Formater uniquement ses propres fichiers : `vendor/bin/pint <dossiers à soi>`.
- `CONTRAT.md` §8 indique le propriétaire de chaque dossier.

## Environnement

L'extension PHP `intl` est nécessaire pour les commandes d'affichage `php artisan db:show` / `db:table`. Son absence n'empêche ni l'application, ni les migrations, ni les tests.
