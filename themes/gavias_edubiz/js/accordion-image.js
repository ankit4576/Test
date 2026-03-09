(function($, Drupal) {
  $(document).ready(function() {
    // Define image sources
    console.log('Number of .custom-icon-class elements:', $('.custom-icon-class').length);
    const images = {
      'ERP': "/sites/default/files/2024-08/ERP.png",
      'Web and MPOS': "/sites/default/files/2024-08/Dashboard_2%20Web%20and%20MPOS.png",
      'Desktop POS': "/sites/default/files/2024-08/Dashboard_3%20Desktop%20POS_0.png",
      'Order Management System': "/sites/default/files/2024-08/Dashboard_4%20Order%20Management%20System.png",
      'GST App': "/sites/default/files/2024-08/Dashboard_5%20GST%20App.png",
      'Ecommerce Services': "/sites/default/files/2024-08/Group%203287.jpg"
    };

    // Listen for click events on accordion headers
    $(".custom-icon-class").on('click', function() {
        console.log('function triggered')
      // Get the text of the clicked accordion title
      const titleText = $(this).text().trim();
      console.log(titleText)

      // Match the text to the appropriate image
      if (images[titleText]) {
        $(".toggle-img img").attr('src', images[titleText]);
      }
    });
  });
})(jQuery, Drupal);
