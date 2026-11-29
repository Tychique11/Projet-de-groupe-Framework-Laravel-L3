# Cas d'utilisation

```mermaid
flowchart LR
    DA[Directeur Adjoint]
    CD[Chef de departement]
    SYS[Application de gestion des PV]

    subgraph SYSTEME[Application de gestion des PV]
        UC1[Se connecter]
        UC2[Deposer un PV]
        UC3[Deposer plusieurs PV]
        UC4[Rechercher et filtrer des PV]
        UC5[Consulter un PV avec audit]
        UC6[Telecharger un PV]
        UC7[Modifier un PV]
        UC8[Supprimer un PV]
        UC9[Restaurer un PV]
        UC10[Gerer les comptes]
        UC11[Gerer les referentiels]
        UC12[Consulter le journal daudit]
    end

    DA --- UC1
    CD --- UC1
    CD --- UC2
    CD --- UC3
    DA --- UC2
    DA --- UC3
    CD --- UC4
    DA --- UC4
    CD --- UC5
    DA --- UC5
    CD --- UC6
    DA --- UC6
    CD --- UC7
    DA --- UC7
    CD --- UC8
    DA --- UC8
    DA --- UC9
    DA --- UC10
    DA --- UC11
    DA --- UC12
    UC1 --- SYS
    UC2 --- SYS
    UC3 --- SYS
    UC4 --- SYS
    UC5 --- SYS
    UC6 --- SYS
    UC7 --- SYS
    UC8 --- SYS
    UC9 --- SYS
    UC10 --- SYS
    UC11 --- SYS
    UC12 --- SYS
```

## Acteurs

- Directeur Adjoint (rôle `da`) : administrateur de l'application. Il accède à tous les PV, à la corbeille, aux comptes, aux référentiels et au journal d'audit.
- Chef de département (rôle `chef_departement`) : utilisateur affecté à une ou plusieurs filières via la table `filiere_user`. Il ne voit et ne gère que les PV de ces filières.

## Description des cas d'utilisation

- Se connecter : les deux acteurs se connectent avec un compte créé par le Directeur Adjoint. Il n'y a pas d'inscription publique. Un compte désactivé (`is_active = false`) est déconnecté par le middleware `actif`.
- Deposer un PV : via `pv.create` puis `pv.store`, l'utilisateur renseigne une seule fiche par requête, choisit un fichier PDF, JPG ou PNG de 20 Mo maximum et valide les règles du contrat. Le Directeur Adjoint peut choisir toutes les filières ; le Chef de département uniquement ses filières affectées.
- Deposer plusieurs PV : via `pv.depot-multiple`, l'utilisateur choisit une année académique puis glisse-dépose plusieurs fichiers. Le JavaScript lit leur nom au format `FILIERE[-SOUSFILIERE]_NIVEAU_GROUPE_AAAA-MM-JJ.ext` et pré-remplit une ligne modifiable par fichier. Chaque ligne est envoyée séparément à `pv.store` en JSON, avec un statut de réussite ou d'erreur et un bouton pour réessayer.
- Rechercher et filtrer des PV : via `pv.index`, l'utilisateur filtre par année, filière, sous-filière, niveau et groupe. La liste est toujours restreinte aux filières autorisées pour un Chef de département. La recherche par matricule est prévue pour une version ultérieure.
- Consulter un PV avec audit : via `pv.show` et `pv.apercu`, l'utilisateur lit les métadonnées et l'aperçu du fichier. Chaque consultation est enregistrée dans `activity_log`.
- Telecharger un PV : via `pv.telecharger`, l'utilisateur récupère le fichier original. Chaque téléchargement est enregistré dans `activity_log`. L'accès au fichier se fait uniquement par le contrôleur et la policy, jamais par un lien direct vers le stockage.
- Modifier un PV : via `pv.edit` puis `pv.update`, l'utilisateur corrige les métadonnées et peut remplacer le fichier. Le fichier n'est à fournir que s'il doit être remplacé.
- Supprimer un PV : via `pv.destroy`, l'utilisateur effectue une soft delete. Le PV est conservé avec son auteur et la suppression est journalisée.
- Restaurer un PV : via `pv.corbeille` puis `pv.restaurer`, le Directeur Adjoint restaure un PV supprimé. Le Chef de département n'a pas accès à la corbeille.
- Gerer les comptes : le Directeur Adjoint crée, modifie, désactive, supprime et restaure les comptes des Chefs de département via `admin.utilisateurs.*`, et leur affecte des filières. La désactivation est préférée à la suppression.
- Gerer les referentiels : le Directeur Adjoint gère les départements, filières, sous-filières et années académiques via `admin.departements.*`, `admin.filieres.*`, `admin.sous-filieres.*` et `admin.annees.*`. Une filière utilisée par des PV est désactivée plutôt que supprimée.
- Consulter le journal daudit : via `admin.audit.index`, le Directeur Adjoint consulte les événements en lecture seule, avec filtres par utilisateur, date, événement et objet. Le journal ne peut être ni modifié ni supprimé.

## Droits d'accès

- Les droits sur les PV sont vérifiés par la `PvPolicy` : `viewAny`, `view`, `create`, `update`, `delete` et `restore`. Pour un Chef de département, `view`, `update`, `delete` et `create` exigent que la filière du PV appartienne à `idsFilieresAutorisees()`.
- La restauration et la suppression définitive sont réservées au Directeur Adjoint. La suppression définitive retourne toujours `false` : `forceDelete` n'est jamais autorisé.
- Les Gates réservées au Directeur Adjoint sont `gerer-utilisateurs`, `gerer-referentiels`, `voir-audit` et `voir-corbeille`.
- Les zones d'administration utilisent le middleware `role:da`. Les vues utilisent les directives `@can` du contrat et ne testent jamais le rôle à la main.
- Les actions sensibles demandent une confirmation, notamment la suppression d'un PV et la désactivation d'un compte.
