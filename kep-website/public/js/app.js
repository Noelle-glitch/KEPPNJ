/* ==========================================================
   app.js — Komite Etik Penelitian PNJ
   FILE LENGKAP. Timpa SELURUH isi public/js/app.js dengan ini.
   Tiap fitur dibungkus sendiri, jadi aman walau halaman
   tertentu tidak punya elemennya.
   ========================================================== */

/* ---------- Header: bayangan halus saat discroll ---------- */
(function () {
    var header = document.querySelector('.site-header');
    if (!header) return;

    function onScroll() {
        header.classList.toggle('is-scrolled', window.scrollY > 8);
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();


/* ---------- Navbar: dropdown klik + menu layar kecil ---------- */
(function () {
    var menu = document.querySelector('[data-nav-menu]');
    var toggle = document.querySelector('[data-nav-toggle]');

    function closeAll(except) {
        document.querySelectorAll('.nav-item.is-open').forEach(function (item) {
            if (item === except) return;
            item.classList.remove('is-open');
            var b = item.querySelector('[data-sub-toggle]');
            if (b) b.setAttribute('aria-expanded', 'false');
        });
    }

    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var open = menu.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    document.querySelectorAll('[data-sub-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var item = btn.closest('.nav-item');
            var wasOpen = item.classList.contains('is-open');

            closeAll(item);
            item.classList.toggle('is-open', !wasOpen);
            btn.setAttribute('aria-expanded', !wasOpen ? 'true' : 'false');
        });
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.main-nav')) return;
        closeAll(null);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAll(null);
    });
})();


/* ---------- Tema terang / gelap ---------- */
document.addEventListener('DOMContentLoaded', function () {
    var btn = document.querySelector('[data-theme-toggle]');
    if (!btn) return;

    btn.addEventListener('click', function () {
        var root = document.documentElement;
        var isDark = root.getAttribute('data-theme') === 'dark';

        if (isDark) {
            root.removeAttribute('data-theme');
            try { localStorage.setItem('theme', 'light'); } catch (e) {}
        } else {
            root.setAttribute('data-theme', 'dark');
            try { localStorage.setItem('theme', 'dark'); } catch (e) {}
        }
    });
});

/* ---------- Slider hero: panah, titik, sentuh, autoplay ---------- */
document.querySelectorAll('[data-slider]').forEach(function (slider) {
    var track = slider.querySelector('[data-slider-track]');
    var slides = track ? Array.from(track.children) : [];
    var dotsBox = slider.querySelector('[data-slider-dots]');
    if (!track || slides.length === 0) return;

    var index = 0;
    var dots = [];
    var AUTOPLAY_DELAY = 5000; // milidetik
    var timer = null;

    function go(next) {
        index = (next + slides.length) % slides.length;
        track.style.transform = 'translateX(-' + index * 100 + '%)';
        dots.forEach(function (dot, i) {
            dot.setAttribute('aria-current', i === index ? 'true' : 'false');
        });
    }

    function stop() { clearInterval(timer); }

    function start() {
        if (slides.length < 2) return;
        stop();
        timer = setInterval(function () { go(index + 1); }, AUTOPLAY_DELAY);
    }

    function restart() { stop(); start(); }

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

    var prev = slider.querySelector('[data-slider-prev]');
    var next = slider.querySelector('[data-slider-next]');
    if (prev) prev.addEventListener('click', function () { go(index - 1); restart(); });
    if (next) next.addEventListener('click', function () { go(index + 1); restart(); });

    var startX = null;
    slider.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', function (e) {
        if (startX === null) return;
        var delta = e.changedTouches[0].clientX - startX;
        if (Math.abs(delta) > 45) { go(delta < 0 ? index + 1 : index - 1); restart(); }
        startX = null;
    });

    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);

    go(0);
    start();
});


/* ---------- Animasi muncul saat discroll (struktur, alur) ---------- */
(function () {
    var items = document.querySelectorAll('[data-org-node], [data-flow-step]');
    if (items.length === 0) return;

    if (!('IntersectionObserver' in window)) {
        items.forEach(function (n) { n.classList.add('is-visible'); });
        return;
    }

    var order = 0;
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            var el = entry.target;
            var delay = order * 80;
            order += 1;
            setTimeout(function () { el.classList.add('is-visible'); }, delay);
            observer.unobserve(el);
        });
    }, { threshold: 0.15 });

    items.forEach(function (n) { observer.observe(n); });
})();


/* ---------- Modal flipbook (halaman warta) ---------- */
(function () {
    var modal = document.querySelector('[data-flipbook-modal]');
    var frame = document.querySelector('[data-flipbook-frame]');
    var closeBtn = document.querySelector('[data-flipbook-close]');
    if (!modal || !frame) return;

    function open(url) {
        if (!url || url === '#') return;
        frame.src = url;
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function close() {
        modal.hidden = true;
        frame.src = '';
        document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-flipbook-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            open(btn.getAttribute('data-flipbook-open'));
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', close);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) close();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) close();
    });
})();


/* ---------- Accordion FAQ ---------- */
(function () {
    var items = document.querySelectorAll('[data-faq-item]');
    if (items.length === 0) return;

    items.forEach(function (item) {
        var btn = item.querySelector('[data-faq-toggle]');
        var answer = item.querySelector('[data-faq-answer]');
        if (!btn || !answer) return;

        btn.addEventListener('click', function () {
            var isOpen = btn.getAttribute('aria-expanded') === 'true';

            // Tutup yang lain
            items.forEach(function (other) {
                if (other === item) return;
                var ob = other.querySelector('[data-faq-toggle]');
                var oa = other.querySelector('[data-faq-answer]');
                if (ob) ob.setAttribute('aria-expanded', 'false');
                if (oa) oa.style.maxHeight = null;
            });

            btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            answer.style.maxHeight = isOpen ? null : answer.scrollHeight + 'px';
        });
    });
})();


/* ---------- Chat widget: geser, buka/tutup, bot (scope KEP) ---------- */
(function () {
    var widget = document.querySelector('[data-chat-widget]');
    var fab = document.querySelector('[data-chat-fab]');
    var panel = document.querySelector('[data-chat-panel]');
    var body = document.querySelector('[data-chat-body]');
    var form = document.querySelector('[data-chat-form]');
    var input = document.querySelector('[data-chat-input]');
    if (!widget || !fab || !panel) return;

    /* --- Geser tombol --- */
    var dragging = false;
    var moved = false;
    var startPos = { x: 0, y: 0 };
    var offsetX = 0;
    var offsetY = 0;

    function clamp(val, min, max) { return Math.max(min, Math.min(max, val)); }

    function startDrag(x, y) {
        dragging = true;
        moved = false;
        startPos = { x: x, y: y };
        var rect = widget.getBoundingClientRect();
        offsetX = x - rect.left;
        offsetY = y - rect.top;
    }

    function duringDrag(x, y) {
        if (!dragging) return;

        // Anggap "geser" hanya kalau kursor bergeser lebih dari 5px,
        // supaya klik biasa tidak salah dibaca sebagai drag.
        if (!moved && Math.abs(x - startPos.x) < 5 && Math.abs(y - startPos.y) < 5) return;
        moved = true;

        var w = widget.offsetWidth;
        var h = widget.offsetHeight;
        var left = clamp(x - offsetX, 8, window.innerWidth - w - 8);
        var top = clamp(y - offsetY, 8, window.innerHeight - h - 8);

        widget.style.left = left + 'px';
        widget.style.top = top + 'px';
        widget.style.right = 'auto';
        widget.style.bottom = 'auto';

        widget.classList.toggle('is-left', left < window.innerWidth / 2);
    }

    function endDrag() { dragging = false; }

    fab.addEventListener('mousedown', function (e) { startDrag(e.clientX, e.clientY); });
    document.addEventListener('mousemove', function (e) { duringDrag(e.clientX, e.clientY); });
    document.addEventListener('mouseup', endDrag);

    fab.addEventListener('touchstart', function (e) {
        var t = e.touches[0];
        startDrag(t.clientX, t.clientY);
    }, { passive: true });
    document.addEventListener('touchmove', function (e) {
        var t = e.touches[0];
        duringDrag(t.clientX, t.clientY);
    }, { passive: true });
    document.addEventListener('touchend', endDrag);

    /* --- Buka / tutup panel --- */
    function openChat() {
        widget.classList.add('is-open');
        panel.hidden = false;
        if (input) input.focus();
    }

    function closeChat() {
        widget.classList.remove('is-open');
        panel.hidden = true;
    }

    fab.addEventListener('click', function () {
        if (moved) { moved = false; return; } // klik setelah geser diabaikan
        if (widget.classList.contains('is-open')) closeChat();
        else openChat();
    });

    // Tombol lain di halaman (misal "Tanya Asisten KEP" di Q&A)
    document.querySelectorAll('[data-open-chat]').forEach(function (btn) {
        btn.addEventListener('click', openChat);
    });

    /* --- Bot berbasis kata kunci, dibatasi ke topik KEP --- */
    var rules = [
        { keywords: ['halo', 'hai', 'hallo', 'hi', 'pagi', 'siang', 'sore', 'malam', 'assalamualaikum'],
          reply: 'Halo! 👋 Saya asisten virtual KEP PNJ. Saya bisa bantu jawab pertanyaan seputar pengajuan kaji etik, biaya, syarat dokumen, dan alur proses. Ada yang bisa dibantu?' },
        { keywords: ['apa itu kep', 'apa itu komite etik', 'kep itu apa', 'kep adalah'],
          reply: 'KEP (Komite Etik Penelitian) adalah unit independen di PNJ yang menilai kelayakan etik penelitian sebelum dilaksanakan, demi melindungi hak dan kesejahteraan subjek penelitian (manusia maupun hewan).' },
        { keywords: ['biaya', 'bayar', 'tarif', 'harga', 'gratis', 'berbayar'],
          reply: 'Info biaya pengajuan kaji etik mengacu pada SK yang berlaku, rinciannya ada di halaman kategori masing-masing (Kesehatan/KEPK, Hewan/KEH, atau Sosial Humaniora/KEPSH).' },
        { keywords: ['lama', 'berapa hari', 'berapa lama', 'proses berapa', 'kapan selesai'],
          reply: 'Rata-rata proses kaji etik memakan waktu sekitar 14 hari kerja setelah dokumen dinyatakan lengkap.' },
        { keywords: ['syarat', 'dokumen', 'berkas', 'persyaratan', 'yang dibutuhkan', 'apa saja yang perlu'],
          reply: 'Persyaratan dokumen pengajuan (surat permohonan, proposal, formulir protokol, informed consent, dll) bisa dicek lengkap di halaman "Kode Etik Penelitian pada Survey Manusia" atau kategori terkait.' },
        { keywords: ['cara mengajukan', 'cara daftar', 'cara ajukan', 'gimana cara', 'bagaimana cara', 'mau ajukan'],
          reply: 'Pengajuan dilakukan lewat menu "Layanan Kaji Etik Online" di navbar, dengan melengkapi dokumen sesuai kategori penelitian Anda (Kesehatan, Hewan, atau Sosial Humaniora).' },
        { keywords: ['kepk', 'kesehatan'],
          reply: 'KEPK menangani kaji etik untuk penelitian kesehatan/klinis yang melibatkan partisipan manusia. Detailnya ada di menu Komite Etik > Penelitian Kesehatan (KEPK).' },
        { keywords: ['keh', 'hewan'],
          reply: 'KEH menangani kaji etik untuk penelitian yang menggunakan hewan coba, sesuai prinsip kesejahteraan hewan. Cek menu Komite Etik > Hewan (KEH).' },
        { keywords: ['kepsh', 'sosial', 'humaniora', 'survey', 'survei'],
          reply: 'KEPSH menangani kaji etik untuk penelitian sosial humaniora yang melibatkan manusia sebagai subjek survei/wawancara. Detailnya ada di halaman KEPSH.' },
        { keywords: ['ditolak', 'revisi', 'tidak disetujui', 'gagal'],
          reply: 'Kalau pengajuan perlu revisi, Anda akan menerima catatan perbaikan dari Komite Etik dan bisa mengajukan ulang setelah direvisi.' },
        { keywords: ['struktur organisasi', 'ketua kep', 'kepala kep', 'siapa ketua'],
          reply: 'Susunan struktur organisasi KEP PNJ bisa dilihat di menu Tentang KEP > Struktur Organisasi.' },
        { keywords: ['sertifikat', 'pelatihan tim'],
          reply: 'Sertifikat Tim KEP bisa dilihat di menu Tentang KEP > Sertifikat Tim KEP.' },
        { keywords: ['cs', 'admin', 'kontak', 'hubungi', 'nomor', 'whatsapp', 'wa '],
          reply: 'Saya asisten virtual KEP PNJ dan siap membantu pertanyaan seputar kaji etik. Untuk urusan administratif yang butuh tindak lanjut, silakan kirim email ke kep@pnj.ac.id ya 🙏' },
        { keywords: ['terima kasih', 'makasih', 'thanks', 'oke sip'],
          reply: 'Sama-sama! Kalau ada pertanyaan lain seputar kaji etik, silakan tanya lagi ya 😊' }
    ];

    var offTopicKeywords = [
        'cuaca', 'resep', 'masak', 'film', 'musik', 'lagu', 'bola', 'sepak bola',
        'presiden', 'politik', 'matematika', 'cerita', 'puisi', 'horoskop',
        'zodiak', 'jodoh', 'crypto', 'saham'
    ];

    function getReply(message) {
        var lower = message.toLowerCase().trim();

        var isOffTopic = offTopicKeywords.some(function (k) { return lower.indexOf(k) !== -1; });
        if (isOffTopic) {
            return 'Maaf, saya hanya bisa membantu pertanyaan seputar Komite Etik Penelitian (KEP) PNJ, seperti pengajuan kaji etik, biaya, syarat dokumen, dan prosedur terkait 🙏';
        }

        for (var i = 0; i < rules.length; i++) {
            var hit = rules[i].keywords.some(function (k) { return lower.indexOf(k) !== -1; });
            if (hit) return rules[i].reply;
        }

        return 'Maaf, saya belum menangkap maksud pertanyaan Anda. Saya bisa bantu seputar pengajuan kaji etik, biaya, syarat dokumen, atau alur proses KEP. Bisa diulang dengan kata lain, atau kirim email ke kep@pnj.ac.id untuk bantuan lebih lanjut 🙏';
    }

    function addBubble(text, who) {
        if (!body) return;
        var el = document.createElement('div');
        el.className = 'chat-bubble chat-bubble--' + who;
        el.textContent = text;
        body.appendChild(el);
        body.scrollTop = body.scrollHeight;
    }

    if (form && input) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var msg = input.value.trim();
            if (!msg) return;

            addBubble(msg, 'user');
            input.value = '';

            setTimeout(function () {
                addBubble(getReply(msg), 'bot');
            }, 500);
        });
    }
})();