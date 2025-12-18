// Attendre que le DOM soit chargé
document.addEventListener("DOMContentLoaded", function () {
  // Auto-dismiss des alertes après 5 secondes
  const alerts = document.querySelectorAll(".alert-dismissible");
  alerts.forEach(function (alert) {
    setTimeout(function () {
      const bsAlert = new bootstrap.Alert(alert);
      bsAlert.close();
    }, 5000);
  });

  // Validation des formulaires de trajet
  const trajetForms = document.querySelectorAll('form[action*="trajets"]');
  trajetForms.forEach(function (form) {
    form.addEventListener("submit", function (e) {
      const agenceDepart = form.querySelector('[name="id_agence_depart"]');
      const agenceArrivee = form.querySelector('[name="id_agence_arrivee"]');

      if (agenceDepart && agenceArrivee) {
        if (agenceDepart.value === agenceArrivee.value) {
          e.preventDefault();
          alert("L'agence de départ et d'arrivée doivent être différentes !");
          return false;
        }
      }

      const dateDepart = form.querySelector('[name="date_depart"]');
      const heureDepart = form.querySelector('[name="heure_depart"]');
      const dateArrivee = form.querySelector('[name="date_arrivee"]');
      const heureArrivee = form.querySelector('[name="heure_arrivee"]');

      if (dateDepart && heureDepart && dateArrivee && heureArrivee) {
        const depart = new Date(dateDepart.value + " " + heureDepart.value);
        const arrivee = new Date(dateArrivee.value + " " + heureArrivee.value);

        if (arrivee <= depart) {
          e.preventDefault();
          alert("La date d'arrivée doit être après la date de départ !");
          return false;
        }
      }
    });
  });

  // Synchroniser date d'arrivée minimum avec date de départ
  const dateDepart = document.querySelector('[name="date_depart"]');
  const dateArrivee = document.querySelector('[name="date_arrivee"]');

  if (dateDepart && dateArrivee) {
    dateDepart.addEventListener("change", function () {
      dateArrivee.min = dateDepart.value;
      if (dateArrivee.value < dateDepart.value) {
        dateArrivee.value = dateDepart.value;
      }
    });
  }

  // Validation du nombre de places disponibles
  const nbPlacesTotal = document.querySelector('[name="nb_places_total"]');
  const nbPlacesDispo = document.querySelector(
    '[name="nb_places_disponibles"]'
  );

  if (nbPlacesTotal && nbPlacesDispo) {
    nbPlacesTotal.addEventListener("change", function () {
      nbPlacesDispo.max = nbPlacesTotal.value;
      if (parseInt(nbPlacesDispo.value) > parseInt(nbPlacesTotal.value)) {
        nbPlacesDispo.value = nbPlacesTotal.value;
      }
    });
  }

  // Confirmation de suppression
  const deleteButtons = document.querySelectorAll(
    'form[action*="delete"] button[type="submit"]'
  );
  deleteButtons.forEach(function (button) {
    button.addEventListener("click", function (e) {
      if (!confirm("Êtes-vous sûr de vouloir supprimer cet élément ?")) {
        e.preventDefault();
        return false;
      }
    });
  });

  // Affichage des tooltips Bootstrap
  const tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Affichage des popovers Bootstrap
  const popoverTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="popover"]')
  );
  popoverTriggerList.map(function (popoverTriggerEl) {
    return new bootstrap.Popover(popoverTriggerEl);
  });

  console.log("Application Touche Pas Au Klaxon chargée avec succès !");
});

/**
 * Fonction utilitaire pour formater une date
 */
function formatDate(dateString) {
  const date = new Date(dateString);
  const options = { year: "numeric", month: "2-digit", day: "2-digit" };
  return date.toLocaleDateString("fr-FR", options);
}

/**
 * Fonction utilitaire pour formater une heure
 */
function formatTime(dateString) {
  const date = new Date(dateString);
  return date.toLocaleTimeString("fr-FR", {
    hour: "2-digit",
    minute: "2-digit",
  });
}
