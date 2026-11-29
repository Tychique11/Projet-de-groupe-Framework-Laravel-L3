import { parserNomPv } from './parser-nom-pv.js';

const conteneur = document.getElementById('depot-multiple');

if (conteneur) {
    const referentiels = JSON.parse(document.getElementById('donnees-depot').textContent);
    const groupes = conteneur.dataset.groupes.split(',').filter((groupe) => groupe !== '');
    const cyclesAutorises = new Set(referentiels.filieres.map((filiere) => filiere.cycle));
    const niveauxAutorises = referentiels.niveaux.filter((niveau) => cyclesAutorises.has(niveau.cycle));
    const selectAnnee = document.getElementById('annee_academique_id');
    const zoneDepot = document.getElementById('zone-depot');
    const inputFichiers = document.getElementById('fichiers-pv');
    const boutonParcourir = document.getElementById('bouton-parcourir');
    const corpsTableau = document.getElementById('lignes-depot');
    const boutonDepot = document.getElementById('bouton-depot');
    const selection = document.getElementById('selection-fichiers');
    const resume = document.getElementById('resume-depot');
    const progression = document.getElementById('progression-depot');
    const progressionBarre = document.getElementById('progression-barre');
    const progressionTexte = document.getElementById('progression-texte');
    const urlStore = conteneur.dataset.urlStore;
    const jetonCsrf = conteneur.dataset.csrf;
    let lignes = [];
    let identifiant = 0;
    let depotEnCours = false;

    const formaterTaille = (octets) => {
        if (octets < 1024) {
            return octets + ' o';
        }
        if (octets < 1024 * 1024) {
            return (octets / 1024).toFixed(1) + ' Ko';
        }
        return (octets / (1024 * 1024)).toFixed(1) + ' Mo';
    };

    const creerOption = (valeur, libelle) => {
        const option = document.createElement('option');
        option.value = valeur;
        option.textContent = libelle;
        return option;
    };

    const evaluerLigne = (ligne) => {
        const donnees = ligne.donnees;
        const erreurs = [];
        const filiere = referentiels.filieres.find((element) => String(element.id) === String(donnees.filiere_id));
        const niveau = referentiels.niveaux.find((element) => String(element.id) === String(donnees.niveau_id));

        if (! donnees.filiere_id) {
            erreurs.push('Choisissez une filière.');
        }
        if (! donnees.niveau_id) {
            erreurs.push('Choisissez un niveau.');
        }
        if (filiere && niveau && filiere.cycle !== niveau.cycle) {
            erreurs.push('Le niveau ne correspond pas au cycle de la filière.');
        }
        if (! /^\d{4}-\d{2}-\d{2}$/.test(donnees.date_deliberation)) {
            erreurs.push('Choisissez une date de délibération.');
        }

        ligne.erreurs = erreurs;
        const erreursAffichees = [...(ligne.erreursParse || []), ...erreurs];
        ligne.statut = ligne.bloquee
            ? 'erreur'
            : ligne.verrouillee
                ? 'succes'
                : erreursAffichees.length === 0
                    ? 'reconnu'
                    : 'a_corriger';
    };

    const ligneEstPret = (ligne) => ligne.statut === 'reconnu' && ! ligne.bloquee && ! ligne.verrouillee;

    const mettreAJourResume = () => {
        const total = lignes.length;
        const prets = lignes.filter(ligneEstPret).length;
        const succes = lignes.filter((ligne) => ligne.statut === 'succes').length;
        const erreurs = lignes.filter((ligne) => ligne.statut === 'erreur').length;
        const traites = succes + erreurs;
        const pourcentage = total === 0 ? 0 : Math.round(traites * 100 / total);

        selection.textContent = total === 0
            ? 'Aucun fichier sélectionné.'
            : total + ' fichier(s) sélectionné(s), ' + prets + ' ligne(s) prête(s).';

        if (total === 0) {
            resume.textContent = 'Aucun fichier sélectionné.';
        } else if (depotEnCours) {
            resume.textContent = 'Dépôt en cours, ne fermez pas cette page.';
        } else if (! selectAnnee.value) {
            resume.textContent = 'Choisissez d’abord l’année académique.';
        } else if (succes > 0 || erreurs > 0) {
            resume.textContent = succes + ' PV déposé(s)' + (erreurs > 0 ? ', ' + erreurs + ' en erreur.' : '.');
        } else if (prets === total) {
            resume.textContent = total + ' ligne(s) prête(s) à être déposée(s).';
        } else {
            resume.textContent = 'Corrigez ' + (total - prets) + ' ligne(s) avant de déposer.';
        }

        progressionBarre.style.width = pourcentage + '%';
        progression.setAttribute('aria-valuenow', String(pourcentage));
        progressionTexte.textContent = traites + ' fichier(s) traité(s) sur ' + total + '.';
        boutonDepot.disabled = depotEnCours || total === 0 || prets !== total || ! selectAnnee.value;
    };

    const creerSelect = (ligne, nom, options, valeur, callback) => {
        const select = document.createElement('select');
        select.name = nom;
        select.className = 'form-control';
        select.disabled = ligne.verrouillee || ligne.bloquee || depotEnCours;
        select.setAttribute('aria-label', nom.replaceAll('_', ' '));

        options.forEach(([code, libelle]) => select.appendChild(creerOption(code, libelle)));
        select.value = valeur === null || valeur === undefined ? '' : String(valeur);
        select.addEventListener('change', () => {
            ligne.erreursParse = [];
            ligne.erreurs = [];
            ligne.message = '';
            callback(select.value);
            evaluerLigne(ligne);
            rendreTableau();
        });

        return select;
    };

    const creerCellule = (contenu, classe = '') => {
        const cellule = document.createElement('td');
        cellule.className = classe;
        if (typeof contenu === 'string') {
            cellule.textContent = contenu;
        } else {
            cellule.appendChild(contenu);
        }
        return cellule;
    };

    const rendreTableau = () => {
        corpsTableau.innerHTML = '';

        lignes.forEach((ligne) => {
            const rangee = document.createElement('tr');
            const donnees = ligne.donnees;
            const libellesStatut = {
                reconnu: '✓ Reconnu',
                a_corriger: '✗ À corriger',
                succes: '✓ Réussi',
                erreur: '✗ Erreur',
                en_cours: 'En cours',
            };
            const classesStatut = {
                reconnu: 'badge badge-success',
                a_corriger: 'badge badge-danger',
                succes: 'badge badge-success',
                erreur: 'badge badge-danger',
                en_cours: 'badge badge-primary',
            };

            rangee.appendChild(creerCellule(ligne.fichier.name, 'font-mono text-xs'));
            rangee.appendChild(creerCellule(formaterTaille(ligne.fichier.size), 'whitespace-nowrap text-muted'));

            rangee.appendChild(creerCellule(creerSelect(
                ligne,
                'filiere_id',
                [['', 'Choisir une filière'], ...referentiels.filieres.map((filiere) => [String(filiere.id), filiere.code + ' — ' + filiere.nom])],
                donnees.filiere_id,
                (valeur) => {
                    donnees.filiere_id = valeur;
                    donnees.sous_filiere_id = '';
                    donnees.niveau_id = '';
                }
            )));

            const filiere = referentiels.filieres.find((element) => String(element.id) === String(donnees.filiere_id));
            const sousFilieres = filiere ? filiere.sous_filieres || [] : [];
            rangee.appendChild(creerCellule(creerSelect(
                ligne,
                'sous_filiere_id',
                [['', 'Aucune sous-filière'], ...sousFilieres.map((sousFiliere) => [String(sousFiliere.id), sousFiliere.code])],
                donnees.sous_filiere_id,
                (valeur) => {
                    donnees.sous_filiere_id = valeur;
                }
            )));

            const niveaux = filiere
                ? niveauxAutorises.filter((niveau) => niveau.cycle === filiere.cycle)
                : niveauxAutorises;
            rangee.appendChild(creerCellule(creerSelect(
                ligne,
                'niveau_id',
                [['', 'Choisir un niveau'], ...niveaux.map((niveau) => [String(niveau.id), niveau.code])],
                donnees.niveau_id,
                (valeur) => {
                    donnees.niveau_id = valeur;
                }
            )));

            rangee.appendChild(creerCellule(creerSelect(
                ligne,
                'groupe',
                [['', 'X'], ...groupes.map((groupe) => [groupe, groupe])],
                donnees.groupe,
                (valeur) => {
                    donnees.groupe = valeur;
                }
            )));

            const date = document.createElement('input');
            date.type = 'date';
            date.name = 'date_deliberation';
            date.className = 'form-control';
            date.value = donnees.date_deliberation;
            date.max = new Date().toISOString().slice(0, 10);
            date.disabled = ligne.verrouillee || ligne.bloquee || depotEnCours;
            date.setAttribute('aria-label', 'date de délibération');
            date.addEventListener('change', () => {
                ligne.erreursParse = [];
                ligne.erreurs = [];
                ligne.message = '';
                donnees.date_deliberation = date.value;
                evaluerLigne(ligne);
                rendreTableau();
            });
            rangee.appendChild(creerCellule(date));

            const statut = document.createElement('span');
            statut.className = classesStatut[ligne.statut];
            statut.textContent = libellesStatut[ligne.statut];
            rangee.appendChild(creerCellule(statut));

            const message = document.createElement('div');
            message.className = 'text-xs text-muted';
            const erreurs = [...(ligne.erreursParse || []), ...(ligne.erreurs || [])];
            message.textContent = ligne.message || erreurs.join(' ');
            rangee.appendChild(creerCellule(message));

            const actions = document.createElement('div');
            actions.className = 'flex flex-wrap items-center gap-x-3 gap-y-2';
            actions.setAttribute('role', 'group');
            actions.setAttribute('aria-label', 'Actions pour le fichier ' + ligne.fichier.name);

            if (ligne.url) {
                const lien = document.createElement('a');
                lien.href = ligne.url;
                lien.className = 'text-link';
                lien.textContent = 'Voir le PV';
                actions.appendChild(lien);
            }

            if (ligne.statut === 'erreur' && ! ligne.verrouillee && ! ligne.bloquee && ! depotEnCours) {
                const bouton = document.createElement('button');
                bouton.type = 'button';
                bouton.className = 'btn btn-outline-neutral btn-compact';
                bouton.textContent = 'Réessayer';
                bouton.addEventListener('click', () => deposerLigne(ligne));
                actions.appendChild(bouton);
            }

            const retirer = document.createElement('button');
            retirer.type = 'button';
            retirer.className = 'btn btn-outline-neutral btn-compact';
            retirer.textContent = 'Retirer';
            retirer.disabled = depotEnCours || ligne.verrouillee;
            retirer.setAttribute('aria-label', 'Retirer le fichier ' + ligne.fichier.name);
            retirer.addEventListener('click', () => {
                lignes = lignes.filter((element) => element.id !== ligne.id);
                rendreTableau();
            });
            actions.appendChild(retirer);

            rangee.appendChild(creerCellule(actions));
            corpsTableau.appendChild(rangee);
        });

        mettreAJourResume();
    };

    const ajouterFichiers = (fichiers) => {
        Array.from(fichiers).forEach((fichier) => {
            const analyse = parserNomPv(fichier.name, referentiels);
            const ligne = {
                id: ++identifiant,
                fichier,
                donnees: { ...analyse.donnees, annee_academique_id: selectAnnee.value },
                statut: analyse.valide ? 'reconnu' : 'a_corriger',
                erreursParse: analyse.erreurs,
                erreurs: [],
                message: '',
                verrouillee: false,
                bloquee: false,
                url: '',
            };

            if (fichier.size > 20 * 1024 * 1024) {
                ligne.bloquee = true;
                ligne.message = 'Fichier trop volumineux : 20 Mo maximum par fichier.';
            }

            evaluerLigne(ligne);
            if (ligne.bloquee) {
                ligne.statut = 'erreur';
            }
            lignes.push(ligne);
        });

        rendreTableau();
    };

    const deposerLigne = async (ligne) => {
        ligne.statut = 'en_cours';
        ligne.message = 'Dépôt en cours…';
        rendreTableau();

        const formules = new FormData();
        formules.append('_token', jetonCsrf);
        Object.entries(ligne.donnees).forEach(([cle, valeur]) => {
            formules.append(cle, valeur === null || valeur === undefined ? '' : String(valeur));
        });
        formules.append('fichier', ligne.fichier, ligne.fichier.name);

        try {
            const reponse = await fetch(urlStore, {
                method: 'POST',
                body: formules,
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': jetonCsrf },
            });
            const resultat = await reponse.json();

            if (reponse.status === 201) {
                ligne.verrouillee = true;
                ligne.statut = 'succes';
                ligne.message = (resultat.message || 'PV déposé.') + (resultat.avertissement ? ' ' + resultat.avertissement : '');
                ligne.url = resultat.url || '';
                ligne.erreurs = [];
                ligne.erreursParse = [];
            } else if (reponse.status === 422) {
                ligne.statut = 'erreur';
                ligne.message = resultat.message || 'Le dépôt a été refusé.';
                ligne.erreurs = Object.values(resultat.errors || {}).flat();
            } else {
                ligne.statut = 'erreur';
                ligne.message = 'Le dépôt a échoué. Réessayez.';
            }
        } catch (erreur) {
            ligne.statut = 'erreur';
            ligne.message = 'Le serveur est injoignable. Réessayez.';
        }

        rendreTableau();
    };

    const deposerTout = async () => {
        if (! selectAnnee.value) {
            resume.textContent = 'Choisissez d’abord l’année académique.';
            return;
        }

        const incompletes = lignes.filter((ligne) => ! ligneEstPret(ligne) && ! ligne.verrouillee);
        if (incompletes.length > 0) {
            resume.textContent = 'Corrigez les lignes en rouge avant de déposer.';
            return;
        }

        depotEnCours = true;
        rendreTableau();

        for (const ligne of lignes) {
            if (ligneEstPret(ligne)) {
                await deposerLigne(ligne);
            }
        }

        depotEnCours = false;
        rendreTableau();
    };

    selectAnnee.addEventListener('change', () => {
        lignes.forEach((ligne) => {
            ligne.donnees.annee_academique_id = selectAnnee.value;
        });
        rendreTableau();
    });

    inputFichiers.addEventListener('change', () => {
        ajouterFichiers(inputFichiers.files);
        inputFichiers.value = '';
    });

    boutonParcourir.addEventListener('click', () => inputFichiers.click());

    zoneDepot.addEventListener('click', (evenementNatif) => {
        if (evenementNatif.target === inputFichiers) {
            return;
        }
        inputFichiers.click();
    });

    zoneDepot.addEventListener('keydown', (evenementNatif) => {
        if (evenementNatif.key === 'Enter' || evenementNatif.key === ' ') {
            evenementNatif.preventDefault();
            inputFichiers.click();
        }
    });

    ['dragenter', 'dragover'].forEach((evenement) => {
        zoneDepot.addEventListener(evenement, (evenementNatif) => {
            evenementNatif.preventDefault();
            zoneDepot.classList.add('zone-depot--active');
        });
    });

    ['dragleave', 'drop'].forEach((evenement) => {
        zoneDepot.addEventListener(evenement, (evenementNatif) => {
            evenementNatif.preventDefault();
            zoneDepot.classList.remove('zone-depot--active');
        });
    });

    zoneDepot.addEventListener('drop', (evenement) => {
        ajouterFichiers(evenement.dataTransfer.files);
    });

    boutonDepot.addEventListener('click', deposerTout);

    rendreTableau();
}
