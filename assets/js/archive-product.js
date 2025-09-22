document.addEventListener('DOMContentLoaded', function () {
    var lists = document.querySelectorAll('ul.products');
    lists.forEach(function (ul) {
      if (!ul.classList.contains('columns-3')) {
        ul.classList.add('columns-3');
      }
    });
  });
  

    // Logo slider

    (function () {
        const track = document.getElementById('logoStripTrack');
        if (!track) return;
      
        const prevBtn = document.querySelector('.logo-strip__nav--prev');
        const nextBtn = document.querySelector('.logo-strip__nav--next');
      
        // Original slides (never mutated)
        const originalSlides = Array.from(track.children);
        const totalOriginal = originalSlides.length;
      
        // State
        let V = getVisibleCount(); // how many are visible (5/3/2)
        let index = V;             // start after the leading clones
        let isAnimating = false;
      
        // ----- helpers -----
        function getVisibleCount() {
          const w = window.innerWidth;
          if (w >= 1025) return 5;
          if (w >= 641)  return 3;
          return 2;
        }
      
        function getGap() {
          const styles = window.getComputedStyle(track);
          const gap = parseFloat(styles.columnGap || styles.gap || 0);
          return isNaN(gap) ? 0 : gap;
        }
      
        function stepWidth() {
          const slide = track.querySelector('.logo-strip__slide');
          return slide ? slide.getBoundingClientRect().width + getGap() : 0;
        }
      
        function setTransform(i, withTransition = true) {
          if (!withTransition) track.style.transition = 'none';
          const x = -stepWidth() * i;
          track.style.transform = `translateX(${x}px)`;
          if (!withTransition) {
            // Force reflow so next transition can happen
            // eslint-disable-next-line no-unused-expressions
            track.offsetHeight;
            track.style.transition = '';
          }
        }
      
        function clearClones() {
          track.querySelectorAll('.logo-strip__slide[data-clone="1"]').forEach(n => n.remove());
        }
      
        function setupClones() {
          clearClones();
          V = Math.min(getVisibleCount(), totalOriginal); // guard if fewer than V slides
      
          // Clone first V to end
          originalSlides.slice(0, V).forEach(s => {
            const c = s.cloneNode(true);
            c.setAttribute('data-clone', '1');
            track.appendChild(c);
          });
      
          // Clone last V to start
          originalSlides.slice(-V).forEach(s => {
            const c = s.cloneNode(true);
            c.setAttribute('data-clone', '1');
            track.insertBefore(c, track.firstChild);
          });
      
          // Reset index and jump to the first real slide (after the prepended clones)
          index = V;
          setTransform(index, false);
        }
      
        function next() {
          if (isAnimating) return;
          isAnimating = true;
          index += 1;
          setTransform(index, true);
        }
      
        function prev() {
          if (isAnimating) return;
          isAnimating = true;
          index -= 1;
          setTransform(index, true);
        }
      
        // When a transition ends, if we are on a clone edge, snap to the same visual slide in the real set
        track.addEventListener('transitionend', () => {
          const lastRealIndex = V + totalOriginal - 1;
      
          if (index > lastRealIndex) {
            // moved past last real -> snap back to first real
            index = V;
            setTransform(index, false);
          } else if (index < V) {
            // moved before first real -> snap to last real
            index = V + totalOriginal - 1;
            setTransform(index, false);
          }
          isAnimating = false;
        });
      
        // Nav
        prevBtn && prevBtn.addEventListener('click', prev);
        nextBtn && nextBtn.addEventListener('click', next);
      
        // Build & start
        setupClones();
      
        // Rebuild clones and keep position on resize (so no blanks at breakpoints)
        let resizeTO;
        window.addEventListener('resize', () => {
          clearTimeout(resizeTO);
          resizeTO = setTimeout(() => {
            const currentOffset = index - V; // where we were within real list
            setupClones();
            // restore similar position after rebuild
            index = V + Math.max(0, Math.min(totalOriginal - 1, currentOffset));
            setTransform(index, false);
          }, 150);
        });
      
        // Optional autoplay: uncomment to enable
        // let auto = setInterval(next, 3500);
        // track.addEventListener('mouseenter', () => clearInterval(auto));
        // track.addEventListener('mouseleave', () => (auto = setInterval(next, 3500)));
      })();
      