const boutonMenu = document.querySelector(".button-menu"); /* Recherche 1er Element avec la class .button-menu */
const optionsMenu = document.querySelector(".menu-content"); /* Recherche 1er Element avec la class .menu-content */

boutonMenu.addEventListener("click", function () {
    const isOpen = optionsMenu.classList.toggle("is-open"); /* Ajoute/Retire class is-open */

    boutonMenu.setAttribute("aria-expanded", String(isOpen));
});

const panneauSuppression = document.querySelector("#panneau-suppression");

if (panneauSuppression) {
    const titreSuppression = document.querySelector("#titre-suppression");
    const messageSuppression = document.querySelector("#message-suppression");
    const boutonAnnuler = document.querySelector("#annuler-suppression");
    const boutonConfirmer = document.querySelector("#confirmer-suppression");
    let formulaireASupprimer = null;

    function afficherSuppressionImpossible() {
        titreSuppression.textContent = "Suppression impossible";
        messageSuppression.textContent = "Impossible de supprimer soi-même.";
        boutonConfirmer.hidden = true;
        boutonAnnuler.textContent = "Fermer";
        panneauSuppression.showModal();
    }

    document.querySelectorAll(".bouton-supprimer[data-est-soi]").forEach((bouton) => {
        bouton.addEventListener("click", () => {
            formulaireASupprimer = bouton.closest("form");

            if (bouton.dataset.estSoi === "oui") {
                afficherSuppressionImpossible();
                return;
            }

            titreSuppression.textContent = "Confirmer la suppression";
            messageSuppression.textContent = "Voulez-vous vraiment supprimer cet utilisateur ?";
            boutonConfirmer.hidden = false;
            boutonAnnuler.textContent = "Annuler";
            panneauSuppression.showModal();
        });
    });

    boutonAnnuler.addEventListener("click", () => {
        formulaireASupprimer = null;
        panneauSuppression.close();
    });

    boutonConfirmer.addEventListener("click", () => {
        if (formulaireASupprimer) {
            formulaireASupprimer.submit();
        }
    });

    if (panneauSuppression.dataset.impossible === "oui") {
        afficherSuppressionImpossible();
    }
}