// Scroll parallax: elements with data-parallax="0.2" move at that fraction of the scroll,
// so they drift behind the content. Off for people who prefer reduced motion.
const layers = [...document.querySelectorAll('[data-parallax]')];

// Phones skip it: momentum scrolling and the moving address bar make it jump.
if (layers.length && window.matchMedia('(min-width: 768px) and (prefers-reduced-motion: no-preference)').matches) {
    let ticking = false;
    const update = () => {
        const y = window.scrollY;
        for (const el of layers) {
            if (y < window.innerHeight * 1.5) el.style.transform = `translate3d(0, ${y * Number(el.dataset.parallax)}px, 0)`;
        }
        ticking = false;
    };
    window.addEventListener('scroll', () => {
        if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
}
