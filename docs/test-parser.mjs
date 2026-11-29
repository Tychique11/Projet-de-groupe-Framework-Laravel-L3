import { parserNomPv } from '../resources/js/parser-nom-pv.js';

const referentiels = {
    filieres: [
        { id: 1, code: 'PGP', nom: 'Physique Chimie', cycle: 'LICENCE', sous_filieres: [{ id: 9, code: 'RH' }] },
        { id: 2, code: 'RIM', nom: 'Réseau Informatique', cycle: 'LICENCE_PRO', sous_filieres: [] },
        { id: 3, code: 'SES', nom: 'Sciences Économiques', cycle: 'MASTER', sous_filieres: [] },
    ],
    niveaux: [
        { id: 7, code: 'L3', cycle: 'LICENCE' },
        { id: 8, code: 'LP', cycle: 'LICENCE_PRO' },
        { id: 11, code: 'M1', cycle: 'MASTER' },
    ],
};

const cas = [
    ['PGP_L3_A_2025-02-14.pdf', true],
    ['PGP-RH_L3_B_2025-07-10.pdf', true],
    ['SES_M1_X_2025-03-02.pdf', true],
    ['rim_lp_x_2025-03-02.pdf', true],
    ['PGP_L3_C_2024-02-29.pdf', true],
    ['PGP_L3_A_2025-02-30.pdf', false],
    ['PGP_M1_A_2025-02-14.pdf', false],
    ['INCONNU_L3_A_2025-02-14.pdf', false],
    ['PGP_L3_G_2025-02-14.pdf', false],
    ['PGP_L3_A_2025-02-14.txt', false],
    ['PGP_L3_A_2025-02-14', false],
    ['PGP_L3_A_2025-2-14.pdf', false],
];

let reussis = 0;
for (const [nom, attendu] of cas) {
    const resultat = parserNomPv(nom, referentiels);
    const ok = resultat.valide === attendu;
    if (ok) {
        reussis += 1;
    }
    console.log(`${ok ? 'OK  ' : 'ECHEC'} ${nom} => ${resultat.valide} | ${resultat.erreurs.join(' ; ') || 'donnees=' + JSON.stringify(resultat.donnees)}`);
}
console.log(`TOTAL ${reussis}/${cas.length}`);
