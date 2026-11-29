# Modèle conceptuel de données

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        string role
        string telephone "nullable"
        boolean is_active
        bigint created_by FK "nullable"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "nullable"
    }

    departements {
        bigint id PK
        string code UK
        string nom
        timestamp created_at
        timestamp updated_at
    }

    filieres {
        bigint id PK
        bigint departement_id FK
        string code
        string nom
        string cycle
        smallint annee_debut "nullable"
        smallint annee_fin "nullable"
        boolean actif
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "nullable"
    }

    sous_filieres {
        bigint id PK
        bigint filiere_id FK
        string code
        string nom
        boolean actif
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "nullable"
    }

    annees_academiques {
        bigint id PK
        string libelle UK
        smallint annee_debut
        smallint annee_fin
        timestamp created_at
        timestamp updated_at
    }

    niveaux {
        bigint id PK
        string code UK
        string libelle
        string cycle
        tinyint ordre
        timestamp created_at
        timestamp updated_at
    }

    filiere_user {
        bigint id PK
        bigint user_id FK
        bigint filiere_id FK
        timestamp created_at
        timestamp updated_at
    }

    pvs {
        bigint id PK
        bigint annee_academique_id FK
        bigint filiere_id FK
        bigint sous_filiere_id FK "nullable"
        bigint niveau_id FK
        string groupe "nullable"
        date date_deliberation
        string fichier_path
        string fichier_nom_original
        string fichier_mime
        unsignedbigint fichier_taille
        char fichier_hash
        text observations "nullable"
        bigint created_by FK
        bigint updated_by FK "nullable"
        bigint deleted_by FK "nullable"
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at "nullable"
    }

    activity_log {
        bigint id PK
        string log_name "nullable"
        text description
        string subject_type "nullable"
        bigint subject_id "nullable"
        string event "nullable"
        string causer_type "nullable"
        bigint causer_id "nullable"
        json attribute_changes "nullable"
        json properties "nullable"
        timestamp created_at "nullable"
        timestamp updated_at "nullable"
    }

    departements ||--o{ filieres : "contient"
    users ||--o{ filiere_user : "affecte"
    filieres ||--o{ filiere_user : "affectee"
    filieres ||--o{ sous_filieres : "contient"
    annees_academiques ||--o{ pvs : "concerne"
    filieres ||--o{ pvs : "classe"
    sous_filieres |o--o{ pvs : "option"
    niveaux ||--o{ pvs : "niveau"
    users ||--o{ pvs : "cree"
    users |o--o{ pvs : "modifie"
    users |o--o{ pvs : "supprime"
    users |o--o{ users : "cree"
```

## Règles métier

- Chaque table possède une clé primaire `id` en bigint et les colonnes `created_at` et `updated_at`, sauf précision contraire ci-dessus.
- `users.email` est unique ; `filieres` est unique sur la paire `(code, cycle)` ; `sous_filieres` est unique sur la paire `(filiere_id, code)` ; `annees_academiques.libelle` et `niveaux.code` sont uniques.
- La table pivot `filiere_user` est unique sur la paire `(user_id, filiere_id)` : un utilisateur n'est affecté qu'une fois à une même filière.
- Les codes de `filieres` et de `sous_filieres` contiennent uniquement des majuscules A-Z et des chiffres, sans tiret ni tiret bas, car ils servent à lire les noms de fichiers.
- Les suppressions sont des soft deletes via `deleted_at` sur `users`, `filieres`, `sous_filieres` et `pvs`. Aucun `forceDelete` n'est appliqué à ces tables.
- Aucune clé étrangère vers `users` n'utilise `cascadeOnDelete` : l'auteur, le modificateur et le suppresseur d'un PV sont toujours conservés. Les relations vers les utilisateurs supprimés utilisent `withTrashed()`.
- Un seul PV actif, non supprimé, est autorisé par combinaison `(annee_academique_id, filiere_id, sous_filiere_id, niveau_id, groupe)`. Il s'agit du PV final annuel de la classe, vérifié par validation avec `Rule::unique` et `whereNull('deleted_at')`, et non par un index unique.
- Pour remplacer un PV, on supprime d'abord l'ancien par soft delete, puis on dépose le nouveau ; un PV supprimé ne bloque plus le dépôt d'un nouveau PV pour la même classe.
- Il n'existe aucune notion de semestre : un PV couvre l'année académique entière. Le champ `groupe` représente une classe ou une répartition, jamais un semestre.
- Un index est prévu sur `(filiere_id, annee_academique_id, niveau_id)` et sur `fichier_hash` (SHA-256) pour la détection de doublons.
- La table `activity_log` est fournie par le package Spatie activitylog et n'est pas modifiée.
