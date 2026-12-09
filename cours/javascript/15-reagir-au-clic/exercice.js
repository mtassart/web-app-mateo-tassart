// 1. Sélectionner tous les boutons ayant la classe "bouton-equipe"
const boutonsEquipes = document.querySelectorAll('.bouton-equipe');

// 2. Définir une seule fonction de gestionnaire d'événement
function basculerDetails(event) {
    // Récupérer le bouton précis qui a été cliqué
    const boutonClique = event.currentTarget;

    // Sauvegarder le nom initial de l'équipe au premier clic (pour pouvoir le réafficher ensuite)
    if (!boutonClique.dataset.nomInitial) {
        boutonClique.dataset.nomInitial = boutonClique.textContent.trim();
    }

    // Lire la valeur de l'attribut data-cible (ex: "details-silent-vipers")
    const idCible = boutonClique.dataset.cible;

    // Sélectionner le bloc de détails correspondant
    // (Si data-cible contient déjà le "#", utilisez simplement document.querySelector(idCible))
    const blocDetails = document.querySelector(`#${idCible}`);

    // Faire basculer la classe 'cachee' et mettre à jour le texte du bouton
    if (blocDetails) {
        blocDetails.classList.toggle('cachee');

        if (blocDetails.classList.contains('cachee')) {
            boutonClique.textContent = boutonClique.dataset.nomInitial;
        } else {
            boutonClique.textContent = 'Masquer les détails';
        }
    }
}

// 3. Attacher ce même gestionnaire à chaque bouton trouvé
boutonsEquipes.forEach((bouton) => {
    bouton.addEventListener('click', basculerDetails);
});
