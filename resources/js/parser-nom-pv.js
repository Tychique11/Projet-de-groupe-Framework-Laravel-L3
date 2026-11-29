const EXTENSIONS = ['pdf', 'jpg', 'jpeg', 'png'];
const GROUPES = ['A', 'B', 'C', 'D', 'E', 'F', 'X'];

function dateValide(valeur) {
    if (! /^\d{4}-\d{2}-\d{2}$/.test(valeur)) {
        return false;
    }

    const [annee, mois, jour] = valeur.split('-').map(Number);
    const date = new Date(Date.UTC(annee, mois - 1, jour));

    return date.getUTCFullYear() === annee
        && date.getUTCMonth() === mois - 1
        && date.getUTCDate() === jour;
}

export function parserNomPv(nomFichier, referentiels) {
    const erreurs = [];
    const donnees = {
        annee_academique_id: '',
        filiere_id: '',
        sous_filiere_id: '',
        niveau_id: '',
        groupe: '',
        date_deliberation: '',
    };

    if (typeof nomFichier !== 'string' || nomFichier.trim() === '') {
        return { valide: false, donnees, erreurs: ['Le nom du fichier est vide.'] };
    }

    const morceaux = nomFichier.trim().split('.');
    if (morceaux.length !== 2) {
        return { valide: false, donnees, erreurs: ['Le nom ne doit contenir qu’un seul point, avant l’extension.'] };
    }

    const extension = morceaux[1].toLowerCase();
    if (! EXTENSIONS.includes(extension)) {
        erreurs.push('L’extension doit être pdf, jpg, jpeg ou png.');
    }

    const segments = morceaux[0].split('_');
    if (segments.length !== 4) {
        return { valide: false, donnees, erreurs: ['Le nom doit contenir quatre blocs séparés par des tirets bas.'] };
    }

    const blocFiliere = segments[0].toUpperCase();
    const codeNiveau = segments[1].toUpperCase();
    const codeGroupe = segments[2].toUpperCase();
    const date = segments[3];
    const separateur = blocFiliere.indexOf('-');
    const codeFiliere = separateur === -1 ? blocFiliere : blocFiliere.slice(0, separateur);
    const codeSousFiliere = separateur === -1 ? '' : blocFiliere.slice(separateur + 1);

    if (separateur !== -1 && (codeSousFiliere === '' || codeSousFiliere.includes('-'))) {
        erreurs.push('Le code de sous-filière est invalide.');
    }

    const filieres = (referentiels && referentiels.filieres) || [];
    const niveaux = (referentiels && referentiels.niveaux) || [];
    const filiere = filieres.find((element) => String(element.code).toUpperCase() === codeFiliere);

    if (! filiere) {
        erreurs.push('Code de filière inconnu ou filière non autorisée.');
    } else {
        donnees.filiere_id = String(filiere.id);

        if (codeSousFiliere !== '') {
            const sousFiliere = (filiere.sous_filieres || []).find(
                (element) => String(element.code).toUpperCase() === codeSousFiliere
            );

            if (! sousFiliere) {
                erreurs.push('Code de sous-filière inconnu ou non autorisé.');
            } else {
                donnees.sous_filiere_id = String(sousFiliere.id);
            }
        }
    }

    const niveau = niveaux.find((element) => String(element.code).toUpperCase() === codeNiveau);
    if (! niveau) {
        erreurs.push('Code de niveau inconnu.');
    } else {
        donnees.niveau_id = String(niveau.id);

        if (filiere && niveau.cycle !== filiere.cycle) {
            erreurs.push('Le niveau ne correspond pas au cycle de la filière.');
        }
    }

    if (! GROUPES.includes(codeGroupe)) {
        erreurs.push('Le groupe doit être A, B, C, D, E, F ou X.');
    } else {
        donnees.groupe = codeGroupe === 'X' ? '' : codeGroupe;
    }

    if (! dateValide(date)) {
        erreurs.push('La date doit être au format AAAA-MM-JJ et être une date réelle.');
    } else {
        donnees.date_deliberation = date;
    }

    return { valide: erreurs.length === 0, donnees, erreurs };
}
