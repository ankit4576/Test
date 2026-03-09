(function ($, Drupal) {
  const COOKIE_DAYS = 30;

  function setCookie(name, value, days) {
    let expires = "";
    if (days) {
      const date = new Date();
      date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
      expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + encodeURIComponent(value || "") + expires + "; path=/";
  }

  function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(";");
    for (let i = 0; i < ca.length; i++) {
      let c = ca[i];
      while (c.charAt(0) == " ") c = c.substring(1);
      if (c.indexOf(nameEQ) == 0) return decodeURIComponent(c.substring(nameEQ.length));
    }
    return null;
  }

  function detectSource() {
    const params = new URLSearchParams(window.location.search);
    let utm_source = params.get("utm_source");
    let utm_medium = params.get("utm_medium");
    let utm_campaign = params.get("utm_campaign");
    let utm_content = params.get("utm_content");
    let utm_term = params.get("utm_term");
    const gclid = params.get("gclid");

    let source = utm_source;
    let medium = utm_medium;

    if (utm_source || utm_medium || utm_campaign || utm_content || utm_term || gclid) {
      if (gclid) {
        source = "google";
        medium = "cpc";
        utm_campaign = utm_campaign || "google_ads";
        utm_content = utm_content || "ad_click";
      }
    } else {
      // Referrer fallback
      const referrer = document.referrer;
      const hostname = window.location.hostname;

      if (referrer) {
        try {
          const refURL = new URL(referrer);
          const refHost = refURL.hostname;

          if (refHost.includes("google")) {
            source = "google";
            medium = "organic";
            utm_campaign = "google_organic";
            utm_content = "search_result";
          } else if (refHost.includes("facebook")) {
            source = "facebook";
            medium = "social";
            utm_campaign = "facebook_referral";
            utm_content = "social_post";
          } else if (!refHost.includes(hostname)) {
            source = refHost;
            medium = "referral";
            utm_campaign = refHost + "_referral";
            utm_content = "ref_link";
          }
        } catch (e) {
          // Silent fail
        }
      }
    }

    // Final fallback values
    if (!source) source = "direct";
    if (!medium) medium = "none";
    if (!utm_campaign) utm_campaign = "direct_traffic";
    if (!utm_content) utm_content = "none";
    if (!utm_term) utm_term = "";

    // Set cookies
    setCookie("utm_source", source, COOKIE_DAYS);
    setCookie("utm_medium", medium, COOKIE_DAYS);
    setCookie("utm_campaign", utm_campaign, COOKIE_DAYS);
    setCookie("utm_content", utm_content, COOKIE_DAYS);
    setCookie("utm_term", utm_term, COOKIE_DAYS);
  }

  Drupal.behaviors.utmCookieTracker = {
    attach: function (context, settings) {
      detectSource();

      // Fill Webform fields with cookies
      const fields = {
        utm_source: getCookie("utm_source"),
        utm_medium: getCookie("utm_medium"),
        utm_campaign: getCookie("utm_campaign"),
        utm_content: getCookie("utm_content"),
        utm_term: getCookie("utm_term"),
      };

      for (const name in fields) {
        once('utm-fill', `input[name="${name}"]`, context).forEach((input) => {
          if (input && !input.value) {
            input.value = fields[name] || "";
          }
        });
      }

      // Optional fallback (delayed check in case of AJAX-loaded form)
      setTimeout(() => {
        for (const name in fields) {
          const input = document.querySelector(`input[name="${name}"]`);
          if (input && !input.value) {
            input.value = fields[name] || "";
          }
        }
      }, 500);
    }
  };
})(jQuery, Drupal);
