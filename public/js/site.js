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

    /* ---------- Ana sayfa girişi (Silent Velocity) ----------
       Lastik önce yandan (diş tarafından) görünür, kendi ekseninde dönerek
       yüzünü gösterir; dev başlık arkasından yükselir, alt bilgiler belirir. */
    const hero = $('[data-hero]');
    let heroReady = false;
    let heroRot = 0;
    if (hero) {
        const stage = $('[data-hero-wheel]', hero);
        const turn = $('.hero__turn', hero);
        const img = $('.wheel img', hero);
        const start = () => {
            setTimeout(() => hero.classList.add('is-title'), RM ? 0 : 950);
            setTimeout(() => { hero.classList.add('is-done'); body.classList.add('intro-done'); }, RM ? 0 : 1900);
            tween(2300, p => {
                const t = easeOut4(Math.min(1, p * 1.15));
                turn.style.setProperty('--ry', (84 * (1 - t)).toFixed(2) + 'deg');
                turn.style.setProperty('--s', (.86 + .14 * easeOut3(p)).toFixed(4));
                heroRot = -300 * (1 - easeOut4(p));
                img.style.setProperty('--rot', heroRot.toFixed(2) + 'deg');
                stage.style.setProperty('--fs', (.15 + .85 * t).toFixed(3));
            }).then(() => { heroReady = true; onScroll(); });
        };
        const loaded = img.complete ? Promise.resolve() : new Promise(r => { img.onload = r; img.onerror = r; });
        Promise.race([
            Promise.all([loaded, document.fonts ? document.fonts.ready : null]),
            new Promise(r => setTimeout(r, 1500)),
        ]).then(start);
    } else {
        body.classList.add('intro-done');
    }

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
            // Hero: lastik sağa yuvarlanarak çıkar, başlık yavaşça kayar
            if (hero && heroReady && y < vh * 1.3) {
                const stage = $('[data-hero-wheel]', hero);
                const r = (stage.offsetWidth || 400) / 2;
                const x = Math.pow(y / vh, 1.35) * window.innerWidth * .75;
                stage.style.setProperty('--x', x.toFixed(1) + 'px');
                $('.wheel img', hero).style.setProperty('--rot', (heroRot + (x / r) * 57.2958).toFixed(2) + 'deg');
                $('[data-hero-title]', hero).style.transform = `translate3d(0, ${(y * .3).toFixed(1)}px, 0)`;
            }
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

    /* ---------- Mobil menü ---------- */
    const burger = $('[data-burger]');
    const menu = $('[data-menu]');
    if (burger && menu) {
        const toggle = open => {
            body.classList.toggle('menu-open', open);
            menu.hidden = !open;
            burger.setAttribute('aria-expanded', String(open));
            burger.setAttribute('aria-label', open ? 'Menüyü kapat' : 'Menüyü aç');
            document.documentElement.style.overflow = open ? 'hidden' : '';
        };
        burger.addEventListener('click', () => toggle(menu.hidden));
        $$('a', menu).forEach(a => a.addEventListener('click', () => toggle(false)));
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && !menu.hidden) toggle(false); });
    }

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
        links.forEach(a => { const t = $(a.getAttribute('href')); if (t) jio.observe(t); });
    }

    /* ---------- Teklif formu ---------- */
    $$('[data-quote]').forEach(form => {
        form.addEventListener('submit', e => {
            const name = form.elements.name;
            const phone = form.elements.phone;
            let ok = true;
            [name, phone].forEach(f => f.classList.remove('is-bad'));
            if (!name.value.trim()) { name.classList.add('is-bad'); ok = false; }
            if (phone.value.replace(/\D/g, '').length < 10) { phone.classList.add('is-bad'); ok = false; }
            if (!ok) {
                e.preventDefault();
                (name.classList.contains('is-bad') ? name : phone).focus();
                return;
            }
            const wa = form.dataset.wa;
            if (!wa) return; // sunucuya gönderilir (e-posta)

            e.preventDefault();
            const v = k => (form.elements[k] ? form.elements[k].value.trim() : '');
            const size = v('width') || v('ratio') || v('rim') ? `${v('width') || '?'}/${v('ratio') || '?'} R${v('rim') || '?'}` : '';
            const lines = [
                'Merhaba, lastik teklifi almak istiyorum.',
                size && `Ebat: ${size}`,
                v('season') && `Tür: ${v('season')}`,
                v('brand') && `Marka: ${v('brand')}`,
                v('qty') && `Adet: ${v('qty')}`,
                `Ad: ${v('name')}`,
                `Telefon: ${v('phone')}`,
                v('note') && `Not: ${v('note')}`,
            ].filter(Boolean);
            window.open(`https://wa.me/${wa}?text=${encodeURIComponent(lines.join('\n'))}`, '_blank', 'noopener');
        });
    });
})();
