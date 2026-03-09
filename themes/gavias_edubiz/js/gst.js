jQuery(document).ready(function ($) {
  const targetPaths = [
    '/products/gst-solutions',
    '/products/gst-reconciliation',
    '/products/e-documents',
    '/easemygst-ask-for-demo'
  ];

  if (targetPaths.includes(window.location.pathname)) {
    $('a[href="/ask-for-demo"]').each(function () {
      $(this).attr('href', '/easemygst-ask-for-demo');
    });
  }

  // 'Contact Us' and 'Ask for a Demo' button add in mobile menu 
  $('#off-canvas.mm-menu_offcanvas').append(`
    <p class="responsive-custom-btn">
      <a class="js-contact" href="/contact-us">Contact Us<span>&#x2192;</span></a>
      <a class="js-ask-demo" href="/ask-for-demo">Request A Demo<span>&#x2192;</span></a>
    </p>
  `);

  // Parent back button link in mobile navigation 
  $('#mm-7 .mm-navbar_sticky .mm-navbar__title').attr('href', '/products/retail-erp');
  $('#mm-9 .mm-navbar_sticky .mm-navbar__title').attr('href', '/products/point-of-sales');
  $('#mm-12 .mm-navbar_sticky .mm-navbar__title').attr('href', '/products/business-intelligence');
  $('#mm-11 .mm-navbar_sticky .mm-navbar__title').attr('href', '/products/analytics-reports-insights');
  $('#mm-15 .mm-navbar_sticky .mm-navbar__title').attr('href', '/products/all-integrations');
  $('#mm-16 .mm-navbar_sticky .mm-navbar__title').attr('href', '/products/integrations/marketplaces');
  $('#mm-17 .mm-navbar_sticky .mm-navbar__title').attr('href', '/products/integrations/shopping-carts');

});