(function (Drupal, drupalSettings) {

  /* ================= POPUP LOGIC (UNCHANGED) ================= */

  Drupal.behaviors.hsnPopup = {
    attach: function (context) {

      if (
        drupalSettings.hsnCalculator &&
        drupalSettings.hsnCalculator.openPopup === true
      ) {
        if (!window.hsnPopupOpened) {
          window.hsnPopupOpened = true;

          Drupal.ajax({
            url: Drupal.url('hsn-lead-popup'),
            dialogType: 'modal',
            dialog: {
              title: 'Enter Your Details',
              width: 400
            }
          }).execute();
        }
      }
    }
  };

  /* ================= AUTOCOMPLETE VALUE CLEANUP ================= */

  Drupal.behaviors.cleanAutocompleteValue = {
    attach: function (context) {

      context.querySelectorAll('.hsn-autocomplete-field').forEach(function (field) {

        // Prevent duplicate binding on AJAX rebuild
        if (field.dataset.cleanAttached) {
          return;
        }
        field.dataset.cleanAttached = 'true';

        field.addEventListener('autocompleteclose', function () {

          if (!field.value || !field.value.includes('|')) {
            return;
          }

          const parts = field.value.split('|');

          // If HSN field → keep only HSN
          if (field.getAttribute('name').includes('hsn')) {
            field.value = parts[0];
          }
          // If Description field → keep only description
          else {
            field.value = parts[1];
          }
        });
      });
    }
  };

})(Drupal, drupalSettings);

