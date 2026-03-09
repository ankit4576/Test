(function ($, Drupal, drupalSettings) {
  Drupal.behaviors.caseStudyFileDownload = {
    attach: function attach(context) {
      var modal = document.getElementsByClassName("cs_case_study_download_form")[0];
      var btn = document.getElementsByClassName("cs_case_study_download_button")[0];
      var span = document.getElementsByClassName("cs_close")[0];
      // check if 'btn' is undefined
      if (btn && modal && span) {
        btn.onclick = function() {modal.style.display = "block"}
        span.onclick = function() {modal.style.display = "none"}
        window.onclick = function(event) {if (event.target == modal) {modal.style.display = "none"}}
      }
      // set display none for modal if clicked on submit button
      if (jQuery("form#contact-message-popup-form-form input#edit-submit").length) {
        jQuery("form#contact-message-popup-form-form input#edit-submit").click(function () {
          modal.style.display = "none";
          // file download
          var url = drupalSettings["ginesys_custom"]["case_study_file_download_uri"];
          var fileName = decodeURI(url).substring(decodeURI(url).lastIndexOf('/')+1);
          saveAs(url,fileName);
        });
      }
    }
  };
})(jQuery, Drupal, drupalSettings);

jQuery(function () {

});



jQuery(function () {
  if (jQuery(".split_serve").length) {
    var h = 0;
    jQuery(".split_serve div.gsc-column div.isolate-shadow-box").each(
      function () {
        if (h < jQuery(this).height()) {
          h = jQuery(this).height();
        }
      }
    );
    jQuery(".split_serve div.gsc-column div.isolate-shadow-box").each(
      function () {
        jQuery(this).height(h);
      }
    );
  }
});
jQuery(function () {
  if (jQuery("#captcha").length) {
    if (jQuery(window).width() > 992) {
      var m = jQuery(window).width() >= 1200 ? 2 : 1;
      jQuery("div.contact-message-become-partner-form").height(
        jQuery("div.contact-message-become-partner-form").height() +
          jQuery("#captcha").height() * m +
          140
      );
    }
  }
});
jQuery(window).scroll(function () {
  if (jQuery(this).scrollTop() > 80) {
    jQuery(".transparent_header .site-branding-logo img").attr(
      "src",
      "/sites/default/files/ginesys/Ginesys-logo.svg"
    );
  } else {
    jQuery(".transparent_header .site-branding-logo img").attr(
      "src",
      "/sites/default/files/ginesys/Ginesys-logo.svg"
    );
  }
});
jQuery(document).ready(function (e) {
  jQuery(document).ready(function () {
    jQuery(".navbar .nav-tabs .dropdown-menu").mouseover(function () {
      jQuery("a.site-branding-logo img").attr(
        "src",
        "/sites/default/files/ginesys/Ginesys-logo.svg"
      );
    });
    jQuery(".navbar .nav-tabs").mouseleave(function () {
      jQuery(".transparent_header a.site-branding-logo img").attr(
        "src",
        "/sites/default/files/ginesys/Ginesys-logo.svg"
      );
    });
  });
  jQuery(".software_for_bussiness").owlCarousel({
    loop: true,
    margin: 20,
    nav: true,
    navText: [
      "<i class='fa fa-chevron-left'></i>",
      "<i class='fa fa-chevron-right'></i>",
    ],
    responsive: {
      0: {
        items: 1.3,
      },
      600: {
        items: 3.2,
      },
      1000: {
        items: 4,
      },
    },
  });
  jQuery(".transparent_header .site-branding-logo img").attr(
    "src",
    "/sites/default/files/ginesys/Ginesys-logo.svg"
  );
  jQuery(".bg_white_row").parents("div").css("background", "#fff");

  jQuery(".section1_cls").prepend(
    '<img src="/sites/default/files/ginesys/start-journey.png">'
  );
  jQuery(".section2_cls").prepend(
    '<img src="/sites/default/files/ginesys/future-proof.png">'
  );
  jQuery(".section3_cls").prepend(
    '<img src="/sites/default/files/ginesys/growing-business.png">'
  );
  jQuery(".sidebar .section1_cls").append("<br><p>For Small Businesses</p>");
  jQuery(".sidebar .section2_cls").append("<p>For Medium Businesses</p>");
  jQuery(".sidebar .section3_cls").append("<p>For Large Businesses</p>");

  jQuery(".sidebar nav ul li a").click(function () {
    jQuery(".sidebar nav ul li a").removeClass("active");
    jQuery(this).addClass("active");
  });
  if (jQuery(".sidebar nav").length) {
    var distanceFrom = jQuery(".sidebar nav").offset().top;
    var sidebarNavId = jQuery("#sidebar_ends");
    var distanceTo = sidebarNavId.offset().top - sidebarNavId.outerHeight() * 2;
    var sidebarHeight = jQuery(".sidebar nav ul").height();
    var sidebar = jQuery(".sidebar").height() + 500;
  }
  $window = jQuery(window);
  $window.scroll(function () {
    if (
      $window.scrollTop() >= distanceFrom &&
      $window.scrollTop() <= distanceTo
    ) {
      jQuery(".sidebar nav ul").addClass("FixedSideNav");
    } else {
      jQuery(".sidebar nav ul").removeClass("FixedSideNav");
    }
  });
});
jQuery(window)
  .scroll(function () {
    var windscroll = jQuery(window).scrollTop();
    //var sectionHeight = jQuery('.sidebar section').offset().top;
    var headerHeight = jQuery(".sticky-wrapper").height();
    if (jQuery(window).width() > 992) {
      if (windscroll >= 10) {
        jQuery(".sidebar section").each(function (i) {
          if (jQuery(this).offset().top - headerHeight <= windscroll) {
            jQuery(".sidebar nav li a").removeClass("active");
            jQuery(".sidebar nav li a").eq(i).addClass("active");
          }
        });
      } else {
        jQuery(".sidebar nav li a").removeClass("active");
      }
    }
  })
  .scroll();
(function ($) {
  "use strict";
  (function ($) {
    var $event = $.event,
      $special,
      resizeTimeout;
    $special = $event.special.debouncedresize = {
      setup: function () {
        $(this).on("resize", $special.handler);
      },
      teardown: function () {
        $(this).off("resize", $special.handler);
      },
      handler: function (event, execAsap) {
        // Save the context
        var context = this,
          args = arguments,
          dispatch = function () {
            // set correct event type
            event.type = "debouncedresize";
            $event.dispatch.apply(context, args);
          };
        if (resizeTimeout) {
          clearTimeout(resizeTimeout);
        }
        execAsap
          ? dispatch()
          : (resizeTimeout = setTimeout(dispatch, $special.threshold));
      },
      threshold: 150,
    };
  })(jQuery);
  //------- OWL carousle init  ---------------
  jQuery(document).ready(function () {
    jQuery(".software-bussiness").owlCarousel({
      loop: false,
      margin: 20,
      nav: true,
      autoplay: true,
      autoPlaySpeed: 3000,
      autoPlayTimeout: 5000,
      autoplayHoverPause: true,
      navText: [
        "<i class='fa fa-chevron-left'></i>",
        "<i class='fa fa-chevron-right'></i>",
      ],
      responsive: {
        0: {
          items: 1.3,
        },
        600: {
          items: 3.2,
        },
        1000: {
          items: 4,
        },
      },
    });
    jQuery(".testimonial_slider").owlCarousel({
      loop: true,
      margin: 10,
      nav: true,
      navText: [
        "<i class='fa fa-chevron-left'></i>",
        "<i class='fa fa-chevron-right'></i>",
      ],
      autoplay: true,
      autoPlaySpeed: 3000,
      autoPlayTimeout: 5000,
      autoplayHoverPause: true,
      responsive: {
        0: {
          items: 1,
        },
        600: {
          items: 1,
        },
        1000: {
          items: 1,
        },
      },
    });
    jQuery(".home_slider").owlCarousel({
      loop: true,
      margin: 10,
      autoplay: true,
      autoPlaySpeed: 3000,
      autoPlayTimeout: 5000,
      autoplayHoverPause: true,
      nav: false,
      responsive: {
        0: {
          items: 1,
        },
        600: {
          items: 1,
        },
        1000: {
          items: 1,
        },
      },
    });
    function init_carousel_owl() {
      $(".init-carousel-owl").each(function () {
        var items = $(this).data("items") ? $(this).data("items") : 5;
        var items_lg = $(this).data("items_lg") ? $(this).data("items_lg") : 4;
        var items_md = $(this).data("items_md") ? $(this).data("items_md") : 3;
        var items_sm = $(this).data("items_sm") ? $(this).data("items_sm") : 2;
        var items_xs = $(this).data("items_xs") ? $(this).data("items_xs") : 1;
        var loop = $(this).data("loop") ? $(this).data("loop") : true;
        var speed = $(this).data("speed") ? $(this).data("speed") : 200;
        var auto_play = $(this).data("auto_play")
          ? $(this).data("auto_play")
          : false;
        var auto_play_speed = $(this).data("auto_play_speed")
          ? $(this).data("auto_play_speed")
          : false;
        var auto_play_timeout = $(this).data("auto_play_timeout")
          ? $(this).data("auto_play_timeout")
          : 1000;
        var auto_play_hover = $(this).data("auto_play_hover")
          ? $(this).data("auto_play_hover")
          : true;
        var navigation = $(this).data("navigation")
          ? $(this).data("navigation")
          : false;
        var rewind_nav = $(this).data("rewind_nav")
          ? $(this).data("rewind_nav")
          : true;
        var pagination = $(this).data("pagination")
          ? $(this).data("pagination")
          : false;
        var mouse_drag = $(this).data("mouse_drag")
          ? $(this).data("mouse_drag")
          : true;
        var touch_drag = $(this).data("touch_drag")
          ? $(this).data("touch_drag")
          : true;
        $(this).owlCarousel({
          nav: navigation,
          autoplay: auto_play,
          autoplayTimeout: auto_play_timeout,
          autoplaySpeed: auto_play_speed,
          autoplayHoverPause: auto_play_hover,
          navText: [
            '<i class="gv-icon-164"></i>',
            '<i class="gv-icon-165"></i>',
          ],
          autoHeight: false,
          loop: loop,
          dots: pagination,
          rewind: rewind_nav,
          smartSpeed: speed,
          mouseDrag: mouse_drag,
          touchDrag: touch_drag,
          responsive: {
            0: {
              items: 1,
              nav: false,
            },
            640: {
              items: items_xs,
              nav: false,
            },
            768: {
              items: items_sm,
              nav: false,
            },
            992: {
              items: items_md,
            },
            1200: {
              items: items_lg,
            },
            1400: {
              items: items,
            },
          },
        });
      });
    }
    init_carousel_owl();
    //===== Gallery ============
    $("a[data-rel^='prettyPhoto[g_gal]']").prettyPhoto({
      animation_speed: "normal",
      social_tools: false,
    });
    //===== Popup video ============
    $(".popup-video").magnificPopup({
      type: "iframe",
      fixedContentPos: false,
    });
    //===== AOS ============
    AOS.init({
      offset: 100,
      easing: "ease-out-cubic",
      disable: "mobile",
      delay: 100,
      duration: 600,
    });
    // PreLoader
    if ($(window).width() > 780) {
      if ($.fn.jpreLoader) {
        var $preloader = $(".js-preloader");
        $preloader.jpreLoader(
          {
            autoClose: true,
          },
          function () {
            $preloader.addClass("preloader-done");
            $("body").trigger("preloader-done");
            $(window).trigger("resize");
          }
        );
      }
    } else {
      $("body").removeClass("js-preloader");
    }
    $(".simpleslider").unslider();
    var $container = $(".post-masonry-style");
    $container.imagesLoaded(function () {
      $container.masonry({
        itemSelector: ".item-masory",
        gutterWidth: 0,
        columnWidth: 1,
      });
    });
    $(".gva-search-region .icon").on("click", function (e) {
      if ($(this).parent().hasClass("show")) {
        $(this).parent().removeClass("show");
      } else {
        $(this).parent().addClass("show");
      }
      e.stopPropagation();
    });
    // ==================================================================================
    // Offcavas
    // ==================================================================================
    $("#menu-bar").on("click", function (e) {
      if ($(".gva-offcanvas-mobile").hasClass("show-view")) {
        $(this).removeClass("show-view");
        $(".gva-offcanvas-mobile").removeClass("show-view");
      } else {
        $(this).addClass("show-view");
        $(".gva-offcanvas-mobile").addClass("show-view");
      }
      e.stopPropagation();
    });
    $(".close-offcanvas").on("click", function (e) {
      $(".gva-offcanvas-mobile").removeClass("show-view");
      $("#menu-bar").removeClass("show-view");
    });
    /*========= Click Show Sub Menu ==========*/
    $(".gva-navigation a").on("click", ".nav-plus", function () {
      if ($(this).hasClass("nav-minus") == false) {
        $(this).parent("a").parent("li").find("> ul").slideDown();
        $(this).addClass("nav-minus");
      } else {
        $(this).parent("a").parent("li").find("> ul").slideUp();
        $(this).removeClass("nav-minus");
      }
      return false;
    });
    /* ============ Isotope ==============*/
    if ($.fn.isotope) {
      $(".isotope-items").each(function () {
        var _pid = $(this).data("pid");
        var $el = $(this),
          $filter = $(".portfolio-filter a." + _pid),
          $loop = $(this);
        $loop.isotope();
        $loop.imagesLoaded(function () {
          $loop.isotope("layout");
        });
        if ($filter.length > 0) {
          $filter.on("click", function (e) {
            e.preventDefault();
            var $a = $(this);
            $filter.removeClass("active");
            $a.addClass("active");
            $loop.isotope({ filter: $a.data("filter") });
          });
        }
      });
    }
    //==== Customize =====
    $(".help .control-panel").click(function () {
      if ($(this).parents(".help").hasClass("show")) {
        $(this).parents(".help").removeClass("show");
      } else $(this).parents(".help").addClass("show");
    });
    $(".drupal-message .close").click(function () {
      $(this).parent().remove();
    });
    $(".gavias-skins-panel .control-panel").click(function () {
      if ($(this).parents(".gavias-skins-panel").hasClass("active")) {
        $(this).parents(".gavias-skins-panel").removeClass("active");
      } else $(this).parents(".gavias-skins-panel").addClass("active");
    });
    $(".gavias-skins-panel .layout").click(function () {
      $("body").removeClass("wide-layout").removeClass("boxed");
      $("body").addClass($(this).data("layout"));
      $(".gavias-skins-panel .layout").removeClass("active");
      $(this).addClass("active");
      var $container = $(".post-masonry-style");
      $container.imagesLoaded(function () {
        $container.masonry({
          itemSelector: ".item-masory",
          gutterWidth: 0,
          columnWidth: 1,
        });
      });
    });
    /*-------------Milestone Counter----------*/
    jQuery(".milestone-block").each(function () {
      jQuery(this).appear(
        function () {
          var $endNum = parseInt(jQuery(this).find(".milestone-number").text());
          jQuery(this)
            .find(".milestone-number")
            .countTo({
              from: 0,
              to: $endNum,
              speed: 4000,
              refreshInterval: 60,
              formatter: function (value, options) {
                value = value.toFixed(options.decimals);
                value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                return value;
              },
            });
        },
        { accX: 0, accY: 0 }
      );
    });
    /*----------- Animation Progress Bars --------------------*/
    $("[data-progress-animation]").each(function () {
      var $this = $(this);
      $this.appear(
        function () {
          var delay = $this.attr("data-appear-animation-delay")
            ? $this.attr("data-appear-animation-delay")
            : 1;
          if (delay > 1) $this.css("animation-delay", delay + "ms");
          setTimeout(function () {
            $this.animate(
              { width: $this.attr("data-progress-animation") },
              800
            );
          }, delay);
        },
        { accX: 0, accY: -50 }
      );
    });
    /*----------------------------------------------------*/
    /*  Pie Charts
   /*----------------------------------------------------*/
    var pieChartClass = "pieChart",
      pieChartLoadedClass = "pie-chart-loaded";
    function initPieCharts() {
      var chart = $("." + pieChartClass);
      chart.each(function () {
        $(this).appear(function () {
          var $this = $(this),
            chartBarColor = $this.data("bar-color")
              ? $this.data("bar-color")
              : "#F54F36",
            chartBarWidth = $this.data("bar-width")
              ? $this.data("bar-width")
              : 150;
          if (!$this.hasClass(pieChartLoadedClass)) {
            $this
              .easyPieChart({
                animate: 2000,
                size: chartBarWidth,
                lineWidth: 8,
                scaleColor: false,
                trackColor: "#eee",
                barColor: chartBarColor,
              })
              .addClass(pieChartLoadedClass);
          }
        });
      });
    }
    initPieCharts();
    // ============================================================================
    // mb_YTPlayer video background
    // ============================================================================
    if (!jQuery.browser.mobile) {
      $(".youtube-bg").mb_YTPlayer();
    }
    // ============================================================================
    // Fixed top Menu Bar
    // ============================================================================
    if ($(".gv-sticky-menu").length > 0) {
      var sticky = new Waypoint.Sticky({
        element: $(".gv-sticky-menu")[0],
      });
    }
    // ============================================================================
    // Text Typer
    // ============================================================================
    $("[data-typer-targets]", ".rotate-text").typer();
    var animationDimensions = function () {
      var gavias_height = $(window).height();

      $(".bb-container.full-screen").each(function () {
        $(this).css("height", gavias_height);
      });
    };
    $(document).ready(function () {
      if ($(".full-screen").length > 0) {
        animationDimensions();
      }
    });
    $(window).on("load", function () {
      if ($(".full-screen").length > 0) {
        animationDimensions();
      }
    });
    $(window).on("debouncedresize", function (event) {
      if ($(".full-screen").length > 0) {
        setTimeout(function () {
          animationDimensions();
        }, 50);
      }
    });
    // Footer fixed
    var footerFixed = function () {
      var footer_height = $("#footer").height();
      $("body.footer-fixed .gva-body-page").css("margin-bottom", footer_height);
    };
    footerFixed();
    $(window).on("debouncedresize", function (event) {
      footerFixed();
    });
    $('.gsc-tabs-views-ajax ul[data-load="ajax"] a').on("click", function () {
      var $href = $(this).attr("href");
      var self = $(this);
      var main = $($href);
      var main_elements = $($href);
      var height = self
        .parents(".gsc-tabs-views-ajax")
        .find(".tab-pane.active")
        .height();
      if (main.length > 0 && main_elements.data("loaded") == false) {
        var loading = $('<div class="ajax-loading"></div>');
        loading.css("height", height);
        main_elements.html(loading);
        $.ajax({
          url: drupalSettings.gavias_load_ajax_view,
          type: "POST",
          dataType: "html",
          data: "view=" + main.data("view"),
        }).done(function (reponse) {
          main_elements.html(reponse);
          main.data("loaded", "true");
          init_carousel_owl();
          Drupal.attachBehaviors(document);
        });
        return true;
      }
    });
  });
  //====== Pajax =======
  var ajax_links = "a.gva-pajax";
  $(document).pjax(ajax_links, "#gva-popup-ajax .gva-popup-ajax-content", {
    timeout: 5000,
    scrollTo: false,
    fragment: "#gva-pajax-get-content",
    push: false,
  });
  $(document).on("submit", "form.woocommerce-ordering", function (event) {
    $.pjax.submit(event, "#gva-popup-ajax", { fragment: "#wp-main-content" });
  });
  $(document).on("pjax:error", function (xhr, textStatus, error, options) {
    console.log("pjax error " + error);
  });
  $(document).on("pjax:start", function (xhr, options) {
    $("#gva-popup-ajax").addClass("gva-ajax-loading").addClass("open");
    $("body").addClass("loading-pjax open-popup");
    $("html").addClass("open-popup");
  });
  $(document).on("pjax:complete", function (xhr, textStatus, options) {
    $("#gva-popup-ajax").removeClass("gva-ajax-loading");
  });
  $(document).on("pjax:end", function (xhr, textStatus, options) {
    $("body").removeClass("gva-ajax-loading");
    $("#gva-popup-ajax").css("height", "auto");
    jQuery("#camera_wrap_2").camera({
      loader: "pie",
      pagination: false,
      thumbnails: true,
    });
  });
  $(document).delegate("#gva-popup-ajax a.btn-close", "click", function () {
    $(this).parents("#gva-popup-ajax").removeClass("open");
    $("body").removeClass("open-popup");
    $("html").removeClass("open-popup");
    $(this).parents("#gva-popup-ajax").find(".gva-popup-ajax-content").html("");
    $("body").removeClass("loading-pjax");
  });
})(jQuery);
jQuery(document).ready(function () {
  // Tooltips
  jQuery(".tip").each(function () {
    jQuery(this).tooltip({
      html: true,
      title: jQuery("#" + jQuery(this).data("tip")).html(),
    });
  });
  jQuery(".block-field-blocknodearticlefield-author-name ").prepend(
    '<img src="/sites/default/files/ginesys/author.svg" class="blog_detail_author_img">'
  );
  jQuery(".previous-article")
    .parents(".layout")
    .css("border-top", "1px solid #dadada");
  jQuery(".previous-article")
    .parents(".layout")
    .css("border-bottom", "1px solid #dadada");
  jQuery(".previous-article").parents(".layout").css("max-width", "1100px");
  jQuery(".previous-article").parents(".layout").css("margin", "0 auto");
  jQuery(".previous-article").parents(".layout").css("margin-top", "40px");
  jQuery(".previous-article").parents(".layout").css("margin-bottom", "60px");
});
jQuery(document).ready(function () {
  if (jQuery(window).width() < 960) {
    jQuery(".frontpage .button-action [href='ask-for-demo']").text('Ask for demo');
  }
  jQuery("body.demo-thank-you").append(
    '<img src="https://ct.capterra.com/capterra_tracker.gif?vid=2095899&vkey=50b64f90a804137b7dc9665645ed22cd" />'
  );
  jQuery(".mobile_no_text").click(function () {
    jQuery(".mobile_no_text").hide();
    jQuery(".mobile_no").show();
    gtag('event','contact_click', {'event_category': 'contact'});
  });
  jQuery(
    "#filter_module .views-col .views-field-field-partner-logo .field-content"
  ).each(function () {
    if (jQuery(this).children().length < 1)
      jQuery(this).parent().parent().remove();
  });
  jQuery(
    "#filter_module .views-col .views-field-field-client-image .field-content"
  ).each(function () {
    if (jQuery(this).children().length < 1)
      jQuery(this).parent().parent().remove();
  });
  jQuery("#toolbar-administration")
    .siblings(".dialog-off-canvas-main-canvas")
    .addClass("admin_panel_content");
  jQuery("#block-footerlocations .menu-item").append("<span> | </span>");
  jQuery("#edit-field-cv-upload-0--2").append(
    '<div class="join_tooltip"> <p>Format Supported <span href="#" data-tooltip="Supports txt, pdf, doc, docx, docs. files only."><span>?</span></span></p></div>'
  );
  if (window.matchMedia("(min-width: 992px)").matches) {
    var transparent_header = jQuery("body").hasClass("transparent_header");
    if (transparent_header == true) {
      jQuery(".main.main-page").removeClass("pt-80");
    } else {
      jQuery(".main.main-page").addClass("pt-80");
    }
    jQuery(".we-megamenu-nolink").hover(
      function () {
        if (transparent_header == true) {
          jQuery("body").removeClass("transparent_header");
          jQuery(".site-branding-logo img").attr(
            "src",
            "/sites/default/files/ginesys/Ginesys-logo.svg"
          );
        }
      },
      function () {
        if (transparent_header == true) {
          jQuery("#header").mouseleave(function () {
            if (jQuery(".header-main.gv-sticky-menu").hasClass("stuck")) {
            } else {
              jQuery("body").addClass("transparent_header");
              jQuery(".site-branding-logo img").attr(
                "src",
                "/sites/default/files/ginesys/Ginesys-logo.svg"
              );
              jQuery(".transparent_header a.site-branding-logo img").attr(
                "src",
                "/sites/default/files/ginesys/Ginesys-logo.svg"
              );
            }
          });
        }
      }
    );
    jQuery(window).scroll(function () {
      if (jQuery(document).scrollTop() > 100) {
        jQuery(".header-main.gv-sticky-menu").addClass("stuck");
        jQuery("body").removeClass("transparent_header");
        jQuery(".navbar").mouseleave(function () {
          jQuery("a.site-branding-logo img").attr(
            "src",
            "/sites/default/files/ginesys/Ginesys-logo.svg"
          );
        });
      } else {
        if (transparent_header == true) {
          jQuery(".header-main.gv-sticky-menu").removeClass("stuck");
          jQuery("body").addClass("transparent_header");
        } else {
          jQuery(".header-main.gv-sticky-menu").removeClass("stuck");
        }
      }
    });
    // Tab Setion Fixed JS
    url = jQuery(location).attr("href");
    if (
      url == "https://www.ginesys.in/solutions-lifestyle" ||
      url == "https://www.ginesys.in/solutions-supermarkets" ||
      url == "https://www.ginesys.in/solutions-fashion-retail"
    ) {
      var getTabId = jQuery(
        ".product_content .nav-tabs li:nth-child(1) a"
      ).attr("href");
      var TabHeight = jQuery("" + getTabId + "").height();
      var distanceFrom = jQuery("#tab_module_id").offset().top;
      var distanceTo1 = distanceFrom + TabHeight;
      var distanceTo1 = distanceTo1 - 100;
      $window = jQuery(window);
      $window.scroll(function () {
        if (
          $window.scrollTop() >= distanceFrom &&
          $window.scrollTop() <= distanceTo1
        ) {
          jQuery(".product_content ul.nav.nav-tabs").addClass("FixedTabNav");
          jQuery(".product_content .tab-content").addClass("FixedTabContent");
        } else {
          jQuery(".product_content ul.nav.nav-tabs").removeClass("FixedTabNav");
          jQuery(".product_content .tab-content").removeClass(
            "FixedTabContent"
          );
        }
      });
      jQuery(".product_content ul.nav.nav-tabs a").click(function () {
        var getTabId = jQuery(this).attr("href");
        var TabHeight = jQuery("" + getTabId + "").height();
        var distanceFrom = jQuery("#tab_module_id").offset().top;
        var distanceTo1 = distanceFrom + TabHeight;
        var distanceTo1 = distanceTo1 - 100;
        jQuery("body, html").animate(
          {
            scrollTop: jQuery("#tab_module_id").offset().top,
          },
          600
        );
        $window = jQuery(window);
        $window.scroll(function () {
          if (
            $window.scrollTop() >= distanceFrom &&
            $window.scrollTop() <= distanceTo1
          ) {
            jQuery(".product_content ul.nav.nav-tabs").addClass("FixedTabNav");
            jQuery(".product_content .tab-content").addClass("FixedTabContent");
          } else {
            jQuery(".product_content ul.nav.nav-tabs").removeClass(
              "FixedTabNav"
            );
            jQuery(".product_content .tab-content").removeClass(
              "FixedTabContent"
            );
          }
        });
      });
    }
    jQuery(".transparent_header .site-branding-logo img").attr(
      "src",
      "/sites/default/files/ginesys/Ginesys-logo.svg"
    );
    jQuery(function () {
      jQuery(window).scroll(function () {
        if (jQuery(this).scrollTop() < 80) {
          jQuery(".transparent_header .site-branding-logo img").attr(
            "src",
            "/sites/default/files/ginesys/Ginesys-logo.svg"
          );
        }
        if (jQuery(this).scrollTop() > 80) {
          jQuery(".transparent_header .site-branding-logo img").attr(
            "src",
            "/sites/default/files/ginesys/Ginesys-logo.svg"
          );
        }
      });
    });
  }
  jQuery(".request_a_demo #edit-submit").prop("value", "Subscribe");
  jQuery(".popup_form_1 input#edit-submit").prop("value", "Download Now");
  jQuery(".subscribe_newsletter #edit-submit").prop("value", "Subscribe");
  jQuery(".block-mailchimp-signup-subscribe-blockmailchimp-subscribe input#edit-mergevars-email").prop("placeholder", "Your E-mail Address");
  jQuery(".change_submit_btn #edit-submit").prop("value", "Submit");
  jQuery(".contact-message-join-our-team-form input#edit-submit--2").prop(
    "value",
    "Submit"
  );
  jQuery(".popup-youtube").text(" ");
  jQuery(".popup-youtube").each(function () {
    jQuery(this).wrapInner('<i class="fa fa-play" aria-hidden="true"></i>');
  });
  jQuery(function () {
    jQuery(".popup-youtube, .popup-vimeo").magnificPopup({
      disableOn: 700,
      type: "iframe",
      mainClass: "mfp-fade",
      removalDelay: 160,
      preloader: false,
      fixedContentPos: false,
    });
  });
  jQuery(function () {
    jQuery(".views-field-field-video .field-content a").magnificPopup({
      disableOn: 700,
      type: "iframe",
      mainClass: "mfp-fade",
      removalDelay: 160,
      preloader: false,
      fixedContentPos: false,
    });
  });
  jQuery(".popup_form_1 .spb-popup-main-wrapper ").prepend(
    '<div class="col-lg-6"><h3>Please Share Your Details to view the Case Study</h3><div class="main_content"><h6>Brand Details</h6><p>description text comes here</p></div></div>'
  );
  jQuery(".popup_form_1 .contact-message-popup-form-form").addClass("col-lg-6");
  jQuery(".lifestyle-brands a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/lifestyle-brands.svg" />'
  );
  jQuery(".supermarkets a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/supermarkets.svg" />'
  );
  jQuery(".fashion-retail a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/fashion-retail.svg" />'
  );
  jQuery(".fashion-distribution a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/fashion-distribution.svg" />'
  );
  jQuery(".about-us a").prepend(
    '<img id="theImg" src="/sites/default/files/ginesys/about_us_nav.svg" />'
  );
  jQuery(".our-customers a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/customer.svg" />'
  );
  jQuery(".partner-us a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/partner.svg" />'
  );
  jQuery(".career a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/career.svg" />'
  );
  jQuery(".blog a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/blog.svg" />'
  );
  jQuery(".retail a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/retail.svg" />'
  );
  jQuery(".ecommerce a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/ecommerce.svg" />'
  );
  jQuery(".erp a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/erp.svg" />'
  );
 jQuery(".pos a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/credit-card.svg" />'
  );
  jQuery(".integrations a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/integrations.svg" />'
  );
  jQuery(".business-intelligence a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/business-intelligence.svg" />'
  );
  jQuery(".gst a").prepend(
    '<img id="theImg" src="/sites/default/files/mega-menu/business-intelligence.svg" />'
  );
  jQuery(".recent_blogs_row .related-nodes-block--row--content").prepend(
    '<img class="blog_related_post_img"  src="/sites/default/files/ginesys/placeholder-images.jpg" />'
  );
  var i = 1;
  jQuery(".related-nodes-block--row--prefix ").each(function () {
    var bbb = jQuery(this).text();
    jQuery(
      ".recent_blogs .recent_blogs_row:nth-child(" +
        i +
        ") .blog_related_post_img"
    ).attr("src", bbb);
    i = i + 1;
  });
});
function cutsomerFilterFuction() {
  if (window.matchMedia("(min-width: 992px)").matches) {
    jQuery(".partner_filter .form-select").css("width", "20%");
    jQuery(".partner_filter .views-exposed-form .form-item").css(
      "text-align",
      "center"
    );
  }
  jQuery(
    "#filter_module .views-col .views-field-field-partner-logo .field-content"
  ).each(function () {
    if (jQuery(this).children().length < 1)
      jQuery(this).parent().parent().remove();
  });
  jQuery(
    "#filter_module .views-col .views-field-field-client-image .field-content"
  ).each(function () {
    if (jQuery(this).children().length < 1)
      jQuery(this).parent().parent().remove();
  });
  jQuery("#filter_customer .views-col").each(function () {
    if (jQuery(this).children().length < 1) {
      jQuery(this).remove();
    }
  });
  jQuery(function () {
    jQuery(".views-field-field-video .field-content a").magnificPopup({
      disableOn: 700,
      type: "iframe",
      mainClass: "mfp-fade",
      removalDelay: 160,
      preloader: false,
      fixedContentPos: false,
    });
  });
  jQuery(".views-field-field-video a").parents(".views-field-field-video").css({
    width: "100%",
    "background-color": "white",
    height: "25px",
    position: "absolute",
    bottom: "0px",
    left: "0px",
    "z-index": "1",
  });
  jQuery(".views-field-field-case-studypdf a").parents(".field-content").css({
    width: "100%",
    "background-color": "white",
    height: "25px",
    position: "absolute",
    bottom: "0px",
    left: "0px",
  });
  jQuery(".views-col .views-field-field-case-studypdf a").text(
    "View Case Study"
  );
  jQuery(".views-field-field-case-studypdf a").click(function () {
    jQuery(this).attr("target", "_blank");
  });
  jQuery(".views-field-field-case-studypdf a").click(function (e) {
    return false;
  });
  jQuery(".views-col .file a").click(function () {
    var casestudy_pdf = jQuery(this).attr("href");
    console.log(casestudy_pdf);
    jQuery("#contact-message-popup-form-form").submit(function () {
      jQuery.ajax({
        url: casestudy_pdf,
        method: "GET",
        xhrFields: {
          responseType: "blob",
        },
        success: function (data) {
          var a = document.createElement("a");
          var url = window.URL.createObjectURL(data);
          a.href = url;
          a.download = casestudy_pdf;
          document.body.append(a);
          a.click();
          a.remove();
          window.URL.revokeObjectURL(url);
        },
      });
    });
  });
  jQuery(function () {
    if (
      jQuery("#block-contactblock-5").parent().prop("className") ==
      "block-contactblock-5-modal"
    ) {
      jQuery("#block-contactblock-5").unwrap();
    }
    jQuery(".file--application-pdf>a").click(function () {
      if (
        jQuery("#block-contactblock-5").parent().prop("className") ==
        "block-contactblock-5-modal"
      ) {
        jQuery("#block-contactblock-5").unwrap();
      }
      jQuery(".block-contactblock-5-modal").css("display", "block");
      jQuery(".file--application-pdf>a").removeClass("current_client");
      jQuery(this).addClass("current_client");
      var aaa = jQuery(".file--application-pdf>.current_client")
        .parent()
        .parent()
        .parent()
        .parent();
      jQuery(aaa).each(function (index) {
        var customer_text = jQuery(this)
          .find(".views-field-field-customer-description")
          .text();
        jQuery(".popup_form_1 .spb-popup-main-wrapper p").html(customer_text);
      });
      var href = jQuery(this).attr("href");
    });
  });
}
