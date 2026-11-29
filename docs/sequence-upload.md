# Diagramme de séquence : dépôt de PV

## Dépôt simple

```mermaid
sequenceDiagram
    actor U as Utilisateur connecte
    participant N as Navigateur
    participant R as Route pv.create
    participant C as PvController
    participant P as PvPolicy
    participant F as FormRequest Pv
    participant S as PvStockageService
    participant M as Modele Pv
    participant A as Activity log

    U->>N: Ouvrir la page de depot simple
    N->>R: GET route pv.create
    R->>C: create
    C->>P: authorize create sur Pv
    P-->>C: autorise
    C-->>N: Vue pv.create avec annees filieres niveaux groupes

    U->>N: Choisir une filiere
    N->>R: GET route ajax.sous-filieres
    R-->>N: JSON sous-filieres de la filiere
    U->>N: Choisir une filiere
    N->>R: GET route ajax.niveaux
    R-->>N: JSON niveaux du cycle de la filiere

    U->>N: Remplir le formulaire et choisir un fichier
    N->>R: POST route pv.store
    R->>C: store
    C->>P: authorize create avec la filiere
    P-->>C: autorise
    C->>F: Valider les champs et le fichier

    Note over F: Champs annee academique filiere sous-filiere niveau groupe date observations fichier
    Note over F: Fichier PDF JPG PNG et 20 Mo maximum
    Note over F: Date de deliberation pas dans le futur
    Note over F: Niveau conforme au cycle de la filiere
    Note over F: Un seul PV actif par combinaison annee filiere sous-filiere niveau groupe avec whereNull deleted_at
    Note over F: Filiere autorisee pour un chef de departement

    F-->>C: Donnees validees
    C->>S: enregistrer avec le fichier upload
    S-->>C: chemin annee code filiere uuid extension
    C->>M: Creer le PV avec les métadonnees et fichier_hash SHA-256
    M->>A: Journaliser la creation
    M-->>C: PV cree avec created_by
    C-->>N: Redirection ou JSON 201 avec id message url avertissement
    N-->>U: Message de succes et lien vers le PV
```

## Dépôt multiple

```mermaid
sequenceDiagram
    actor U as Utilisateur connecte
    participant N as Navigateur
    participant R as Route pv.depot-multiple
    participant C as PvController
    participant P as PvPolicy
    participant S as Serveur PHP
    participant ST as PvStockageService
    participant M as Modele Pv
    participant A as Activity log

    U->>N: Ouvrir la page de depot multiple
    N->>R: GET route pv.depot-multiple
    R->>C: depotMultiple
    C->>P: authorize create sur Pv
    P-->>C: autorise
    C-->>N: Vue depot_multiple avec annees groupes referentiels

    U->>N: Choisir une annee une seule fois
    U->>N: Glisser deposer plusieurs fichiers
    N->>N: Lire chaque nom FILIERE SOUSFILIERE NIVEAU GROUPE DATE
    N->>N: Remplir une ligne modifiable par fichier avec $referentiels
    N->>N: Marquer chaque ligne reconnu ou a corriger

    loop Pour chaque ligne complete et dans l ordre
        N->>R: POST route pv.store en FormData avec CSRF et Accept application/json
        R->>C: store
        C->>P: authorize create avec la filiere
        P-->>C: autorise ou refuse

        alt Valide et autorise
            C->>S: Verifier les limites upload_max_filesize et post_max_size
            C->>ST: enregistrer avec le fichier upload
            ST-->>C: chemin annee code filiere uuid extension
            C->>M: Creer le PV avec fichier_hash SHA-256
            M->>A: Journaliser la creation
            M-->>C: PV cree
            C-->>N: JSON 201 avec id message url avertissement
            N->>N: Afficher succes et verrouiller la ligne
        else Erreur de validation ou droit refuse
            C-->>N: JSON 422 avec message et errors
            N->>N: Afficher echec avec le message et bouton Reessayer
        end
    end

    N-->>U: Afficher le bilan des lignes reussies et corriger les lignes en echec
```

## Règles appliquées au dépôt

- Un seul PV est enregistre par requete `pv.store`. Le depot multiple envoie une requete par fichier, l'une apres l'autre.
- Le disque prive `pv` est utilise, avec la racine `storage/app/private/pv` et le chemin `{annee}/{filiere_code}/{uuid}.{ext}`. Le disque public n'est jamais utilise.
- Les types acceptes sont PDF, JPG et PNG, avec une taille maximale de 20 Mo par fichier.
- Le nom de fichier sert uniquement au pre-remplissage cote client. Le serveur valide les champs envoyes et non le nom du fichier.
- Un avertissement non bloquant est renvoye dans le JSON de succes lorsqu'un fichier de meme hash existe deja.
- Aucune ligne n'est depotee tant qu'une ligne du tableau est incomplete ou marquee a corriger.
- Toute creation de PV est journalisee dans `activity_log`.
