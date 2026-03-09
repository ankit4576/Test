(function ($, Drupal) {
  const COOKIE_DAYS = 30;
  const LANDING_COOKIE_NAME = 'first_landing_page';

  function setCookie(name, value, days) {
    let expires = '';
    if (days) {
      const date = new Date();
      date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
      expires = '; expires=' + date.toUTCString();
    }
    document.cookie = name + '=' + encodeURIComponent(value || '') + expires + '; path=/';
  }

  function getCookie(name) {
    const nameEQ = name + '=';
    const ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
      let c = ca[i].trim();
      if (c.indexOf(nameEQ) === 0) return decodeURIComponent(c.substring(nameEQ.length));
    }
    return null;
  }

  function extractUTMFromURL(url) {
    const params = new URLSearchParams(url ? new URL(url).search : window.location.search);
    return {
      utm_source: params.get("utm_source"),
      utm_medium: params.get("utm_medium"),
      utm_campaign: params.get("utm_campaign"),
      utm_content: params.get("utm_content"),
      utm_term: params.get("utm_term"),
      gclid: params.get("gclid"),
    };
  }

  function detectReferrerUTM() {
    let source, medium, campaign, content;
    const referrer = document.referrer;
    const hostname = window.location.hostname;

    if (referrer) {
      try {
        const refURL = new URL(referrer);
        const refHost = refURL.hostname;

        if (refHost.includes("google")) {
          source = "google";
          medium = "organic";
          campaign = "google_organic";
          content = "search_result";
        } else if (refHost.includes("facebook")) {
          source = "facebook";
          medium = "social";
          campaign = "facebook_referral";
          content = "social_post";
        } else if (!refHost.includes(hostname)) {
          source = refHost;
          medium = "referral";
          campaign = refHost + "_referral";
          content = "ref_link";
        }
      } catch (e) {
        // Silent fail
      }
    }

    return {
      utm_source: source || "direct",
      utm_medium: medium || "none",
      utm_campaign: campaign || "direct_traffic",
      utm_content: content || "none",
      utm_term: "",
    };
  }

  Drupal.behaviors.utmTracker = {
    attach: function (context, settings) {
      // 1. Set first landing page if not already set
      if (!getCookie(LANDING_COOKIE_NAME)) {
        const currentURL = window.location.href;
        setCookie(LANDING_COOKIE_NAME, currentURL, COOKIE_DAYS);

        // 2. Extract UTM from landing URL or fallback to referrer
        let utm = extractUTMFromURL(currentURL);

        if (utm.gclid) {
          utm.utm_source = "google";
          utm.utm_medium = "cpc";
          utm.utm_campaign = utm.utm_campaign || "google_ads";
          utm.utm_content = utm.utm_content || "ad_click";
        }

        if (!(utm.utm_source || utm.utm_medium || utm.utm_campaign || utm.utm_content || utm.utm_term || utm.gclid)) {
          // No UTM in URL → fallback to referrer
          utm = detectReferrerUTM();
        }

        // 3. Set first UTM cookies
        setCookie("first_utm_source", utm.utm_source, COOKIE_DAYS);
        setCookie("first_utm_medium", utm.utm_medium, COOKIE_DAYS);
        setCookie("first_utm_campaign", utm.utm_campaign, COOKIE_DAYS);
        setCookie("first_utm_content", utm.utm_content, COOKIE_DAYS);
        setCookie("first_utm_term", utm.utm_term || "", COOKIE_DAYS);
      }

      // 4. Autofill form fields from first UTM cookies
      const fields = {
        utm_source: getCookie("first_utm_source"),
        utm_medium: getCookie("first_utm_medium"),
        utm_campaign: getCookie("first_utm_campaign"),
        utm_content: getCookie("first_utm_content"),
        utm_term: getCookie("first_utm_term"),
        first_landing_page: getCookie(LANDING_COOKIE_NAME),
      };

      for (const name in fields) {
        once('utm-fill-' + name, `input[name="${name}"]`, context).forEach((input) => {
          if (input && !input.value) {
            input.value = fields[name] || "";
          }
        });
      }

      // Optional fallback for AJAX-loaded forms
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
