# Droits par rôle

```mermaid
flowchart LR
    U["Utilisateur connecté et actif"]
    DA["Directeur adjoint — rôle da"]
    CD["Chef de département — rôle chef_departement"]
    PIVOT["filiere_user — filières autorisées du CD"]

    U --> DA
    U --> CD
    CD --> PIVOT

    subgraph GATES["Gates réservées au DA"]
        G1["gerer-utilisateurs"]
        G2["gerer-referentiels"]
        G3["voir-audit"]
        G4["voir-corbeille"]
    end

    DA --> G1
    DA --> G2
    DA --> G3
    DA --> G4
    CD -. refusé .-> G1
    CD -. refusé .-> G2
    CD -. refusé .-> G3
    CD -. refusé .-> G4

    subgraph POLICY["PvPolicy"]
        V1["viewAny — utilisateur actif"]
        V2["view — DA ou filière autorisée"]
        V3["create — DA ou filière autorisée"]
        V4["update — DA ou filière autorisée"]
        V5["delete — DA ou filière autorisée"]
        V6["restore — DA uniquement"]
        V7["forceDelete — toujours false"]
    end

    U --> V1
    DA --> V2
    DA --> V3
    DA --> V4
    DA --> V5
    DA --> V6
    PIVOT --> V2
    PIVOT --> V3
    PIVOT --> V4
    PIVOT --> V5
    CD -. refusé .-> V6
    V7 --> INTERDIT["Suppression définitive interdite"]

    subgraph ROUTES_PV["Routes PV"]
        RP1["pv.index — liste filtrée"]
        RP2["pv.create — formulaire simple"]
        RP3["pv.depot-multiple — tableau éditable"]
        RP4["pv.store — un PV par requête"]
        RP5["pv.show / pv.apercu / pv.telecharger — consultation"]
        RP6["pv.edit / pv.update — modification"]
        RP7["pv.destroy — soft delete"]
        RP8["pv.corbeille / pv.restaurer — DA"]
    end

    V1 --> RP1
    V3 --> RP2
    V3 --> RP3
    V3 --> RP4
    V2 --> RP5
    V4 --> RP6
    V5 --> RP7
    G4 --> RP8
    V6 --> RP8

    subgraph ROUTES_AJAX["Routes AJAX — utilisateur connecté"]
        AJ1["ajax.sous-filieres"]
        AJ2["ajax.niveaux"]
    end

    U --> AJ1
    U --> AJ2

    subgraph ROUTES_ADMIN["Routes admin — DA uniquement"]
        RA1["admin.utilisateurs.*"]
        RA2["admin.departements.* / admin.filieres.* / admin.sous-filieres.* / admin.annees.*"]
        RA3["admin.audit.index — lecture seule"]
    end

    G1 --> RA1
    G2 --> RA2
    G3 --> RA3

    subgraph DONNEES["Données et journal"]
        SD["Soft deletes — deleted_at"]
        AL["activity_log — créations, consultations, téléchargements, suppressions, restaurations"]
    end

    RP7 --> SD
    RP8 --> SD
    RP4 --> AL
    RP6 --> AL
    RP7 --> AL
    RP8 --> AL
    INTERDIT -. jamais appliqué .-> SD
```

## Tableau récapitulatif

| Élément | Directeur adjoint (`da`) | Chef de département (`chef_departement`) |
|---|---|---|
| Périmètre des PV | Tous les PV | Uniquement les filières affectées dans `filiere_user`, via `idsFilieresAutorisees()` |
| `viewAny` | Autorisé si le compte est actif | Autorisé si le compte est actif |
| `view` | Tous les PV, y compris supprimés | PV actifs de ses filières uniquement |
| `create` | Autorisé | Autorisé pour une filière autorisée, vérifié aussi dans la FormRequest |
| `update` et `delete` | Autorisés sur tous les PV | Autorisés sur les PV de ses filières uniquement |
| `restore` | Autorisé | Refusé |
| `forceDelete` | Toujours `false` | Toujours `false` |
| Gates `gerer-utilisateurs`, `gerer-referentiels`, `voir-audit`, `voir-corbeille` | Autorisées | Refusées |
| Routes `pv.index`, `pv.create`, `pv.depot-multiple`, `pv.store`, `pv.show`, `pv.apercu`, `pv.telecharger`, `pv.edit`, `pv.update`, `pv.destroy` | Autorisées | Autorisées dans la limite de ses filières |
| Routes `pv.corbeille` et `pv.restaurer` | Autorisées | Refusées |
| Routes `admin.utilisateurs.*`, `admin.departements.*`, `admin.filieres.*`, `admin.sous-filieres.*`, `admin.annees.*`, `admin.audit.index` | Autorisées | Refusées par le middleware `role:da` et les gates |
| Routes `ajax.sous-filieres` et `ajax.niveaux` | Autorisées | Autorisées, avec référentiels limités à ses filières |
| Suppression | Soft delete via `deleted_at`, sans suppression définitive | Soft delete via `deleted_at`, sans suppression définitive |
| Journal `activity_log` | Créations, consultations, téléchargements, suppressions et restaurations journalisées | Créations, consultations, téléchargements et suppressions journalisées |
