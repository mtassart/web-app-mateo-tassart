
// Effectif de l'équipe Blue Horizon
const joueurs = [
    { pseudo: "Maple", poste: "Support", scoreSaison: 2510 },
    { pseudo: "Quill", poste: "Initiateur", scoreSaison: 1870 },
    { pseudo: "Frostbyte", poste: "Duelliste", scoreSaison: 3620 },
];

// Tri par score décroissant
joueurs.sort((a, b) => b.scoreSaison - a.scoreSaison);

// Variable qui contiendra toutes les lignes
let contenu = "";

// Parcours des joueurs
for (const joueur of joueurs) {

    // Si le score dépasse 3000
    if (joueur.scoreSaison > 3000) {
        contenu += `
            <tr class="score-eleve">
                <td>${joueur.pseudo}</td>
                <td>${joueur.poste}</td>
                <td>${joueur.scoreSaison}</td>
            </tr>
        `;
    } else {
        contenu += `
            <tr>
                <td>${joueur.pseudo}</td>
                <td>${joueur.poste}</td>
                <td>${joueur.scoreSaison}</td>
            </tr>
        `;
    }
}

// Insertion dans le tableau
document.getElementById("corps-tableau").innerHTML = contenu;
