(function (Drupal) {
  Drupal.behaviors.hsnAutocompleteFix = {
    attach(context) {

      once('hsn-autocomplete-fix', '.hsn-autocomplete-hsn, .hsn-autocomplete-description', context)
        .forEach(function (input) {

          $(input).on('autocompleteselect', function (event, ui) {

            const raw = ui.item.value;
            if (!raw || raw.indexOf('|') === -1) {
              return;
            }

            const parts = raw.split('|');

            const hsn  = parts[0]?.trim() || '';
            const desc = parts[1]?.trim() || '';
            const igst = parts[4]?.trim() || '';

            const wrapper = $(this).closest('#search-wrapper');

            if ($(this).hasClass('hsn-autocomplete-hsn')) {
              // HSN mode
              $(this).val(hsn);
              wrapper.find('[name="product_description"]').val(desc);
            } else {
              // Description mode
              $(this).val(desc);
              wrapper.find('[name="hsn_code"]').val(hsn);
            }

            wrapper.find('[name="gst_rate"]').val(igst ? igst + '%' : '');

            // Stop Drupal from inserting raw value
            event.preventDefault();
          });

        });
    }
  };
})(Drupal);
