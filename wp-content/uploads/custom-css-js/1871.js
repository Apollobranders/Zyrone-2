<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
/* Default comment here */ 

    // Scroll behavior: toggle "scrolled" class on the nav
    (function () {
      const nav = document.getElementById("Header");
      const SCROLL_THRESHOLD = 80; // px

      let lastKnownScrollY = 0;
      let ticking = false;

      function onScroll() {
        lastKnownScrollY = window.scrollY || window.pageYOffset;

        if (!ticking) {
          window.requestAnimationFrame(function () {
            if (lastKnownScrollY > SCROLL_THRESHOLD) {
              nav.classList.add(".wpr-sticky-header");
            } else {
              nav.classList.remove(".wpr-sticky-header");
            }
            ticking = false;
          });

          ticking = true;
        }
      }

      window.addEventListener("scroll", onScroll, { passive: true });
    })();</script>
<!-- end Simple Custom CSS and JS -->
