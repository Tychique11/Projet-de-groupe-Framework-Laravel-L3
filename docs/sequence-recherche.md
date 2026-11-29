# Diagramme de séquence : recherche, consultation, corbeille et restauration

## Recherche et filtrage

```mermaid
sequenceDiagram
    actor U as Utilisateur connecte
    participant N as Navigateur
    participant R as Route pv.index
    participant C as PvController
    participant P as PvPolicy
    participant M as Modele Pv

    U->>N: Ouvrir la page de recherche
    N->>R: GET route pv.index avec filtres en query string
    R->>C: index
    C->>P: authorize viewAny
    P-->>C: autorise si utilisateur connecte actif
    C->>M: accessiblePar utilisateur puis filtrer avec les criteres
    Note over M: Criteres annee academique filiere sous-filiere niveau groupe
    Note over M: Un chef de departement ne voit que les PV de ses filieres autorisees
    M-->>C: Pv pagines avec relations chargees
    C-->>N: Vue pv.index avec pvs criteres annees filieres niveaux groupes
    N-->>U: Afficher le tableau des resultats et les filtres

    U->>N: Changer un filtre ou une page
    N->>R: GET route pv.index avec filtres conserves
    R-->>N: Nouvelle page de resultats
```

## Consultation, aperçu et téléchargement

```mermaid
sequenceDiagram
    actor U as Utilisateur connecte
    participant N as Navigateur
    participant R as Routes pv.show pv.apercu pv.telecharger
    participant C as PvController
    participant P as PvPolicy
    participant M as Modele Pv
    participant ST as Disque prive pv
    participant A as Activity log

    U->>N: Ouvrir le detail d un PV
    N->>R: GET route pv.show
    R->>C: show
    C->>P: authorize view sur le PV
    P-->>C: autorise si DA ou filiere autorisee pour un CD
    C->>M: Charger le PV avec ses relations
    M-->>C: PV et metadonnees
    C->>A: Journaliser la consultation
    C-->>N: Vue pv.show avec apercu integre et actions selon les droits

    N->>R: GET route pv.apercu
    R->>C: apercu
    C->>P: authorize view sur le PV
    P-->>C: autorise
    C->>M: Lire fichier_path fichier_mime et fichier_nom_original
    C->>ST: Ouvrir le fichier en flux
    ST-->>C: Flux du fichier
    C->>A: Journaliser evenement consulte
    C-->>N: Reponse inline pour iframe PDF ou image

    U->>N: Cliquer sur Telecharger
    N->>R: GET route pv.telecharger
    R->>C: telecharger
    C->>P: authorize view sur le PV
    P-->>C: autorise
    C->>M: Lire fichier_path fichier_mime et fichier_nom_original
    C->>ST: Ouvrir le fichier en flux
    ST-->>C: Flux du fichier
    C->>A: Journaliser evenement telecharge
    C-->>N: Reponse avec fichier joint
    N-->>U: Telechargement du fichier original
```

## Corbeille et restauration

```mermaid
sequenceDiagram
    actor DA as Directeur Adjoint
    participant N as Navigateur
    participant R as Routes pv.corbeille pv.restaurer
    participant C as PvController
    participant G as Gate voir-corbeille
    participant P as PvPolicy
    participant M as Modele Pv
    participant A as Activity log

    DA->>N: Ouvrir la corbeille
    N->>R: GET route pv.corbeille
    R->>C: corbeille
    C->>G: autoriser voir-corbeille
    G-->>C: autorise uniquement pour le role da
    C->>M: Recuperer les PV supprimes avec suppresseur
    M-->>C: Pv pagines avec suppresseur
    C-->>N: Vue pv.corbeille avec boutons restaurer
    N-->>DA: Afficher qui a supprime et quand

    DA->>N: Cliquer sur Restaurer
    N->>R: PATCH route pv.restaurer
    R->>C: restaurer
    C->>G: autoriser voir-corbeille
    G-->>C: autorise
    C->>P: authorize restore
    P-->>C: autorise uniquement pour le role da
    C->>M: Restaurer le PV et effacer deleted_at et deleted_by
    M->>A: Journaliser la restauration
    M-->>C: PV restaure
    C-->>N: Redirection vers la liste avec message de succes
    N-->>DA: PV a nouveau actif et consultable
```

## Règles appliquées à la recherche et à la corbeille

- Toute liste de PV passe par `Pv::accessiblePar(auth()->user())` et le controleur appelle `$this->authorize(...)`.
- Un Chef de departement ne voit que les PV des filieres qui lui sont affectees dans `filiere_user`. Il n'a aucun acces `pv.corbeille` ni `pv.restaurer`.
- Les filtres actifs sont transmis a la vue dans `$criteres` et conserves dans la pagination.
- La consultation et le telechargement sont journalises dans `activity_log` via le package Spatie activitylog.
- Les fichiers sont accessibles uniquement par `pv.apercu` et `pv.telecharger`, jamais par un lien direct vers le stockage.
- La suppression est toujours un soft delete. Le `forceDelete` est refuse par la policy et aucun `forceDelete` n'est applique aux PV.
- Un PV restaure redevient actif et peut etre consulte selon les droits habituels de filiere.
