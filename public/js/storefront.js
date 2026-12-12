(function () {
    var nav = document.getElementById('site-nav');
    var toggle = document.querySelector('.nav-toggle');
    if (nav && toggle) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            var label = toggle.querySelector('.sr-only');
            if (label) label.textContent = open ? 'Fermer le menu' : 'Ouvrir le menu';
        });
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.matchMedia('(max-width: 980px)').matches) {
                    nav.classList.remove('is-open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }

    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-toggle-password'));
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Masquer' : 'Afficher';
        });
    });

    document.querySelectorAll('[data-qty]').forEach(function (wrap) {
        var input = wrap.querySelector('input');
        var minus = wrap.querySelector('[data-qty-minus]');
        var plus = wrap.querySelector('[data-qty-plus]');
        if (!input || !minus || !plus) return;
        function clamp() {
            var min = Number(input.getAttribute('min') || 1);
            var max = Number(input.getAttribute('max') || 99);
            var value = Number(input.value);
            if (!value || value < min) value = min;
            if (value > max) value = max;
            input.value = value;
        }
        function change(step) {
            input.value = Number(input.value || 1) + step;
            clamp();
            if (wrap.hasAttribute('data-autosubmit')) {
                var form = wrap.closest('form');
                if (form) form.submit();
            }
        }
        minus.addEventListener('click', function () { change(-1); });
        plus.addEventListener('click', function () { change(1); });
    });

    var themeButton = document.querySelector('[data-theme-toggle]');
    function themeLabel() {
        if (!themeButton) return;
        var light = document.documentElement.getAttribute('data-theme') === 'light';
        themeButton.setAttribute('aria-label', light ? 'Activer le mode sombre' : 'Activer le mode clair');
    }
    themeLabel();
    if (themeButton) {
        themeButton.addEventListener('click', function () {
            var next = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', next);
            try { localStorage.setItem('ecommerce-theme', next); } catch (e) {}
            themeLabel();
        });
    }

    document.querySelectorAll('.toast').forEach(function (toast) {
        var close = toast.querySelector('[data-close-toast]');
        if (close) close.addEventListener('click', function () { toast.remove(); });
    });
    document.querySelectorAll('.toast.success').forEach(function (toast) {
        setTimeout(function () { toast.classList.add('is-out'); }, 4200);
        setTimeout(function () { toast.remove(); }, 4600);
    });

    var toTop = document.querySelector('.to-top');
    if (toTop) {
        var onScroll = function () { toTop.hidden = window.scrollY < 500; };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        toTop.addEventListener('click', function () {
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
        });
    }
})();
