// Studio Fryzur Aneta Proć — scroll reveals + booking form submit
(function() {
    'use strict';

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.reveal').forEach(function(el) { observer.observe(el); });
        });
    } else {
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.reveal').forEach(function(el) { el.classList.add('is-visible'); });
        });
    }

    // ─── Mobile drawer toggle ──────────────────────────
    var hamburger = document.getElementById('hamburger-btn');
    var drawer    = document.getElementById('mobile-drawer');
    var backdrop  = document.getElementById('mobile-drawer-backdrop');

    function openDrawer() {
        if (!drawer || !hamburger) return;
        drawer.classList.add('is-open');
        if (backdrop) backdrop.classList.add('is-open');
        hamburger.classList.add('is-open');
        hamburger.setAttribute('aria-expanded', 'true');
        drawer.setAttribute('aria-hidden', 'false');
        document.body.classList.add('drawer-open');
    }
    function closeDrawer() {
        if (!drawer || !hamburger) return;
        drawer.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
        hamburger.classList.remove('is-open');
        hamburger.setAttribute('aria-expanded', 'false');
        drawer.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('drawer-open');
    }
    if (hamburger) {
        hamburger.addEventListener('click', function() {
            if (drawer && drawer.classList.contains('is-open')) closeDrawer();
            else openDrawer();
        });
    }
    if (backdrop) backdrop.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && drawer && drawer.classList.contains('is-open')) closeDrawer();
    });
    if (drawer) {
        drawer.addEventListener('click', function(e) {
            if (e.target.tagName === 'A') closeDrawer();
        });
    }
    // Auto-close when window resizes back to desktop
    var resizeTimer = null;
    window.addEventListener('resize', function() {
        if (resizeTimer) clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth > 880 && drawer && drawer.classList.contains('is-open')) closeDrawer();
        }, 150);
    });

    // Booking form / contact form AJAX submit
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (!form.classList || (!form.classList.contains('booking-form') && !form.classList.contains('contact-form'))) return;
        e.preventDefault();
        var status = form.querySelector('[data-bf-status]') || form.querySelector('[data-cf-status]');
        var base = (status && status.classList.contains('bf-status')) ? 'bf-status' : 'cf-status';
        if (status) { status.textContent = 'Wysyłanie...'; status.className = base; }
        var fd = new FormData(form);
        fetch(form.action, { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data && data.ok) {
                    if (status) { status.textContent = data.message || 'Wysłane'; status.className = base + ' success'; }
                    form.reset();
                } else {
                    if (status) { status.textContent = (data && data.error) || 'Błąd'; status.className = base + ' error'; }
                }
            })
            .catch(function() {
                if (status) { status.textContent = 'Błąd sieci'; status.className = base + ' error'; }
            });
    });
})();
