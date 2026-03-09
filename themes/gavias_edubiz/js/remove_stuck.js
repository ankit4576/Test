/****************************************************
 * FULL-SCREEN LOADER (Inject HTML + CSS + Min Delay)
 ****************************************************/
(function () {
  // Create loader wrapper
  console.log("Loader injected!");

  const loader = document.createElement('div');
  loader.id = 'custom-page-loader';
  loader.innerHTML = `
    <div class="loader-inner">
      <img src="/sites/default/files/loader.gif" alt="Loading..."/>
    </div>
  `;
  document.documentElement.appendChild(loader);

  // Inject CSS (no external file needed)
  const style = document.createElement('style');
  style.innerHTML = `
    #custom-page-loader {
      position: fixed;
      inset: 0;
      background: #ffffff;
      z-index: 999999;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 1;
      transition: opacity 0.4s ease;
    }
    #custom-page-loader.fade-out {
      opacity: 0;
      pointer-events: none;
    }
    #custom-page-loader .loader-inner img {
      width: 60px;
      height: auto;
    }
  `;
  document.head.appendChild(style);

  const MIN_DISPLAY = 100; // Minimum 500ms
  const startTime = performance.now();

  function hideLoader() {
    const elapsed = performance.now() - startTime;
    const delay = Math.max(0, MIN_DISPLAY - elapsed);

    setTimeout(() => {
      loader.classList.add('fade-out');
      setTimeout(() => loader.remove(), 150); // Wait for fade-out
    }, delay);
  }

  // When browser finishes rendering page content
  window.addEventListener('load', hideLoader);

  // Optional: support for AJAX-loaded content (Drupal behaviors/Ajax)
  document.addEventListener('ajaxComplete', hideLoader);
})();


/****************************************************
 * STICKY HEADER SCRIPT
 ****************************************************/

document.addEventListener('DOMContentLoaded', function () {
  const header = document.querySelector('.header-main.gv-sticky-menu');
  if (!header) return;

  function handleStickyToggle() {
    if (window.innerWidth <= 767) return;

    if (window.scrollY <= 0) {
      header.classList.remove('stuck');
    } else {
      header.classList.add('stuck');
    }
  }

  // Initial check (run repeatedly for the first 500ms in case the class is dynamically added)
  let tries = 0;
  const interval = setInterval(() => {
    handleStickyToggle();
    tries++;
    if (tries >= 10) clearInterval(interval); // 10 x 50ms = 500ms
  }, 50);

  // Also re-check on scroll
  window.addEventListener('scroll', handleStickyToggle);
});