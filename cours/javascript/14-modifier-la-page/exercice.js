// Informations sur un joueur de l'équipe Silent Vipers
const pseudoJoueur = "Serpent";
const posteJoueur = "Duelliste";
const scoreSaison = 6140;

const nom = document.querySelector("h2");
nom.textContent = pseudoJoueur;

const poste = document.querySelector("p");
poste.textContent = posteJoueur;

// Ajout conditionnel de la classe et vérification dans la console
const nomJoueur = document.querySelector("#nom-joueur");
nomJoueur.classList.toggle("score-eleve", scoreSaison > 5000);

console.log(document.querySelector("#nom-joueur").outerHTML);

const commentaire = "Ce joueur est <strong>en pleine forme</strong> cette saison.";

const statutJoueur = document.querySelector("#statut-joueur");

statutJoueur.innerHTML = commentaire;
