(function ($, Drupal) {
  Drupal.behaviors.webformOtpTwilio = {
    attach: function (context, settings) {
      // Debug: check if JS is loading
      console.log('✅ Webform OTP JS loaded');
//       alert('Webform OTP JS loaded');

      const $form = $('.webform-submission-form', context);
      if (!$form.length) return;

      // Select the phone field by its name attribute (your field key is "phone")
      const $phoneField = $form.find('input[name="phone"]');

      if ($phoneField.length && !$form.find('.send-otp-btn').length) {
        // Create the Send OTP button
        const $sendOtpBtn = $('<button type="button" class="send-otp-btn">Send OTP</button>');
        $phoneField.after($sendOtpBtn);

        // Click event for the button
        $sendOtpBtn.on('click', function () {
          const phone = $phoneField.val().trim();

          if (!phone) {
            alert('Please enter your phone number first.');
            return;
          }

          // Send AJAX POST request to your route
          $.ajax({
            url: '/webform/send-otp', // matches your routing
            method: 'POST',
            data: { phone: phone },
            success: function (response) {
              alert(response.message);
            },
            error: function (xhr) {
              let msg = 'Error sending OTP. Please try again.';
              if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
              }
              alert(msg);
            }
          });
        });
      }
    }
  };
})(jQuery, Drupal);
