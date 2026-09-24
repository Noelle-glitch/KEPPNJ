/* Slider hero: panah, titik, sentuh, dan autoplay dengan jeda waktu */
document.querySelectorAll('[data-slider]').forEach(function (slider) {
    var track = slider.querySelector('[data-slider-track]');
    var slides = track ? Array.from(track.children) : [];
    var dotsBox = slider.querySelector('[data-slider-dots]');
    if (!track || slides.length === 0) return;

    var index = 0;
    var dots = [];
    var AUTOPLAY_DELAY = 5000; // 5 detik per slide, ubah sesuai selera
    var timer = null;

    if (dotsBox) {
        slides.forEach(function (_, i) {
            var dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Ke slide ' + (i + 1));
            dot.addEventListener('click', function () { go(i); restart(); });
            dotsBox.appendChild(dot);
            dots.push(dot);
        });
    }

    function go(next) {
        index = (next + slides.length) % slides.length;
        track.style.transform = 'translateX(-' + index * 100 + '%)';
        dots.forEach(function (dot, i) {
            dot.setAttribute('aria-current', i === index ? 'true' : 'false');
        });
    }

    function start() {
        if (slides.length < 2) return;
        timer = setInterval(function () { go(index + 1); }, AUTOPLAY_DELAY);
    }

    function stop() {
        clearInterval(timer);
    }

    function restart() {
        stop();
        start();
    }

    var prev = slider.querySelector('[data-slider-prev]');
    var next = slider.querySelector('[data-slider-next]');
    if (prev) prev.addEventListener('click', function () { go(index - 1); restart(); });
    if (next) next.addEventListener('click', function () { go(index + 1); restart(); });

    // Geser dengan sentuhan di perangkat mobile
    var startX = null;
    slider.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', function (e) {
        if (startX === null) return;
        var delta = e.changedTouches[0].clientX - startX;
        if (Math.abs(delta) > 45) { go(delta < 0 ? index + 1 : index - 1); restart(); }
        startX = null;
    });

    // Autoplay berhenti sementara saat kursor di atas slider
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);

    go(0);
    start();
});

/* Navbar: dropdown klik & menu layar kecil */
(function () {
    var menu = document.querySelector('[data-nav-menu]');
    var toggle = document.querySelector('[data-nav-toggle]');

    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var open = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    var subToggles = document.querySelectorAll('[data-sub-toggle]');

    subToggles.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var item = btn.closest('.nav-item');
            var open = item.classList.contains('is-open');

            // Tutup dropdown lain
            document.querySelectorAll('.nav-item.is-open').forEach(function (other) {
                if (other !== item) {
                    other.classList.remove('is-open');
                    var b = other.querySelector('[data-sub-toggle]');
                    if (b) b.setAttribute('aria-expanded', 'false');
                }
            });

            item.classList.toggle('is-open', !open);
            btn.setAttribute('aria-expanded', !open ? 'true' : 'false');
        });
    });

    // Klik di luar navbar menutup dropdown
    document.addEventListener('click', function (e) {
        if (e.target.closest('.main-nav')) return;
        document.querySelectorAll('.nav-item.is-open').forEach(function (item) {
            item.classList.remove('is-open');
            var b = item.querySelector('[data-sub-toggle]');
            if (b) b.setAttribute('aria-expanded', 'false');
        });
    });

    // Tombol Esc menutup dropdown
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('.nav-item.is-open').forEach(function (item) {
            item.classList.remove('is-open');
            var b = item.querySelector('[data-sub-toggle]');
            if (b) b.setAttribute('aria-expanded', 'false');
        });
    });
})();
/* Toggle bahasa (EN/ID) */
(function () {
    var toggle = document.querySelector('[data-lang-toggle]');
    if (!toggle) return;
 
    var buttons = toggle.querySelectorAll('[data-lang-btn]');
 
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var lang = btn.getAttribute('data-lang-btn');
            toggle.setAttribute('data-active', lang);
 
            buttons.forEach(function (b) {
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
 
            // TODO: sambungkan ke route ganti bahasa beneran, contoh:
            // window.location.href = '/' + lang;
        });
    });
})();

/* Filter kategori sertifikat: klik tab -> sembunyikan kartu yang gak cocok */
(function () {
    var tabs = document.querySelector('[data-filter-tabs]');
    var grid = document.querySelector('[data-cert-grid]');
    if (!tabs || !grid) return;

    var buttons = tabs.querySelectorAll('[data-filter-tab]');
    var cards = grid.querySelectorAll('[data-cert-category]');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var category = btn.getAttribute('data-filter-tab');

            buttons.forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
                b.setAttribute('aria-selected', b === btn ? 'true' : 'false');
            });

            cards.forEach(function (card) {
                var match = category === 'Semua' || card.getAttribute('data-cert-category') === category;
                card.hidden = !match;
            });
        });
    });
})();

/* Kartu struktur organisasi muncul satu-satu pas discroll */
(function () {
    var nodes = document.querySelectorAll('[data-org-node]');
    if (nodes.length === 0) return;

    if (!('IntersectionObserver' in window)) {
        nodes.forEach(function (n) { n.classList.add('is-visible'); });
        return;
    }

    var order = 0;
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            var el = entry.target;
            var delay = order * 90;
            order += 1;
            setTimeout(function () { el.classList.add('is-visible'); }, delay);
            observer.unobserve(el);
        });
    }, { threshold: 0.2 });

    nodes.forEach(function (n) { observer.observe(n); });
})();

/* Kotak alur muncul satu-satu pas discroll (sama polanya kayak struktur organisasi) */
(function () {
    var steps = document.querySelectorAll('[data-flow-step]');
    if (steps.length === 0) return;

    if (!('IntersectionObserver' in window)) {
        steps.forEach(function (n) { n.classList.add('is-visible'); });
        return;
    }

    var order = 0;
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            var el = entry.target;
            var delay = order * 70;
            order += 1;
            setTimeout(function () { el.classList.add('is-visible'); }, delay);
            observer.unobserve(el);
        });
    }, { threshold: 0.15 });

    steps.forEach(function (n) { observer.observe(n); });
})();

/* Toggle dark/light mode, disimpan di localStorage */
(function () {
    var btn = document.querySelector('[data-theme-toggle]');
    if (!btn) return;

    btn.addEventListener('click', function () {
        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if (isDark) {
            document.documentElement.removeAttribute('data-theme');
            localStorage.setItem('theme', 'light');
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
        }
    });
})();

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Chart Period
    |--------------------------------------------------------------------------
    */

    const chartPeriod = document.getElementById('chartPeriod');

    if (chartPeriod) {

        chartPeriod.addEventListener('change', function () {

            const value = this.value;

            console.log('Chart period:', value);

            /*
             * Nanti kalau sudah pakai database/AJAX,
             * data chart bisa diambil berdasarkan value ini.
             */

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Chart Tooltip
    |--------------------------------------------------------------------------
    */

    const chartBars = document.querySelectorAll('.chart-bar');

    chartBars.forEach(function (bar) {

        bar.addEventListener('mouseenter', function () {

            this.style.transform = 'scaleX(1.08)';

        });

        bar.addEventListener('mouseleave', function () {

            this.style.transform = 'scaleX(1)';

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Smooth Scroll
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('a[href^="#"]').forEach(function (link) {

        link.addEventListener('click', function (event) {

            const targetId = this.getAttribute('href');

            if (!targetId || targetId === '#') {
                return;
            }

            const target = document.querySelector(targetId);

            if (!target) {
                return;
            }

            event.preventDefault();

            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        });

    });

});

/* Accordion FAQ */
(function () {
    document.querySelectorAll('[data-faq-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = btn.closest('[data-faq-item]');
            var answer = item.querySelector('[data-faq-answer]');
            var isOpen = btn.getAttribute('aria-expanded') === 'true';

            // Tutup accordion lain (opsional: hapus blok ini kalau mau bisa buka banyak sekaligus)
            document.querySelectorAll('[data-faq-item]').forEach(function (other) {
                if (other === item) return;
                other.querySelector('[data-faq-toggle]').setAttribute('aria-expanded', 'false');
                other.querySelector('[data-faq-answer]').style.maxHeight = null;
            });

            btn.setAttribute('aria-expanded', String(!isOpen));
            answer.style.maxHeight = !isOpen ? answer.scrollHeight + 'px' : null;
        });
    });
})();


