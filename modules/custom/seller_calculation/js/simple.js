/**
 * @file
 * Contains JS for Seller Calculation form interactions.
 */
(function ($, Drupal, once, drupalSettings) {
  'use strict';

  Drupal.behaviors.sellerCalculation = {
    attach: function (context, settings) {

      // Function to handle the marketplace change logic
      function updateShippingFeatures() {
        // Target the marketplace select field within the context
        var $marketplace = $(context).find('[name="marketplace"]');

        // If not found in context, check globally but restrict scope to avoid duplicates
        if ($marketplace.length === 0) {
          $marketplace = $('[name="marketplace"]');
        }

        // Iterate over found elements in case there are multiple forms
        $marketplace.each(function () {
          var $this = $(this);
          var $form = $this.closest('form');
          var marketplaceValue = $this.val();

          var $shippingMethod = $form.find('[name="shipping_method"]');
          var $shippingFeatures = $form.find('[name="shipping_features"]');

          // Marketplace ID '486' corresponds to Amazon.
          if (marketplaceValue === '486') {
            $shippingMethod.val('easy_ship').trigger('change');
            $shippingFeatures.val('local').trigger('change');
          } else {
            if ($shippingMethod.val() === 'easy_ship' && $shippingFeatures.val() === 'local') {
              $shippingFeatures.val('any').trigger('change');
              $shippingMethod.val('any').trigger('change');
            }
          }
        });
      }

      // Attach change event listener using the new 'once' library (Drupal 10 compatible)
      // Usage: once('id', selector, context) returns an array of elements
      $(once('sellerCalculationBind', '[name="marketplace"]', context)).on('change', function () {
        // Trigger logic for this specific form instance
        var $this = $(this);
        var $form = $this.closest('form');
        var marketplaceValue = $this.val();
        var $shippingMethod = $form.find('[name="shipping_method"]');
        var $shippingFeatures = $form.find('[name="shipping_features"]');

        if (marketplaceValue === '486') {
          $shippingMethod.val('easy_ship');
          $shippingFeatures.val('local');
        } else {
          $shippingFeatures.val('any');
          $shippingMethod.val('any');
        }
      });

      // Initial run on page load / AJAX load
      updateShippingFeatures();



    }
  };

})(jQuery, Drupal, once, drupalSettings);