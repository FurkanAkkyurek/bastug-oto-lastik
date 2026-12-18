/* Baştuğ Oto Lastik — etkileşimler ve animasyonlar (kütüphanesiz) */
(() => {
    'use strict';

    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => [...c.querySelectorAll(s)];
    const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const body = document.body;
    const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
    const easeOut4 = t => 1 - Math.pow(1 - t, 4);
    const easeOut3 = t => 1 - Math.pow(1 - t, 3);
    const easeInOut = t => (t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2);

    /* ---------- Kelimelere bölme ---------- */
    function split(el, make) {
        let i = 0;
        const walk = node => {
            [...node.childNodes].forEach(n => {
                if (n.nodeType === 3) {
                    const frag = document.createDocumentFragment();
                    n.textContent.split(/(\s+)/).forEach(part => {
                        if (!part) return;
                        frag.appendChild(/^\s+$/.test(part) ? document.createTextNode(' ') : make(part, i++));
                    });
                    n.replaceWith(frag);
                } else if (n.nodeType === 1 && n.tagName !== 'BR') {
                    walk(n);
                }
            });
        };
        walk(el);
    }
    const span = (cls, text, i) => {
        const s = document.createElement('span');
        if (cls) s.className = cls;
        s.textContent = text;
        if (i !== undefined) s.style.setProperty('--wi', i);
        return s;
    };
    $$('[data-split]').forEach(el => split(el, (w, i) => {
        const o = span('w', '', i);
        o.appendChild(span('', w));
        return o;
    }));
    $$('[data-blur]').forEach(el => split(el, (w, i) => span('bw', w, i)));
    const fills = $$('[data-fill]').map(el => {
        split(el, w => span('fw', w));
        return { el, words: $$('.fw', el), last: -1 };
    });

    /* ---------- Görünür olunca ---------- */
    const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (!e.isIntersecting) return;
            e.target.classList.add('is-in');
            io.unobserve(e.target);
        });
    }, { rootMargin: '0px 0px -12% 0px', threshold: .08 });
    $$('[data-reveal], [data-split], [data-blur]').forEach(el => {
        if (el.closest('[data-hero], [data-phero]')) return;
        io.observe(el);
    });

    const tween = (dur, fn) => new Promise(done => {
        if (RM) { fn(1); done(); return; }
        const t0 = performance.now();
        const step = t => {
            const p = clamp((t - t0) / dur, 0, 1);
            fn(p);
            if (p < 1) requestAnimationFrame(step); else done();
        };
        requestAnimationFrame(step);
    });

    body.classList.add('intro-done');

    /* ---------- İç sayfa girişleri ---------- */
    $$('[data-phero]').forEach(ph => {
        const t = $('[data-split]', ph);
        requestAnimationFrame(() => requestAnimationFrame(() => {
            if (t) t.classList.add('is-in');
            ph.classList.add('is-done');
        }));
    });

    /* ---------- Kaydırma ---------- */
    const nav = $('[data-nav]');
    const fab = $('.fab');
    const jump = $('[data-jump]');
    const drive = $('[data-drive]');
    const driveImg = drive && $('.drive__img', drive);
    const pheroImg = $('[data-phero] .phero__media img');
    const parallax = $$('[data-parallax]').map(el => ({ el, img: $('img', el) }));
    let lastY = window.scrollY;
    let ticking = false;

    function onScroll() {
        const y = window.scrollY;
        const vh = window.innerHeight;

        if (nav) {
            nav.classList.toggle('is-scrolled', y > 40);
            nav.classList.toggle('is-hidden', y > lastY && y > vh * .9 && !body.classList.contains('menu-open'));
        }
        if (fab) fab.classList.toggle('is-visible', y > vh * .55);
        if (jump) {
            const on = y > vh * .5;
            jump.classList.toggle('is-visible', on);
            body.classList.toggle('has-jump', on);
        }

        if (!RM) {
            // Avelon: fotoğraf yaklaşarak oturur
            if (driveImg) {
                const r = drive.getBoundingClientRect();
                if (r.top < vh && r.bottom > 0) {
                    const p = clamp(1 - r.top / vh, 0, 1);
                    driveImg.style.setProperty('--z', (1.22 - .22 * p).toFixed(4));
                }
            }
            if (pheroImg && y < vh * 1.2) pheroImg.style.setProperty('--py', (y * .25).toFixed(1) + 'px');
            parallax.forEach(({ el, img }) => {
                const r = el.getBoundingClientRect();
                if (r.bottom < 0 || r.top > vh) return;
                const p = clamp((vh - r.top) / (vh + r.height), 0, 1);
                img.style.setProperty('--py', (-14 + p * 14).toFixed(2) + '%');
            });
        }

        fills.forEach(f => {
            const r = f.el.getBoundingClientRect();
            const p = clamp((vh * .88 - r.top) / (r.height + vh * .38), 0, 1);
            const n = Math.round(p * f.words.length);
            if (n === f.last) return;
            f.words.forEach((w, i) => w.classList.toggle('on', i < n));
            f.last = n;
        });

        lastY = y;
        ticking = false;
    }
    window.addEventListener('scroll', () => {
        if (!ticking) { requestAnimationFrame(onScroll); ticking = true; }
    }, { passive: true });
    window.addEventListener('resize', onScroll);
    onScroll();

    /* ---------- Lastik seçici (Avelon fleet) ----------
       Yeni fotoğraf perde gibi açılır ve yakınlaşarak oturur. */
    const picker = $('[data-picker]');
    if (picker) {
        const slides = $$('[data-picker-slide]', picker);
        const infos = $$('[data-picker-info]', picker);
        const tabs = $$('[data-picker-tab]', picker);
        let cur = 0;
        let busy = false;
        let auto;

        const go = (to, dir) => {
            const n = slides.length;
            to = (to + n) % n;
            if (busy || to === cur) return;
            busy = true;
            dir = dir || (to > cur ? 1 : -1);
            const from = slides[cur];
            const next = slides[to];
            const im = $('img', next);
            const old = $('img', from);
            infos[cur].hidden = true;
            infos[to].hidden = false;
            tabs.forEach((t, i) => t.setAttribute('aria-selected', String(i === to)));
            next.classList.add('is-in');
            tween(1100, p => {
                const e = easeInOut(p);
                const c = ((1 - e) * 100).toFixed(2);
                next.style.clipPath = dir > 0 ? `inset(0 0 0 ${c}%)` : `inset(0 ${c}% 0 0)`;
                im.style.transform = `scale(${(1.18 - .18 * easeOut3(p)).toFixed(4)})`;
                old.style.transform = `translateX(${(-dir * 12 * e).toFixed(2)}%) scale(1.04)`;
            }).then(() => {
                from.classList.remove('is-on');
                old.style.transform = '';
                next.classList.remove('is-in');
                next.classList.add('is-on');
                next.style.clipPath = '';
                cur = to;
                busy = false;
            });
        };
        const stop = () => clearInterval(auto);
        $('[data-picker-prev]', picker).addEventListener('click', () => { stop(); go(cur - 1, -1); });
        $('[data-picker-next]', picker).addEventListener('click', () => { stop(); go(cur + 1, 1); });
        tabs.forEach(t => t.addEventListener('click', () => { stop(); go(+t.dataset.pickerTab); }));

        let sx = null;
        const stage = $('.picker__stage', picker);
        stage.addEventListener('touchstart', e => { sx = e.touches[0].clientX; }, { passive: true });
        stage.addEventListener('touchend', e => {
            if (sx === null) return;
            const dx = e.changedTouches[0].clientX - sx;
            if (Math.abs(dx) > 40) { stop(); go(cur + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1); }
            sx = null;
        });
        if (!RM) {
            new IntersectionObserver(([e]) => {
                stop();
                if (e.isIntersecting) auto = setInterval(() => go(cur + 1, 1), 5500);
            }, { threshold: .35 }).observe(picker);
            picker.addEventListener('pointerenter', stop);
        }
    }

    /* ---------- Ebat okuma ---------- */
    const sizes = $('[data-sizes]');
    if (sizes) {
        const parts = $$('[data-size-part]', sizes);
        const infos = $$('[data-size-info]', sizes);
        const pick = i => {
            parts.forEach((p, k) => p.setAttribute('aria-selected', String(k === i)));
            infos.forEach((p, k) => { p.hidden = k !== i; });
        };
        parts.forEach((p, i) => {
            p.addEventListener('click', () => pick(i));
            p.addEventListener('mouseenter', () => pick(i));
        });
    }

    /* ---------- Marka filtresi ---------- */
    const filter = $('[data-filter]');
    if (filter) {
        const btns = $$('[data-filter-btn]', filter);
        const cards = $$('[data-tier]', filter);
        btns.forEach(b => b.addEventListener('click', () => {
            const k = b.dataset.filterBtn;
            btns.forEach(x => x.classList.toggle('is-on', x === b));
            cards.forEach((c, i) => {
                const show = k === 'all' || c.dataset.tier === k;
                c.classList.toggle('is-out', !show);
                c.classList.add('is-in');
                if (show && !RM) {
                    c.animate([{ opacity: 0, transform: 'translateY(20px)' }, { opacity: 1, transform: 'none' }],
                        { duration: 600, delay: (i % 8) * 35, easing: 'cubic-bezier(.16,1,.3,1)', fill: 'backwards' });
                }
            });
        }));
    }

    /* ---------- Atlama hapı (lastikler sayfası) ---------- */
    if (jump) {
        const links = $$('a', jump);
        const jio = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (!e.isIntersecting) return;
                links.forEach(a => a.classList.toggle('is-on', a.getAttribute('href') === '#' + e.target.id));
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        links.forEach(a => { const t = document.getElementById(a.getAttribute('href').slice(1)); if (t) jio.observe(t); });
    }

    /* =========================================================
       v6 etkileşimleri
       ========================================================= */
    const FINE = matchMedia('(hover: hover) and (pointer: fine)').matches;
    const html = document.documentElement;

    /* ---------- Sayfa geçişi perdesi ---------- */
    const curtain = $('[data-curtain]');
    const reveal = () => {
        body.classList.remove('is-leaving');
        body.classList.add('is-loaded');
        setTimeout(() => nav && nav.classList.add('is-ready'), RM ? 0 : 350);
    };
    if (document.readyState === 'complete') reveal(); else window.addEventListener('load', reveal);
    setTimeout(reveal, 2500); // yavaş görsellerde perde sonsuza kadar beklemesin
    window.addEventListener('pageshow', e => { if (e.persisted) reveal(); });
    if (curtain && !RM) {
        document.addEventListener('click', e => {
            const a = e.target.closest('a');
            if (!a || e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            if (a.target && a.target !== '_self') return;
            if (a.hasAttribute('download')) return;
            const url = new URL(a.href, location.href);
            if (url.origin !== location.origin || !/^https?:$/.test(url.protocol)) return;
            if (url.pathname === location.pathname && url.search === location.search) return; // aynı sayfa / çapa
            e.preventDefault();
            body.classList.add('is-leaving');
            setTimeout(() => { location.href = a.href; }, 560);
        });
    }

    /* ---------- Kaydırma çubuğu, alt çubuk, alt bilgi ---------- */
    const bar = $('[data-progress]');
    const dock = $('.dock');
    const fwheel = $('[data-footer-wheel]');
    const onScroll2 = () => {
        const y = window.scrollY;
        const max = document.documentElement.scrollHeight - innerHeight;
        if (bar) bar.style.setProperty('--p', max > 0 ? (y / max).toFixed(4) : 0);
        if (dock) dock.classList.toggle('is-visible', y > innerHeight * .4);
        if (fwheel && !RM) fwheel.style.setProperty('--rot', (y * .35).toFixed(1) + 'deg');
    };
    window.addEventListener('scroll', onScroll2, { passive: true });
    onScroll2();

    const footer = $('[data-footer]');
    const fitFooter = () => {
        if (!footer) return;
        const ok = innerWidth > 900 && footer.offsetHeight < innerHeight - 20 && !RM;
        body.classList.toggle('has-reveal-footer', ok);
    };
    fitFooter();
    window.addEventListener('resize', fitFooter);
    const fbrand = $('[data-footer-brand]');
    if (fbrand) io.observe(fbrand);
    const totop = $('[data-totop]');
    if (totop) totop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: RM ? 'auto' : 'smooth' }));

    /* ---------- Menü: hover balonu ---------- */
    const pill = $('[data-navpill]');
    if (pill) {
        const blob = $('[data-navblob]', pill);
        const links = $$('a', pill);
        links.forEach((a, i) => a.style.setProperty('--k', i));
        const move = a => {
            links.forEach(l => l.classList.toggle('is-hot', l === a));
            if (!a) { blob.style.opacity = 0; return; }
            blob.style.opacity = 1;
            blob.style.width = a.offsetWidth + 'px';
            blob.style.transform = `translateX(${a.offsetLeft}px)`;
        };
        links.forEach(a => {
            a.addEventListener('pointerenter', () => move(a));
            a.addEventListener('focus', () => move(a));
        });
        pill.addEventListener('pointerleave', () => move(null));
    }

    /* ---------- Mobil menü ---------- */
    const burger = $('[data-burger]');
    const menu = $('[data-menu]');
    if (burger && menu) {
        let t;
        const toggle = open => {
            clearTimeout(t);
            body.classList.toggle('menu-open', open);
            burger.setAttribute('aria-expanded', String(open));
            burger.setAttribute('aria-label', open ? 'Menüyü kapat' : 'Menüyü aç');
            html.style.overflow = open ? 'hidden' : '';
            if (open) {
                menu.hidden = false;
                requestAnimationFrame(() => requestAnimationFrame(() => menu.classList.add('is-open')));
            } else {
                menu.classList.remove('is-open');
                t = setTimeout(() => { menu.hidden = true; }, RM ? 0 : 650);
            }
        };
        burger.addEventListener('click', () => toggle(!body.classList.contains('menu-open')));
        $$('a', menu).forEach(a => a.addEventListener('click', () => toggle(false)));
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && body.classList.contains('menu-open')) toggle(false); });
    }

    /* ---------- Açık / kapalı (İstanbul saati) ---------- */
    const DAYS = ['', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi', 'Pazar'];
    const istNow = () => {
        const p = Object.fromEntries(new Intl.DateTimeFormat('en-GB', { timeZone: 'Europe/Istanbul', weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' })
            .formatToParts(new Date()).map(x => [x.type, x.value]));
        const wd = { Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6, Sun: 7 }[p.weekday];
        return { wd, min: +p.hour * 60 + +p.minute };
    };
    const toMin = s => { const [h, m] = s.split(':'); return +h * 60 + +m; };
    const statusText = hours => {
        const { wd, min } = istNow();
        const today = hours.find(h => h.d.includes(wd) && h.f);
        if (today && min >= toMin(today.f) && min < toMin(today.t)) {
            const left = toMin(today.t) - min;
            return [true, left <= 60 ? `Açık · ${left} dk sonra kapanıyor` : `Şu an açık · ${today.t}'a kadar`];
        }
        if (today && min < toMin(today.f)) return [false, `Kapalı · bugün ${today.f}'de açılıyor`];
        for (let k = 1; k <= 7; k++) {
            const d = ((wd - 1 + k) % 7) + 1;
            const h = hours.find(x => x.d.includes(d) && x.f);
            if (h) return [false, `Kapalı · ${k === 1 ? 'yarın' : DAYS[d]} ${h.f}'de açılıyor`];
        }
        return [false, 'Kapalı'];
    };
    const paintStatus = () => $$('[data-status]').forEach(el => {
        try {
            const [open, text] = statusText(JSON.parse(el.dataset.status));
            el.classList.toggle('is-open', open);
            el.classList.toggle('is-closed', !open);
            $('[data-status-text]', el).textContent = text;
        } catch (e) { /* saat bilgisi okunamazsa sabit metin kalır */ }
    });
    paintStatus();
    setInterval(paintStatus, 60000);

    /* ---------- Özel imleç ---------- */
    const cur = $('.cursor');
    if (cur && FINE && !RM) {
        html.classList.add('has-cursor');
        const dot = $('.cursor__dot', cur), ring = $('.cursor__ring', cur), lab = $('[data-cursor-label]', cur);
        let x = -100, y = -100, rx = -100, ry = -100;
        document.addEventListener('pointermove', e => {
            if (e.pointerType !== 'mouse') return;
            x = e.clientX; y = e.clientY;
            dot.style.setProperty('--x', x + 'px'); dot.style.setProperty('--y', y + 'px');
            const t = e.target;
            const labelEl = t.closest && t.closest('[data-cursor]');
            const link = t.closest && t.closest('a, button, select, summary, label, [role="tab"]');
            cur.classList.toggle('is-label', !!labelEl && !link);
            if (labelEl) lab.textContent = labelEl.dataset.cursor;
            cur.classList.toggle('is-link', !!link);
            cur.classList.toggle('on-dark', !!(t.closest && t.closest('.dark, .footer, .camp__card, .menu, .drive, .finder__size')));
            cur.classList.remove('is-hidden');
        }, { passive: true });
        document.addEventListener('pointerdown', () => cur.classList.add('is-down'));
        document.addEventListener('pointerup', () => cur.classList.remove('is-down'));
        document.documentElement.addEventListener('pointerleave', () => cur.classList.add('is-hidden'));
        $$('input, textarea, iframe').forEach(el => {
            el.addEventListener('pointerenter', () => cur.classList.add('is-hidden'));
            el.addEventListener('pointerleave', () => cur.classList.remove('is-hidden'));
        });
        const follow = () => {
            rx += (x - rx) * .18; ry += (y - ry) * .18;
            ring.style.setProperty('--rx', rx.toFixed(1) + 'px'); ring.style.setProperty('--ry', ry.toFixed(1) + 'px');
            requestAnimationFrame(follow);
        };
        follow();
    }

    /* ---------- Mıknatıslı düğmeler ve 3D eğim ---------- */
    if (FINE && !RM) {
        $$('[data-magnetic]').forEach(el => {
            const k = parseFloat(el.dataset.magnetic) || .25;
            el.addEventListener('pointermove', e => {
                const r = el.getBoundingClientRect();
                const dx = e.clientX - (r.left + r.width / 2), dy = e.clientY - (r.top + r.height / 2);
                el.style.transform = `translate(${(dx * k).toFixed(1)}px, ${(dy * k).toFixed(1)}px)`;
            });
            el.addEventListener('pointerleave', () => {
                el.style.transition = 'transform .7s cubic-bezier(.16,1,.3,1)';
                el.style.transform = '';
                setTimeout(() => { el.style.transition = ''; }, 700);
            });
        });
        $$('[data-tilt]').forEach(el => {
            const max = parseFloat(el.dataset.tilt) || 8;
            el.addEventListener('pointermove', e => {
                const r = el.getBoundingClientRect();
                const px = (e.clientX - r.left) / r.width - .5, py = (e.clientY - r.top) / r.height - .5;
                el.classList.add('is-tilting');
                el.style.transform = `perspective(900px) rotateX(${(-py * max).toFixed(2)}deg) rotateY(${(px * max).toFixed(2)}deg)`;
            });
            el.addEventListener('pointerleave', () => { el.classList.remove('is-tilting'); el.style.transform = ''; });
        });
    }

    /* ---------- Sayaçlar ---------- */
    const cio = new IntersectionObserver(entries => entries.forEach(e => {
        if (!e.isIntersecting) return;
        cio.unobserve(e.target);
        const el = e.target, raw = el.dataset.countup, comma = raw.includes(',');
        const end = parseFloat(raw.replace(',', '.'));
        if (isNaN(end)) return;
        const dec = comma ? raw.split(',')[1].length : 0;
        tween(1600, p => { el.textContent = (end * easeOut4(p)).toFixed(dec).replace('.', ','); });
    }), { threshold: .6 });
    $$('[data-countup]').forEach(el => cio.observe(el));

    /* ---------- Kampanya geri sayımı ---------- */
    $$('[data-countdown]').forEach(el => {
        const now = new Date();
        const y = now.getFullYear();
        const [mm, dd] = el.dataset.countdown.split('-').map(Number);
        const inSeason = now.getMonth() >= 11 || now < new Date(y, mm - 1, dd);
        let target, label;
        if (inSeason) {
            target = new Date(now.getMonth() >= 11 ? y + 1 : y, mm - 1, dd);
            label = 'gün · dönem sonuna';
        } else {
            target = new Date(y, 11, 1);
            label = 'gün · dönem başlangıcına';
        }
        const days = Math.max(0, Math.ceil((target - now) / 864e5));
        $('[data-count-label]', el).textContent = label;
        const n = $('[data-count-days]', el);
        const run = () => tween(1400, p => { n.textContent = Math.round(days * easeOut3(p)); });
        new IntersectionObserver(([e], o) => { if (e.isIntersecting) { o.disconnect(); run(); } }, { threshold: .5 }).observe(el);
    });

    /* ---------- Lastik bulucu ---------- */
    const finder = $('[data-finder]');
    if (finder) {
        const cars = JSON.parse(finder.dataset.cars || '{}');
        const f = k => $(`[data-f="${k}"]`, finder);
        const code = $$('[data-finder-code] span', finder);
        const tireBox = $('[data-finder-tire]', finder);
        const img = $('[data-finder-img]', finder);
        const sizeOut = $('[data-finder-size]', finder);
        const seasonOut = $('[data-finder-season]', finder);
        const go = $('[data-finder-go]', finder);
        const waBtn = $('[data-finder-wa]', finder);
        const chips = $('[data-finder-chips]', finder);
        const SEASON = { yaz: ['yaz lastiği', 'Yaz Lastiği', 'urun-yaz'], kis: ['kış lastiği', 'Kış Lastiği', 'urun-kis'], '4m': ['4 mevsim lastik', '4 Mevsim Lastik', 'urun-4m'] };
        let season = 'yaz';

        const update = changed => {
            const vals = [f('w').value, f('r').value, f('j').value];
            code.forEach((s, i) => {
                if (s.textContent !== vals[i]) {
                    s.textContent = vals[i];
                    if (!RM) { s.classList.remove('is-bump'); void s.offsetWidth; s.classList.add('is-bump'); }
                }
            });
            const size = `${vals[0]}/${vals[1]} R${vals[2]}`;
            sizeOut.textContent = size;
            seasonOut.textContent = SEASON[season][0];
            const q = new URLSearchParams({ ebat: size, tur: SEASON[season][1] });
            go.href = `${finder.dataset.contact}?${q}#teklif`;
            if (waBtn && finder.dataset.wa) {
                waBtn.href = `https://wa.me/${finder.dataset.wa}?text=${encodeURIComponent(`Merhaba, ${size} ${SEASON[season][0]} için fiyat ve stok bilgisi alabilir miyim?`)}`;
            }
            if (changed && !RM) tireBox.style.setProperty('--ry', (Math.random() * 30 - 15).toFixed(1) + 'deg');
        };
        ['w', 'r', 'j'].forEach(k => f(k).addEventListener('change', () => update(true)));

        $$('[data-f-season]', finder).forEach(b => b.addEventListener('click', () => {
            season = b.dataset.fSeason;
            $$('[data-f-season]', finder).forEach(x => x.classList.toggle('is-on', x === b));
            const src = img.getAttribute('src').replace(/urun-[a-z0-9]+/, SEASON[season][2]);
            img.setAttribute('src', src);
            if (!RM) { tireBox.classList.remove('is-swap'); void tireBox.offsetWidth; tireBox.classList.add('is-swap'); }
            update();
        }));

        const tabs = $$('[role="tab"][data-finder-tab]', finder);
        const show = k => {
            tabs.forEach(t => t.setAttribute('aria-selected', String(t.dataset.finderTab === k)));
            $$('[data-finder-pane]', finder).forEach(p => { p.hidden = p.dataset.finderPane !== k; });
        };
        $$('[data-finder-tab]', finder).forEach(t => t.addEventListener('click', () => show(t.dataset.finderTab)));

        const setSize = txt => {
            const m = txt.match(/(\d{3})\/(\d{2}) R(\d{2})/);
            if (!m) return;
            [['w', m[1]], ['r', m[2]], ['j', m[3]]].forEach(([k, v]) => {
                const s = f(k);
                if (![...s.options].some(o => o.value === v)) s.add(new Option(v, v));
                s.value = v;
            });
            update(true);
        };
        f('make').addEventListener('change', () => {
            const mk = f('make').value;
            const sel = f('model');
            sel.innerHTML = '';
            chips.innerHTML = '';
            if (!mk) { sel.add(new Option('Önce marka', '')); sel.disabled = true; return; }
            sel.add(new Option('Model seçin', ''));
            Object.keys(cars[mk] || {}).forEach(m => sel.add(new Option(m, m)));
            sel.disabled = false;
        });
        f('model').addEventListener('change', () => {
            const list = (cars[f('make').value] || {})[f('model').value] || [];
            chips.innerHTML = '';
            list.forEach((s, i) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.textContent = s;
                b.addEventListener('click', () => {
                    $$('button', chips).forEach(x => x.classList.toggle('is-on', x === b));
                    setSize(s);
                });
                chips.appendChild(b);
                if (!i) { b.classList.add('is-on'); setSize(s); }
            });
        });

        if (FINE && !RM) {
            const vis = $('.finder__visual', finder);
            vis.addEventListener('pointermove', e => {
                const r = vis.getBoundingClientRect();
                tireBox.style.setProperty('--ry', (((e.clientX - r.left) / r.width - .5) * 40).toFixed(1) + 'deg');
                tireBox.style.setProperty('--rx', (-((e.clientY - r.top) / r.height - .5) * 24).toFixed(1) + 'deg');
            });
            vis.addEventListener('pointerleave', () => { tireBox.style.setProperty('--ry', '0deg'); tireBox.style.setProperty('--rx', '0deg'); });
        }
        update();
    }

    /* ---------- Süreç: yatay kaydırma ---------- */
    const hs = $('[data-hscroll]');
    if (hs) {
        const track = $('[data-hscroll-track]', hs);
        const hbar = $('[data-hscroll-bar]', hs);
        const steps = $$('.pstep', hs);
        const run = () => {
            if (innerWidth <= 900 || RM) { track.style.removeProperty('--tx'); return; }
            const r = hs.getBoundingClientRect();
            const total = hs.offsetHeight - innerHeight;
            const p = clamp(-r.top / total, 0, 1);
            const dist = Math.max(0, track.scrollWidth - innerWidth);
            track.style.setProperty('--tx', (-dist * p).toFixed(1) + 'px');
            if (hbar) hbar.style.setProperty('--p', p.toFixed(4));
            steps.forEach(s => {
                const b = s.getBoundingClientRect();
                s.style.setProperty('--sp', clamp(1 - Math.abs(b.left + b.width / 2 - innerWidth / 2) / innerWidth, 0, 1).toFixed(3));
            });
        };
        window.addEventListener('scroll', () => requestAnimationFrame(run), { passive: true });
        window.addEventListener('resize', run);
        run();
    }

    /* ---------- Ürün rafı ---------- */
    $$('[data-prods]').forEach(sec => {
        const rail = $('[data-rail]', sec);
        const cards = $$('.prod', rail);
        $$('[data-prods-filter]', sec).forEach(b => b.addEventListener('click', () => {
            const k = b.dataset.prodsFilter;
            $$('[data-prods-filter]', sec).forEach(x => x.classList.toggle('is-on', x === b));
            cards.forEach((c, i) => {
                const show = k === 'all' || c.dataset.season === k;
                c.classList.toggle('is-out', !show);
                if (show && !RM) c.animate([{ opacity: 0, transform: 'translateY(24px) scale(.96)' }, { opacity: 1, transform: 'none' }], { duration: 600, delay: i * 40, easing: 'cubic-bezier(.16,1,.3,1)', fill: 'backwards' });
            });
            rail.scrollTo({ left: 0, behavior: 'smooth' });
        }));
        const step = () => (cards.find(c => !c.classList.contains('is-out')) || cards[0]).offsetWidth + 16;
        const prev = $('[data-rail-prev]', sec), next = $('[data-rail-next]', sec);
        if (prev) prev.addEventListener('click', () => rail.scrollBy({ left: -step(), behavior: 'smooth' }));
        if (next) next.addEventListener('click', () => rail.scrollBy({ left: step(), behavior: 'smooth' }));
        // fareyle sürükleme
        let sx = 0, sl = 0, down = false, moved = false;
        rail.addEventListener('pointerdown', e => {
            if (e.pointerType !== 'mouse') return;
            down = true; moved = false; sx = e.clientX; sl = rail.scrollLeft;
        });
        window.addEventListener('pointermove', e => {
            if (!down) return;
            const dx = e.clientX - sx;
            if (Math.abs(dx) > 5) { moved = true; rail.classList.add('is-drag'); }
            rail.scrollLeft = sl - dx;
        });
        window.addEventListener('pointerup', () => {
            if (!down) return;
            down = false;
            setTimeout(() => rail.classList.remove('is-drag'), 0);
        });
        rail.addEventListener('click', e => { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
    });

    /* ---------- Teklif formu ---------- */
    $$('[data-quote]').forEach(form => {
        const el = n => form.elements[n];
        const unknown = $('[data-unknown]', form);
        const sizeBlock = $('[data-size-block]', form);
        const carBlock = $('[data-car-block]', form);
        const stepsEl = $$('.qform__steps span', form);

        // URL'den ön doldurma (statik önizlemede de çalışsın)
        const qs = new URLSearchParams(location.search);
        const setSel = (name, v) => {
            const s = el(name);
            if (!s || !v) return;
            if (s.tagName === 'SELECT') {
                const o = [...s.options].find(x => x.value === v || x.text === v);
                if (o) s.value = o.value;
            } else if (!s.value) s.value = v;
        };
        const em = (qs.get('ebat') || '').match(/(\d{3})\s*\/\s*(\d{2})\s*R?\s*(\d{2})/i);
        if (em) { setSel('width', em[1]); setSel('ratio', em[2]); setSel('rim', em[3]); }
        setSel('season', qs.get('tur'));
        setSel('brand', qs.get('marka'));
        setSel('model', qs.get('model'));
        if (qs.get('not') && el('note') && !el('note').value) el('note').value = qs.get('not') + ' için bilgi almak istiyorum.';
        if (['tur', 'marka', 'model', 'not'].some(k => qs.get(k))) { const d = $('.qform__more', form); if (d) d.open = true; }

        const syncUnknown = () => {
            const on = unknown && unknown.checked;
            if (sizeBlock) sizeBlock.hidden = on;
            if (carBlock) carBlock.hidden = !on;
        };
        if (unknown) unknown.addEventListener('change', () => { syncUnknown(); if (unknown.checked) el('car').focus(); });
        syncUnknown();

        const paintSteps = () => {
            const s2 = el('name').value.trim() || el('phone').value.trim();
            const s3 = el('name').value.trim() && el('phone').value.replace(/\D/g, '').length >= 10;
            stepsEl.forEach((s, i) => s.classList.toggle('is-on', i === 0 || (i === 1 && s2) || (i === 2 && s3)));
        };
        form.addEventListener('input', paintSteps);
        paintSteps();

        const check = () => {
            const bad = [];
            [el('name'), el('phone'), el('car')].forEach(f => f && f.classList.remove('is-bad'));
            if (!el('name').value.trim()) bad.push(el('name'));
            if (el('phone').value.replace(/\D/g, '').length < 10) bad.push(el('phone'));
            if (unknown && unknown.checked && !el('car').value.trim()) bad.push(el('car'));
            bad.forEach(f => f.classList.add('is-bad'));
            return bad;
        };
        const kv = el('kvkk');
        form.addEventListener('submit', e => {
            const bad = check();
            const kvBad = kv && !kv.checked;
            if (kv) kv.closest('label').classList.toggle('is-bad', kvBad);
            if (bad.length || kvBad) {
                e.preventDefault();
                (bad[0] || kv).focus();
                form.classList.add('is-invalid');
            }
        });

        const waBtn = $('[data-wa-send]', form);
        if (waBtn) waBtn.addEventListener('click', () => {
            const bad = check();
            if (bad.length) { bad[0].focus(); return; }
            const v = k => (el(k) ? el(k).value.trim() : '');
            const lines = [
                'Merhaba, lastik teklifi almak istiyorum.',
                unknown && unknown.checked ? `Ebadımı bilmiyorum. Araç: ${v('car')}` : `Ebat: ${v('width')}/${v('ratio')} R${v('rim')}`,
                v('season') && `Tür: ${v('season')}`,
                v('brand') && `Marka: ${v('brand')}`,
                v('model') && `Model: ${v('model')}`,
                v('qty') && `Adet: ${v('qty')}`,
                `Ad: ${v('name')}`,
                `Telefon: ${v('phone')}`,
                v('note') && `Not: ${v('note')}`,
            ].filter(Boolean);
            window.open(`https://wa.me/${form.dataset.wa}?text=${encodeURIComponent(lines.join('\n'))}`, '_blank', 'noopener');
        });
    });
})();

/* ===== v7 — revize etkileşimleri ===== */
(() => {
    'use strict';
    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => [...c.querySelectorAll(s)];
    const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Lastik bulucu: mevsim değişince gerçek ürün görseli
    const finder = $('[data-finder]');
    if (finder) {
        const img = $('[data-finder-img]', finder);
        const model = $('[data-finder-model]', finder);
        $$('[data-f-season]', finder).forEach(b => b.addEventListener('click', () => {
            if (b.dataset.img && img) img.src = b.dataset.img;
            if (model && b.dataset.model) model.textContent = b.dataset.model;
        }));
    }

    // Süreç son kartı: ebadı yaz → WhatsApp / form
    const quick = $('[data-quick]');
    if (quick) {
        const inp = $('[data-quick-size]', quick);
        const wa = $('[data-quick-wa]', quick);
        const form = $('[data-quick-form]', quick);
        const waBase = wa.href.split('?')[0];
        const sync = () => {
            const v = inp.value.trim().toUpperCase();
            const txt = v ? `Merhaba, ${v} ebadında lastik fiyatı ve stok bilgisi alabilir miyim?` : 'Merhaba, lastik fiyatı sormak istiyorum.';
            wa.href = `${waBase}?text=${encodeURIComponent(txt)}`;
            form.href = `${form.dataset.base}${v ? '?ebat=' + encodeURIComponent(v) : ''}#teklif`;
            $$('[data-quick-chip]', quick).forEach(c => c.classList.toggle('is-on', c.textContent === v));
        };
        inp.addEventListener('input', sync);
        $$('[data-quick-chip]', quick).forEach(c => c.addEventListener('click', () => { inp.value = c.textContent; sync(); }));
        ['pointerdown', 'mousedown', 'touchstart', 'wheel'].forEach(ev => quick.addEventListener(ev, e => e.stopPropagation(), { passive: true }));
        sync();
    }

    // Neden kartları: imleci izleyen ışık
    $$('[data-spot]').forEach(card => card.addEventListener('pointermove', e => {
        const r = card.getBoundingClientRect();
        card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        card.style.setProperty('--my', (e.clientY - r.top) + 'px');
    }));

    // Fotoğraf perde açılışı
    // (kırpılmış öğe görünmez sayıldığı için kapsayıcısı izlenir)
    const cio = new IntersectionObserver(es => es.forEach(e => {
        if (!e.isIntersecting) return;
        $$('[data-clip]', e.target).forEach(el => el.classList.add('is-in'));
        cio.unobserve(e.target);
    }), { threshold: .15 });
    [...new Set($$('[data-clip]').map(el => el.parentElement))].forEach(el => cio.observe(el));

    // Hakkımızda: dev yıl yazısı kayar
    const about = $('[data-about]');
    const year = $('[data-about-year]');
    const qfab = $('[data-fab]');
    const onScroll = () => {
        if (about && year && !RM) {
            const r = about.getBoundingClientRect();
            if (r.bottom > 0 && r.top < innerHeight) year.style.setProperty('--yx', ((r.top / innerHeight) * -18).toFixed(2) + 'vw');
        }
        if (qfab) qfab.classList.toggle('is-scrolled', scrollY > innerHeight * .8);
    };
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    const top = $('.qfab [data-totop]');
    if (top) top.addEventListener('click', e => e.preventDefault());
})();
