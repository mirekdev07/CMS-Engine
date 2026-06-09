// ModuloHaus — scroll-based reveals + counter animation
(function() {
    'use strict';

    if (!('IntersectionObserver' in window)) {
        // Fallback: just show everything
        document.querySelectorAll('.reveal').forEach(function(el) { el.classList.add('is-visible'); });
        return;
    }

    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                if (entry.target.dataset.counter !== undefined) {
                    animateCounter(entry.target);
                }
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -60px 0px' });

    function init() {
        document.querySelectorAll('.reveal').forEach(function(el) { observer.observe(el); });
        document.querySelectorAll('[data-counter]').forEach(function(el) { observer.observe(el); });
    }

    function animateCounter(el) {
        if (el.dataset.animated) return;
        el.dataset.animated = '1';
        var target = parseFloat(el.dataset.counter || '0');
        if (!isFinite(target)) return;
        var prefix = el.dataset.prefix || '';
        var suffix = el.dataset.suffix || '';
        var duration = 1400;
        var start = performance.now();
        function tick(now) {
            var t = Math.min((now - start) / duration, 1);
            var eased = 1 - Math.pow(1 - t, 3);
            var current = Math.floor(target * eased);
            el.textContent = prefix + current + suffix;
            if (t < 1) requestAnimationFrame(tick);
            else el.textContent = prefix + target + suffix;
        }
        requestAnimationFrame(tick);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
