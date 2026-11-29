# CONTRAT.md — Gestion des PV de délibération (ENEAM)

> Source de vérité commune. Si quelque chose manque ou semble faux ici : on le dit dans le groupe, **Dev A** met à jour ce fichier, puis chacun s'adapte. Personne n'invente de son côté.

Stack : Laravel 13, PHP 8.4 minimum (exigé par `spatie/laravel-activitylog` 5 ; vérifier avec `php -v`), MySQL 8, Blade + Vite, Breeze (Blade) sans inscription publique.
Package : `spatie/laravel-activitylog` 5.x uniquement (audit). Attention, en v5 les classes sont `Spatie\Activitylog\Models\Concerns\LogsActivity` (trait) et `Spatie\Activitylog\Support\LogOptions` ; `dontLogEmptyChanges()` remplace l'ancien `dontSubmitEmptyLogs()`. Ne pas copier les exemples de tutoriels écrits pour la v4. Les rôles sont gérés « maison » : colonne `role` sur `users` + middleware + Policy + Gates (pas de `spatie/laravel-permission`).
Langue : interface en français, code (classes, méthodes, variables) en français pour le domaine métier, noms de tables en français pluriel snake_case comme ci-dessous.

## 0. Protocole pour les assistants IA (à lire et appliquer en premier)

Environnement de l'équipe : Windows, XAMPP (Apache + MySQL), PowerShell, PHP 8.4 minimum, base MySQL locale `bd_gestion_pv` (identique pour tous, voir `.env.example`), Node + npm.
Dev A = chef d'équipe (fondations, modèles, routes, droits, audit). Dev B = Keryann (base de données et contrôleurs). Dev C = Mouchfiq (vues et modélisation).

**Comment guider la personne** (obligatoire) :
1. Guide pas à pas, comme un tuteur : UNE étape à la fois. Pour chaque étape : l'objectif en une phrase, les commandes prêtes à copier pour PowerShell, le code COMPLET des fichiers à créer ou à remplacer (sans commentaires dans le code), puis demande de coller le résultat avant de passer à la suite.
2. Ne jamais affirmer qu'une commande a réussi ou qu'un fichier est correct sans avoir vu le résultat. Ne jamais supposer. Si tu n'es pas sûr d'une syntaxe (Laravel 13, activitylog 5), vérifie dans la documentation plutôt que de deviner.
3. Quand il y a une erreur : l'expliquer en français simple (ce qu'elle veut dire, pourquoi elle arrive), puis déterminer À QUI appartient la cause avec le tableau du §0 bis.
4. Si la cause est dans le fichier ou le travail de quelqu'un d'autre : NE PAS proposer de modifier ce fichier. Dire clairement « cette erreur ne vient pas de ton code, elle vient de <qui> / <quel fichier> », fournir le message prêt à envoyer à cette personne (modèle au §0 ter), et proposer si possible une solution temporaire LOCALE qui ne sera pas commitée (données factices, requête SQL locale), en précisant qu'on ne commite rien.
5. Si c'est le contrat qui est incomplet ou incohérent : le dire à la personne pour qu'elle prévienne Dev A. Ne jamais contourner le contrat.
6. Si c'est un problème d'environnement (PHP trop ancien, MySQL non démarré, `.env`, `npm`/`composer`) : aider à le régler localement.
7. Sécurité Git : jamais de `git push --force`, jamais de `git reset --hard` ni de `git clean` sans expliquer ce qui sera perdu et demander confirmation ; jamais commiter `.env`, `vendor/`, `node_modules/` ; jamais de push direct sur `develop` ou `main` (sauf Dev A pour `CONTRAT.md`) ; toujours une branche `feat/<initiales>/<sujet>` et une pull request. Avant chaque commit : `git status` et vérification des fichiers listés. Ne jamais modifier un fichier hors de sa propriété (§8).

## 0 bis. Qui corrige quoi

| Symptôme | Cause probable | Responsable |
|---|---|---|
| `Unknown column`, `Base table or view not found`, `Duplicate column`, `migrate` ou `db:seed` qui échoue, données de référence manquantes | migrations, seeders | Dev B |
| `Class "App\Models\..." not found`, relation ou scope inexistant sur un modèle, `Call to undefined method` sur un modèle, enum | modèles, enums | Dev A |
| `Route [x] not defined`, 404 sur une page prévue, mauvais verbe HTTP (405), mauvais nom de route | routes | Dev A |
| 403 inattendu, un chef de département voit trop ou trop peu de PV, `This action is unauthorized`, compte désactivé non bloqué | policies, Gates, middlewares | Dev A |
| Erreur 500 dans un contrôleur, `Method ... does not exist` sur un contrôleur, validation incorrecte, message d'erreur de formulaire faux, problème d'upload ou de stockage de fichier | contrôleurs, FormRequests, services | Dev B |
| `Undefined variable $x` dans une vue : si `$x` est prévue au §7 mais n'est pas envoyée par le contrôleur | contrôleur | Dev B |
| `Undefined variable $x` dans une vue : si `$x` n'existe pas au §7 (la vue en invente une) | vue | Dev C |
| Page mal affichée, JS qui ne fonctionne pas, texte non français, champ de formulaire dont le `name` ne correspond pas au §7, encadré d'aide manquant | vues, JS | Dev C |
| Comptes, rôles, journal d'audit, connexions | `Admin\UtilisateurController`, `Admin\AuditController`, activitylog | Dev A |
| `composer` ou `npm` qui échoue, PHP inférieur à 8.4, MySQL arrêté, `.env` faux | environnement local | la personne elle-même |
| Le contrat est ambigu, incomplet ou contradictoire | `CONTRAT.md` | Dev A |

## 0 ter. Message type pour prévenir un collègue

« Salut <prénom>, j'ai une erreur qui vient de <fichier ou partie> (ta partie d'après CONTRAT.md §0 bis). Commande lancée : `<commande>`. Message exact : `<erreur copiée-collée>`. D'après le contrat §<numéro>, on attendait : <ce qui était prévu>. Peux-tu corriger et pousser ? En attendant je contourne en local sans commiter. »

## 1. Rôles

| Rôle (nom exact) | Qui | Droits |
|---|---|---|
| `da` | Directeur Adjoint (admin) | Tout : voir/uploader/modifier/supprimer/restaurer des PV partout ; créer/désactiver/supprimer les comptes CD ; gérer les référentiels ; voir le journal d'audit |
| `chef_departement` | Chef de département (CD) | Voir/uploader/modifier/supprimer (soft) les PV **uniquement des filières qui lui sont affectées** (table `filiere_user`). Aucun accès aux comptes, référentiels, corbeille, audit |

Le rôle est stocké dans `users.role` (valeurs de l'enum `RoleNom`). Il n'y a pas de table de permissions.
Gates (définies par Dev A dans `AppServiceProvider`, réservées au `da`) : `gerer-utilisateurs`, `gerer-referentiels`, `voir-audit`, `voir-corbeille`.
Droits sur les PV : uniquement via la **PvPolicy** (`viewAny`, `view`, `create`, `update`, `delete`, `restore`), qui vérifie aussi l'appartenance à la filière (voir §5).
Dans les vues : `@can('create', App\Models\Pv::class)`, `@can('update', $pv)`, `@can('delete', $pv)`, `@can('gerer-referentiels')`, `@can('voir-audit')`. Ne jamais tester le rôle à la main dans une vue.

## 2. Schéma de base de données (migrations exactes — Dev B)

Toutes les tables ont `id` (bigint) + `timestamps` sauf mention contraire.

**users** (table Laravel de base, modifiée) : `name`, `email` unique, `password`, `role` string(20) default `chef_departement`, `telephone` string(20) null, `is_active` boolean default true, `created_by` FK users null, `deleted_at` (softDeletes).

**departements** : `code` string(20) unique, `nom` string.

**filieres** : `departement_id` FK, `code` string(20) (majuscules A-Z et chiffres seulement, jamais de `_` ni de `-`), `nom` string, `cycle` string(20) (valeurs de l'enum `Cycle`, §4), `annee_debut` smallint null, `annee_fin` smallint null (renseigné si la filière est fermée), `actif` boolean default true, `deleted_at`. Unique `(code, cycle)`.

**sous_filieres** : `filiere_id` FK, `code` string(20) (mêmes règles que filieres.code), `nom` string, `actif` boolean default true, `deleted_at`. Unique `(filiere_id, code)`.

**annees_academiques** : `libelle` string(9) unique (ex. `2023-2024`), `annee_debut` smallint, `annee_fin` smallint.

**niveaux** : `code` string(10) unique (ex. `L1`, `M2`), `libelle` string, `cycle` string(20), `ordre` tinyint.

**filiere_user** (pivot) : `user_id` FK, `filiere_id` FK, unique `(user_id, filiere_id)`, timestamps.

**pvs** :
`annee_academique_id` FK, `filiere_id` FK, `sous_filiere_id` FK null, `niveau_id` FK,
`groupe` string(10) null (classe/répartition : `A`, `B`, `C`, `D`…),
`date_deliberation` date,
`fichier_path` string, `fichier_nom_original` string, `fichier_mime` string(100), `fichier_taille` unsignedBigInteger, `fichier_hash` char(64) (SHA-256, détection de doublon),
`observations` text null,
`created_by` FK users, `updated_by` FK users null, `deleted_by` FK users null,
`deleted_at` (softDeletes).
Index : `(filiere_id, annee_academique_id, niveau_id)` ; index sur `fichier_hash`.
Règle métier : un seul PV actif (non supprimé) par combinaison (année, filière, sous-filière, niveau, groupe), c'est le PV final annuel de la classe. Il n'y a pas de notion de semestre dans l'application : un PV couvre l'année entière. Elle est vérifiée par validation (règle `Rule::unique(...)->whereNull('deleted_at')`), pas par un index unique, à cause du soft delete. Pour remplacer un PV, on supprime l'ancien (soft delete) puis on dépose le nouveau.
Aucune FK vers `users` n'utilise `cascadeOnDelete` (on ne perd jamais l'auteur d'un PV).

**activity_log** : migration publiée par le package Spatie activitylog (déjà dans le repo, ne pas modifier).

Règles transversales : jamais de `forceDelete` sur `pvs`, `users`, `filieres`, `sous_filieres`. Les relations vers `users` utilisent `withTrashed()`.

## 3. Modèles (Dev A) — noms de relations à respecter

- `Pv` : `anneeAcademique()`, `filiere()`, `sousFiliere()`, `niveau()`, `auteur()` (created_by), `modificateur()` (updated_by), `suppresseur()` (deleted_by). Scopes : `accessiblePar(User $u)`, `filtrer(array $criteres)` (clés : `annee_academique_id`, `filiere_id`, `sous_filiere_id`, `niveau_id`, `groupe`). Accesseur `fichier_taille_lisible`. Trait `SoftDeletes` + `LogsActivity`.
- `User` : `filieres()` (belongsToMany), `pvs()`, méthodes `estDa()`, `estChefDepartement()` (lisent la colonne `role`), `idsFilieresAutorisees()`. Traits `SoftDeletes`, `LogsActivity`.
- `Departement` (hasMany `filieres`), `Filiere` (belongsTo `departement`, hasMany `sousFilieres`, `pvs`, belongsToMany `users`), `SousFiliere`, `AnneeAcademique`, `Niveau` (hasMany `pvs`).
- Un trait `App\Models\Concerns\TracksAuthor` remplit automatiquement `created_by`, `updated_by`, `deleted_by` depuis `auth()->id()` (events `creating`, `updating`, `deleting`, `restoring`). Il n'est utilisé que par `Pv` (seule table avec les trois colonnes). Pour `User`, `created_by` est rempli par `Admin\UtilisateurController` ; les autres tables n'ont pas ces colonnes (leur historique est dans `activity_log`).

## 4. Enums (Dev A) — `App\Enums`

`Cycle` (string backed) : `BTS`, `DTSS`, `LICENCE`, `LICENCE_PRO`, `MASTER`, `ANCIEN_CYCLE` (formations d'avant le LMD).
`RoleNom` : `da`, `chef_departement`.

## 5. Autorisations (Dev A)

`PvPolicy` : `viewAny` (rôle connecté actif), `view/update/delete` (DA : toujours ; CD : `pv.filiere_id ∈ user->idsFilieresAutorisees()`), `create` (DA : toujours ; CD : uniquement pour une filière autorisée → vérifié aussi dans la FormRequest), `restore` / `forceDelete` (DA seulement ; `forceDelete` retourne toujours `false`).
Middleware (écrits par Dev A, alias enregistrés dans `bootstrap/app.php`) : `actif` (déconnecte si `is_active = false`), `role:da` (`VerifierRole`, lit `users.role`) sur toute la zone `admin.*` sauf mention contraire.
Les contrôleurs appellent `$this->authorize(...)` et utilisent `Pv::accessiblePar(auth()->user())` pour toute liste.

## 6. Routes et contrôleurs (Dev A écrit les fichiers `routes/*.php` ; Dev B implémente les méthodes)

Tous les noms de route ci-dessous sont **figés**. Les vues utilisent uniquement `route('nom')`.

| Nom de route | Méthode + URL | Contrôleur@méthode | Accès |
|---|---|---|---|
| `dashboard` | GET `/` | `DashboardController@index` | connecté |
| `pv.index` | GET `/pv` | `PvController@index` | connecté (filtres en query string) |
| `pv.create` | GET `/pv/creer` | `PvController@create` | policy create |
| `pv.store` | POST `/pv` | `PvController@store` (UN seul PV par requête ; si la requête attend du JSON, répond en JSON, voir §9 ter) | policy create |
| `pv.depot-multiple` | GET `/pv/depot-multiple` (déclarée AVANT `/pv/{pv}`) | `PvController@depotMultiple` | policy create |
| `pv.show` | GET `/pv/{pv}` | `PvController@show` | policy view |
| `pv.apercu` | GET `/pv/{pv}/apercu` | `PvController@apercu` (flux inline, journalise « consulté ») | policy view |
| `pv.telecharger` | GET `/pv/{pv}/telecharger` | `PvController@telecharger` (journalise « téléchargé ») | policy view |
| `pv.edit` / `pv.update` | GET `/pv/{pv}/modifier` / PUT `/pv/{pv}` | `PvController@edit` / `@update` | policy update |
| `pv.destroy` | DELETE `/pv/{pv}` | `PvController@destroy` (soft delete) | policy delete |
| `pv.corbeille` | GET `/corbeille/pv` | `PvController@corbeille` | da |
| `pv.restaurer` | PATCH `/corbeille/pv/{id}/restaurer` | `PvController@restaurer` | da |
| `ajax.sous-filieres` | GET `/ajax/filieres/{filiere}/sous-filieres` | `Ajax\ReferentielController@sousFilieres` | connecté (JSON `[{id,code,nom}]`) |
| `ajax.niveaux` | GET `/ajax/filieres/{filiere}/niveaux` | `Ajax\ReferentielController@niveaux` | connecté (JSON, filtré sur le `cycle` de la filière) |
| `admin.utilisateurs.*` | resource `/admin/utilisateurs` (+ `admin.utilisateurs.basculer` PATCH `/{utilisateur}/basculer`, `admin.utilisateurs.restaurer`) | `Admin\UtilisateurController` | da |
| `admin.departements.*`, `admin.filieres.*`, `admin.sous-filieres.*`, `admin.annees.*` | resources `/admin/...` | `Admin\DepartementController`, `FiliereController`, `SousFiliereController`, `AnneeAcademiqueController` | da |
| `admin.audit.index` | GET `/admin/audit` | `Admin\AuditController@index` (filtres : utilisateur, date, événement, objet) | da |

Un CD n'a pas de sélecteur « filière globale » : son formulaire ne propose que ses filières. Le DA choisit d'abord la filière (ou toutes), puis affine.

## 7. Variables passées aux vues (Dev B → Dev C)

- `pv.index` : `$pvs` (LengthAwarePaginator de `Pv` avec relations chargées), `$criteres` (array des filtres actifs), `$annees`, `$filieres` (déjà restreintes à l'utilisateur), `$niveaux`, `$groupes` (`['A','B','C','D','E','F']`).
- `pv.create` / `pv.edit` : mêmes listes + `$pv` (edit seulement).
- `pv.depot_multiple` (route `pv.depot-multiple`) : `$annees`, `$groupes` et `$referentiels` (structure au §9 ter).
- `pv.show` : `$pv`.  `pv.corbeille` : `$pvs` paginés (avec `suppresseur`).
- `dashboard` : `$stats` = `['total_pv' => int, 'pv_par_filiere' => Collection, 'derniers_pv' => Collection<Pv>]`.
- `admin.utilisateurs.index` : `$utilisateurs` (paginé, relation `filieres` chargée). `create` / `edit` : `$utilisateur` (edit seulement) et `$filieres` (filières actives, avec `code`, `nom`, `cycle`). `show` : `$utilisateur` (avec `filieres` et `createur`). Champs du formulaire (attributs `name` exacts) : `name`, `email`, `password`, `password_confirmation`, `telephone`, `filieres[]` (au moins une filière). Seuls des comptes `chef_departement` sont créés/modifiés : le rôle n'est pas un champ de formulaire ; le compte du DA ne peut pas être modifié, supprimé ni désactivé. L'activation/désactivation passe uniquement par `admin.utilisateurs.basculer` (pas de champ `is_active` dans le formulaire).
- `admin.audit.index` : `$activites` (paginé 25, relations `causer` et `subject` chargées), `$criteres` (`causer_id`, `date_debut`, `date_fin`, `event`, `log_name`, `objet`), `$utilisateurs` (liste `id`/`name` pour le filtre), `$evenements` (événements déjà journalisés), `$logs` (noms de journaux déjà utilisés). Filtres acceptés en query string : `causer_id` (ou alias `utilisateur`), `date_debut`, `date_fin`, `event`, `log_name`, `objet` (morceau de `subject_type`). Journal en lecture seule. Événements journalisés par Dev A : `connexion_reussie`, `deconnexion`, `connexion_echouee` (journal `connexion`) ; `compte_cree`, `compte_modifie`, `filieres_modifiees`, `compte_supprime`, `compte_bascule`, `compte_restaure` (journal `utilisateur`).
- Vues des référentiels admin (contrôleurs de Dev B, PR #9) : `admin.annees.index` (`$annees` paginé), `admin.annees.create` (aucune variable), `admin.annees.edit` (`$annee`) ; `admin.departements.index` (`$departements` paginé avec `filieres_count`), `admin.departements.create` (aucune variable), `admin.departements.edit` (`$departement`) ; `admin.filieres.index` (`$filieres` paginé avec relation `departement`), `admin.filieres.create` (`$departements`, `$cycles`), `admin.filieres.edit` (`$departements`, `$cycles`, `$filiere`) ; `admin.sous-filieres.index` (`$sousFilieres` paginé avec relation `filiere`), `admin.sous-filieres.create` (`$filieres`), `admin.sous-filieres.edit` (`$filieres`, `$sousFiliere`).
- Messages flash : `session('succes')`, `session('erreur')`. Erreurs de validation : `$errors` standard.
- Champs du formulaire PV (attributs `name` exacts) : `annee_academique_id`, `filiere_id`, `sous_filiere_id`, `niveau_id`, `groupe`, `date_deliberation`, `observations`, `fichier`.

## 8. Fichiers : qui possède quoi (on ne touche pas aux fichiers des autres)

| Dossier / fichier | Propriétaire |
|---|---|
| `app/Models/**`, `app/Enums/**`, `app/Policies/**`, `app/Providers/**`, `app/Http/Middleware/**`, `routes/**`, `bootstrap/app.php`, `composer.json`, `.env.example`, `config/activitylog.php`, `database/seeders/UtilisateurDaSeeder.php` (crée le compte DA initial), `database/seeders/DatabaseSeeder.php`, `app/Http/Controllers/Admin/UtilisateurController.php`, `app/Http/Controllers/Admin/AuditController.php`, `tests/Feature/Autorisation*`, `CONTRAT.md`, `.github/**` | **Dev A** (chef d'équipe / fondations) |
| `database/migrations/**`, `database/factories/**`, `database/seeders/**` (sauf ceux de Dev A), `app/Http/Controllers/**` (sauf ceux de Dev A), `app/Http/Requests/**`, `app/Services/**`, `config/filesystems.php` | **Dev B** (Keryann : données & contrôleurs) |
| `resources/views/**`, `resources/css/**`, `resources/js/**`, `lang/fr/**`, `docs/**` (MCD, UML, captures) | **Dev C** (Mouchfiq : vues & modélisation) |

Exception unique : les contrôleurs VIDES (squelettes) créés par Dev A dans `app/Http/Controllers` (sauf `Admin/UtilisateurController.php` et `Admin/AuditController.php`) appartiennent à Dev B, qui remplace leur contenu après avoir fait `git pull` de `develop`.
Besoin de modifier un fichier d'un autre ? On le demande dans le groupe avec la modif exacte souhaitée ; le propriétaire la fait.
Exception unique : les contrôleurs créés vides (squelettes) par Dev A dans `app/Http/Controllers/**` appartiennent à Dev B, qui les remplit (sauf `Admin/UtilisateurController.php` et `Admin/AuditController.php`, qui restent à Dev A). Les noms de méthodes sont figés par les routes (§6) : Dev B ne modifie jamais `routes/**`, il demande à Dev A.

## 9. Stockage des fichiers PV

Disque privé `pv` (racine `storage/app/private/pv`), **jamais** `public`. Chemin : `{annee}/{filiere_code}/{uuid}.{ext}`. Types acceptés : PDF, JPG, PNG ; taille max 20 Mo. Accès uniquement via `pv.apercu` / `pv.telecharger` (contrôleur + policy). Service : `App\Services\PvStockageService` (`enregistrer(UploadedFile): array`, `supprimerDefinitivement` n'existe pas).

## 9 bis. Convention de nommage des fichiers PV

Format : `FILIERE[-SOUSFILIERE]_NIVEAU_GROUPE_AAAA-MM-JJ.ext`

| Bloc | Contenu | Exemple |
|---|---|---|
| FILIERE | code de la filière (`filieres.code`) | `PGP` |
| -SOUSFILIERE | optionnel, code de la sous-filière, collé à la filière par un `-` | `GRH-RH` |
| NIVEAU | `niveaux.code` | `L3`, `M1`, `LP`, `BTS2` |
| GROUPE | `A` à `F`, ou `X` s'il n'y a pas de groupe | `B` |
| AAAA-MM-JJ | date de délibération | `2025-02-14` |

Exemples : `PGP_L3_A_2025-02-14.pdf` ; `GRH-RH_L3_B_2025-07-10.pdf` ; `SES_M1_X_2025-03-02.pdf`.
Règles : `_` sépare les blocs ; `-` sert uniquement entre filière et sous-filière ; majuscules ou minuscules acceptées ; extensions `pdf`, `jpg`, `jpeg`, `png` ; l'année scolaire n'est PAS dans le nom (elle est choisie une fois dans le formulaire).
La filière est identifiée par son code ET le cycle du niveau (`PGP` + `L3` = licence ; `PGP` + `M1` = master ; `RIM` + `LP` = licence pro).
Le nom du fichier n'est jamais une source de vérité côté serveur : le JavaScript pré-remplit les champs, le serveur valide uniquement les champs envoyés (§7).

## 9 ter. Dépôt multiple (glisser-déposer)

Page `pv.depot-multiple` (vue `resources/views/pv/depot_multiple.blade.php`, script `resources/js/pv-depot.js`).
1. L'utilisateur choisit l'année scolaire une seule fois en haut de la page, puis glisse-dépose plusieurs fichiers.
2. Pour chaque fichier, le JS lit le nom (§9 bis), retrouve filière, sous-filière, niveau, groupe et date grâce à `$referentiels`, et affiche une ligne modifiable (mêmes champs que le formulaire §7). Statut de ligne : reconnu (vert) ou à corriger (rouge : nom non conforme, code inconnu, filière non autorisée). Aucun dépôt tant qu'une ligne est incomplète.
3. Au clic sur « Déposer », le JS envoie UNE requête `POST pv.store` par fichier, l'une après l'autre (FormData avec les champs du §7, jeton CSRF, en-tête `Accept: application/json`). Chaque ligne affiche ✓ ou ✗ avec le message, avec un bouton « Réessayer » ; les lignes réussies sont verrouillées.
4. Réponse de `pv.store` en JSON : succès `201 {"id": int, "message": string, "url": string, "avertissement": string|null}` ; erreur de validation `422` au format standard Laravel (`message`, `errors`). `avertissement` est rempli si un fichier de même hash existe déjà (non bloquant).
5. `$referentiels` (déjà limité aux filières autorisées de l'utilisateur) :
`['filieres' => [['id', 'code', 'nom', 'cycle', 'sous_filieres' => [['id', 'code']]]], 'niveaux' => [['id', 'code', 'cycle']]]`
6. Côté serveur PHP (XAMPP) : `upload_max_filesize` ≥ 20M et `post_max_size` ≥ 22M dans `php.ini`.

## 9 quater. Encadrés « Règles à respecter » (aide affichée sur chaque page)

Chaque page affiche en haut un encadré visible (composant Blade `<x-aide>`, fond jaune pâle ou bleu pâle, icône d'information, repliable seulement sur les pages qui ne sont pas des pages de dépôt). Les textes sont centralisés dans `lang/fr/aide.php` (clé = nom de la route) pour qu'on les corrige en un seul endroit. Ils doivent rester conformes au contrat.

| Page | Règles à afficher |
|---|---|
| `pv.depot-multiple` | Encadré **toujours déplié et très visible** (couleur d'avertissement) : le format exact `FILIERE[-SOUSFILIERE]_NIVEAU_GROUPE_AAAA-MM-JJ.pdf` ; 3 exemples ; groupe = A à F, ou X s'il n'y a pas de groupe ; la date est celle de la délibération (AAAA-MM-JJ) ; l'année scolaire se choisit dans la page, pas dans le nom ; formats PDF, JPG, PNG, 20 Mo max par fichier ; un seul PV par classe et par année ; un fichier mal nommé n'est pas rejeté, il passe en rouge et se corrige dans le tableau. Un bloc dépliable « Codes utilisables » liste, d'après `$referentiels`, les codes de filières (avec leur cycle), de sous-filières et de niveaux que l'utilisateur a le droit d'utiliser. |
| `pv.create` / `pv.edit` | Un seul PV par classe et par année ; le niveau doit correspondre au cycle de la filière ; la sous-filière ne se choisit que si la spécialisation existe ; groupe vide s'il n'y a pas de groupe ; date de délibération pas dans le futur ; fichier PDF, JPG ou PNG, 20 Mo max ; en modification, le fichier n'est à fournir que pour le remplacer. |
| `pv.index` | Choisir au moins l'année pour affiner ; un chef de département ne voit que les PV de ses filières ; la recherche par matricule viendra dans une prochaine version. |
| `pv.show` | Chaque consultation et chaque téléchargement est enregistré dans le journal d'audit. |
| `pv.corbeille` | Les PV supprimés sont conservés ; seul le directeur adjoint peut les restaurer ; un PV supprimé ne bloque plus le dépôt d'un nouveau PV pour la même classe. |
| `admin.utilisateurs.*` | Un chef de département ne voit que les filières qui lui sont affectées ; désactiver un compte plutôt que le supprimer ; ses PV restent conservés ; toutes ces actions sont journalisées. |
| `admin.filieres.*`, `admin.sous-filieres.*` | Les codes sont en majuscules et chiffres uniquement, sans `_` ni `-`, car ils servent à lire les noms de fichiers ; changer un code rend invalides les noms de fichiers qui utilisaient l'ancien ; une filière rattachée à des PV ne se supprime pas, elle se désactive. |
| `admin.annees.*`, `admin.departements.*` | Format du libellé `AAAA-AAAA` ; une année ou un département utilisé par des PV ne se supprime pas. |
| `admin.audit.index` | Journal en lecture seule : il ne peut être ni modifié ni supprimé. |
| Page de connexion | Pas d'inscription : les comptes sont créés par le directeur adjoint. |

## 10. Git

Branches : `main` (protégée, rien n'y est poussé directement), `develop` (intégration), `feat/<initiales>/<sujet>` (ex. `feat/kc/migrations`). PR vers `develop`, 1 relecture minimum (par quelqu'un d'autre que l'auteur). Commits en français, courts, à l'impératif : `Ajoute la migration pvs`. `git pull --rebase origin develop` avant chaque push. `.env` jamais commité. Après chaque merge dans `develop`, `php artisan migrate:fresh --seed` doit passer sur la machine de chacun.

Ordre de livraison : (0) Dev A pousse le squelette → (1) en parallèle : migrations+seeders (B), modèles+policies+routes (A), vues avec données factices (C) → (2) contrôleurs branchés (B), vues branchées (C) → (3) intégration, tests d'autorisation, recette.

Avant chaque pull request : `git status` propre (ni `.env`, ni `vendor/`, ni `node_modules/`) ; formater uniquement SES fichiers avec `vendor/bin/pint <dossiers à soi>` (jamais `vendor/bin/pint` sans argument, il reformaterait les fichiers des autres) ; `php artisan route:list` sans erreur ; si des migrations existent, `php artisan migrate:fresh --seed` sans erreur ; `git pull --rebase origin develop` puis `git push -u origin <sa branche>`. Ouvrir la PR vers `develop` sur GitHub avec une description (ce qui est fait, comment tester) ; elle est relue par une autre personne puis fusionnée avec « Create a merge commit ». Après fusion : `git checkout develop`, `git pull`, `composer install`, `npm install`, puis `php artisan migrate:fresh --seed` si des migrations ont changé.
Règles de sécurité Git : jamais de `git push --force` ; jamais de merge d'une PR sans relecture par quelqu'un d'autre que l'auteur (seule exception : la PR de fondation de Dev A, avant la protection des branches) ; jamais de commit de `.env`, `vendor/` ou `node_modules/` ; en cas de conflit sur un fichier qui n'est pas à soi, on ne le résout pas, on prévient le propriétaire.
Ordre de merge conseillé : (1) PR de fondation de Dev A ; (2) PR migrations de Dev B (elle débloque la connexion et toutes les pages qui lisent la base) ; (3) PR seeders de Dev B et `UtilisateurDaSeeder` de Dev A ; (4) les PR de vues de Dev C et de contrôleurs de Dev B, dans n'importe quel ordre ; (5) PR de Dev A : contrôleurs des comptes et de l'audit, tests.

## 11. Qui corrige quoi : erreurs fréquentes

Quand une erreur apparaît, on identifie d'abord à qui appartient le fichier concerné (§8). On ne corrige jamais le fichier d'un autre : on lui envoie le message exact (quel fichier, quelle ligne, quelle correction attendue).

| Message d'erreur | Cause probable | Responsable |
|---|---|---|
| `Unknown column`, `Column not found` | colonne absente de la base locale : soit les migrations ne sont pas encore dans `develop` (ou pas rejouées : `php artisan migrate:fresh --seed`), soit la migration ne respecte pas le §2 | Dev B |
| `Table ... doesn't exist` | migrations pas encore faites ou pas rejouées | Dev B |
| `Class ... not found`, `Target class does not exist` | fichier manquant ou nom mal orthographié (le nom du fichier doit être identique au nom de la classe) ; essayer `composer dump-autoload --no-scripts` | propriétaire du dossier (§8) |
| `Route [...] not defined` | nom de route absent ou faute de frappe dans la vue : comparer au §6 | Dev A (routes) ou Dev C (vue) |
| `Call to undefined method` / `relationship` sur un modèle | relation absente ou mal nommée : comparer au §3 | Dev A |
| `View [...] not found` | vue manquante ou mal nommée | Dev C |
| `Undefined variable $...` dans une vue | le contrôleur n'envoie pas la variable du §7, ou la vue en attend une autre | Dev B (contrôleur) ou Dev C (vue) : comparer au §7 |
| Page « 403 » | droits : policy ou Gate | Dev A |
| Erreur de validation inattendue | règle de la FormRequest (Dev B) ou nom de champ du formulaire différent du §7 (Dev C) | Dev B ou Dev C |
| Erreur dans un seeder | `ReferentielsSeeder` : Dev B ; `UtilisateurDaSeeder` : Dev A | selon le fichier |
| Erreur `npm`, Vite, CSS | front | Dev C |
| Conflit de fusion (merge/rebase) | deux personnes ont modifié le même fichier | on prévient les deux, le propriétaire tranche |
| Version de PHP, `composer install` qui échoue | environnement : PHP 8.4 minimum | chacun chez soi ; si le problème persiste, Dev A |

Pièges déjà rencontrés : `composer dump-autoload` peut sembler bloqué (utiliser `--no-scripts`) ; dans PowerShell, `$` dans des guillemets doubles est remplacé avant d'arriver à PHP (préférer un fichier ou des guillemets simples) ; les avertissements « CRLF will be replaced by LF » sont sans conséquence ; `php artisan migrate:fresh --seed` efface toutes les données locales (c'est voulu en développement) ; le nom d'un fichier de modèle doit correspondre exactement au nom de la classe.
