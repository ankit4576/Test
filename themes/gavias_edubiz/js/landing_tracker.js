(function ($, Drupal) {
  const COOKIE_NAME = 'first_landing_page';
  const COOKIE_DURATION_MINUTES = 30;

  function setCookie(name, value, minutes) {
    const date = new Date();
    date.setTime(date.getTime() + minutes * 60 * 1000);
    const expires = "; expires=" + date.toUTCString();
    document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/";
  }

  function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
      let c = ca[i].trim();
      if (c.indexOf(nameEQ) === 0) return decodeURIComponent(c.substring(nameEQ.length));
    }
    return null;
  }

  Drupal.behaviors.setLandingCookie = {
    attach: function (context, settings) {
      if (!getCookie(COOKIE_NAME)) {
        const currentURL = window.location.href;
        setCookie(COOKIE_NAME, currentURL, COOKIE_DURATION_MINUTES);
      }
    }
  };

  Drupal.behaviors.fillLandingPageField = {
    attach: function (context, settings) {
      const landingPage = getCookie(COOKIE_NAME);
      if (landingPage) {
        once('landing-fill', 'input[name="first_landing_page"]', context).forEach((field) => {
          if (field && !field.value) {
            field.value = landingPage;
          }
        });
      }

      // Optional: delayed fallback
      setTimeout(() => {
        const fallbackField = document.querySelector('input[name="first_landing_page"]');
        if (landingPage && fallbackField && !fallbackField.value) {
          fallbackField.value = landingPage;
        }
      }, 500);
    }
  };
})(jQuery, Drupal);
 