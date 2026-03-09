// Setting auto complete  positions 
(function (Drupal) {
  Drupal.behaviors.updateWidgetPosition = {
    attach: function (context) {

      const source = document.querySelector('.inner-section-first');
      const target = document.querySelector('.ui-widget.ui-widget-content');

      var bodyWidth = document.body.clientWidth;

      if (!source || !target) return;

      function updatePosition() {
        const rect = source.getBoundingClientRect();
        if(bodyWidth < 767) {
          target.style.setProperty('left', rect.left + 15 + 'px', 'important');
          target.style.setProperty('top', rect.top + 65 +  'px', 'important');
        }else{
          target.style.setProperty('left', rect.left + 165 + 'px', 'important');
          target.style.setProperty('top', rect.top + 33 +  'px', 'important');
        }
      }

      // initial set
      updatePosition();

      // keep checking & updating
      setInterval(updatePosition, 100); // adjust interval if needed
    }
  };
})(Drupal);

// (function (Drupal) {
//   Drupal.behaviors.cleanHsnFields = {
//     attach: function () {

//       const descInput = document.querySelector('.hsn-autocomplete-description');
//       const hsnInput  = document.querySelector('.hsn-autocomplete-hsn');

//       function cleanValues() {

//         // Description field: keep only description text
//         if (descInput && descInput.value.includes('|')) {
//           const parts = descInput.value.split('|');
//           if (parts.length >= 2) {
//             descInput.value = parts[1];
//           }
//         }

//         // HSN field: keep only HSN code
//         if (hsnInput && hsnInput.value.includes('|')) {
//           const parts = hsnInput.value.split('|');
//           if (parts.length >= 1) {
//             hsnInput.value = parts[0];
//           }
//         }
//       }

//       // initial cleanup
//       cleanValues();

//       // continuously check & clean
//       // setInterval(cleanValues, 100);
//     }
//   };
// })(Drupal);

(function (Drupal) {
  Drupal.behaviors.hsnUiFix = {
    attach: function () {

      document.querySelectorAll('.hsn-autocomplete-hsn').forEach(input => {
        input.addEventListener('autocompleteclose', function () {
          if (this.value.includes('|')) {
            this.value = this.value.split('|')[0].trim();
          }
        });
      });

    }
  };
})(Drupal);
