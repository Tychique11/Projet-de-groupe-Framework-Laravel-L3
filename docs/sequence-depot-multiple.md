# Diagramme de séquence : dépôt multiple

```mermaid
sequenceDiagram
    actor U as Utilisateur connecté (DA ou CD)
    participant N as Navigateur
    participant R as Route pv.depot-multiple
    participant C as PvController@depotMultiple
    participant P as PvPolicy
    participant V as Vue pv.depot-multiple
    participant J as Parseur JS pur parserNomPv
    participant T as Tableau éditable
    participant S as Route pv.store
    participant B as PvController@store

    U->>N: Ouvrir la page de dépôt multiple
    N->>R: GET route pv.depot-multiple
    R->>C: depotMultiple
    C->>P: authorize create sur Pv
    P-->>C: autorisé pour DA ou CD avec filière autorisée
    C-->>N: Vue pv.depot-multiple
    Note over N,V: $annees, $groupes et $referentiels sont fournis à la vue

    U->>N: Choisir une seule année académique
    U->>N: Glisser-déposer plusieurs fichiers
    N->>J: parserNomPv avec le nom et $referentiels
    Note over J: JavaScript pur, aucune requête serveur
    J-->>N: {valide, donnees, erreurs}
    N->>T: Créer une ligne éditable par fichier
    T-->>U: Ligne reconnue vert ou à corriger rouge

    U->>N: Cliquer sur Déposer
    loop Pour chaque fichier, séquentiellement
        N->>N: Vérifier que la ligne est complète
        N->>S: POST pv.store en FormData avec CSRF et Accept application/json
        S->>B: store
        B->>P: authorize create avec filiere_id
        P-->>B: autorisé ou refusé
        alt Validation et autorisation réussies
            B-->>N: 201 {id, message, url, avertissement}
            N->>T: Afficher ✓ et verrouiller la ligne
            Note over N: Barre de progression avancée d'une ligne
        else Erreur de validation ou refus
            B-->>N: 422 {message, errors}
            N->>T: Afficher ✗ avec le message et Réessayer
            Note over N: Barre de progression avancée d'une ligne
        end
    end

    N-->>U: Résumé final, lignes réussies et lignes à corriger
```

## Règles appliquées

- Une seule année académique est choisie pour tout le lot de fichiers.
- Format des noms : `FILIERE[-SOUSFILIERE]_NIVEAU_GROUPE_AAAA-MM-JJ.ext`, avec `ext` valant pdf, jpg, jpeg ou png.
- Groupe : `A`, `B`, `C`, `D`, `E`, `F` ou `X` s'il n'y a pas de groupe.
- Fichier PDF, JPG ou PNG de 20 Mo maximum par fichier.
- Un seul PV actif par classe et par année académique.
- Le nom du fichier sert uniquement au préremplissage : côté serveur, seuls les champs envoyés font foi.
