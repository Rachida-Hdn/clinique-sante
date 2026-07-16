/**
 * Animation "count-up" pour la section "Nos chiffres"
 * Déclenchée automatiquement quand la section devient visible à l'écran.
 */
document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('[data-countup]');
    if (!counters.length) return;

    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-countup'), 10) || 0;
        const duration = 1600; // ms
        const startTime = performance.now();

        function step(now) {
            const progress = Math.min((now - startTime) / duration, 1);
            // easeOutCubic pour un effet de ralentissement naturel
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = Math.floor(eased * target);
            el.textContent = value.toLocaleString('fr-FR');
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target.toLocaleString('fr-FR');
            }
        }
        requestAnimationFrame(step);
    }

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                const container = entry.target;
                container.querySelectorAll('[data-countup]').forEach(animateCounter);
                observer.unobserve(container);
            }
        });
    }, { threshold: 0.3 });

    const statsSection = document.querySelector('.stats-section');
    if (statsSection) observer.observe(statsSection);
});
