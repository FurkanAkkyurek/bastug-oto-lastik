/* Baştuğ Oto Lastik — 3D lastik sahnesi (Three.js r128)
   Roadster 3D'den uyarlama: sabitlenen bölümde, kaydırdıkça lastik
   yandan → çapraz → diş deseni görünümüne döner; metinler ve kartlar değişir. */
(() => {
    'use strict';

    const section = document.querySelector('[data-r3d]');
    if (!section) return;
    const canvas = section.querySelector('[data-r3d-canvas]');
    const stages = [...section.querySelectorAll('[data-r3d-stage]')];
    const dots = [...section.querySelectorAll('[data-r3d-dot]')];
    const outline = section.querySelector('.r3d__outline');
    const RM = matchMedia('(prefers-reduced-motion: reduce)').matches;

    const fallback = () => {
        section.classList.add('r3d--static', 'is-title');
        stages.forEach(s => s.classList.add('is-on'));
    };
    let gl = null;
    try { gl = canvas.getContext('webgl2') || canvas.getContext('webgl'); } catch (e) { gl = null; }
    if (RM || !window.THREE || !gl) { fallback(); return; }

    const T = window.THREE;
    const TAU = Math.PI * 2;
    const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
    const smooth = (a, b, x) => { const t = clamp((x - a) / (b - a), 0, 1); return t * t * (3 - 2 * t); };
    const lerp = (a, b, t) => a + (b - a) * t;

    /* ---------- Sahne ---------- */
    const renderer = new T.WebGLRenderer({ canvas, context: gl, antialias: true, alpha: true });
    const SMALL = window.innerWidth < 900;
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, SMALL ? 1.3 : 1.75));
    renderer.outputEncoding = T.sRGBEncoding;
    renderer.toneMapping = T.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.05;
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = T.PCFSoftShadowMap;

    const scene = new T.Scene();
    const camera = new T.PerspectiveCamera(30, 1, .1, 60);
    camera.position.set(0, .35, 6.2);
    camera.lookAt(0, -.05, 0);

    // Stüdyo yansıması: tuval üzerine çizilmiş yumuşak ışık kutuları
    const envCanvas = document.createElement('canvas');
    envCanvas.width = 1024; envCanvas.height = 512;
    {
        const c = envCanvas.getContext('2d');
        const g = c.createLinearGradient(0, 0, 0, 512);
        g.addColorStop(0, '#2a2a2e'); g.addColorStop(.5, '#121214'); g.addColorStop(1, '#050506');
        c.fillStyle = g; c.fillRect(0, 0, 1024, 512);
        const box = (x, y, w, h, a) => {
            const r = c.createRadialGradient(x + w / 2, y + h / 2, 0, x + w / 2, y + h / 2, Math.max(w, h) / 1.4);
            r.addColorStop(0, `rgba(255,255,255,${a})`); r.addColorStop(1, 'rgba(255,255,255,0)');
            c.fillStyle = r; c.fillRect(x - w, y - h, w * 3, h * 3);
            c.fillStyle = `rgba(255,255,255,${a * .9})`; c.fillRect(x, y, w, h);
        };
        box(430, 30, 170, 60, 1);       // tepe ışığı
        box(80, 150, 90, 160, .65);     // sol yan
        box(860, 170, 80, 140, .55);    // sağ yan
        box(0, 440, 1024, 20, .08);     // zemin yansıması
    }
    const envTex = new T.CanvasTexture(envCanvas);
    envTex.mapping = T.EquirectangularReflectionMapping;
    envTex.encoding = T.sRGBEncoding;
    const pmrem = new T.PMREMGenerator(renderer);
    scene.environment = pmrem.fromEquirectangular(envTex).texture;
    envTex.dispose();

    scene.add(new T.AmbientLight(0xffffff, .12));
    const spot = new T.SpotLight(0xffffff, 3.2, 30, .42, .75, 1.2);
    spot.position.set(.4, 7, 3.2);
    spot.target.position.set(0, -1, 0);
    spot.castShadow = true;
    spot.shadow.mapSize.set(SMALL ? 512 : 1024, SMALL ? 512 : 1024);
    spot.shadow.bias = -.0005;
    scene.add(spot, spot.target);
    const rim = new T.DirectionalLight(0xbfd6ff, .9);
    rim.position.set(-5, 2, -4);
    scene.add(rim);
    const redGlow = new T.PointLight(0xff2030, .5, 2.6, 2);
    scene.add(redGlow);

    // Zemin + ışık havuzu
    const floorTex = (() => {
        const c = document.createElement('canvas'); c.width = c.height = 512;
        const x = c.getContext('2d');
        const r = x.createRadialGradient(256, 256, 0, 256, 256, 256);
        r.addColorStop(0, 'rgba(255,255,255,.55)'); r.addColorStop(.35, 'rgba(255,255,255,.14)'); r.addColorStop(1, 'rgba(255,255,255,0)');
        x.fillStyle = r; x.fillRect(0, 0, 512, 512);
        return new T.CanvasTexture(c);
    })();
    const floorAlpha = (() => {
        const c = document.createElement('canvas'); c.width = c.height = 256;
        const x = c.getContext('2d');
        const r = x.createRadialGradient(128, 128, 0, 128, 128, 128);
        r.addColorStop(0, '#fff'); r.addColorStop(.45, '#777'); r.addColorStop(1, '#000');
        x.fillStyle = r; x.fillRect(0, 0, 256, 256);
        return new T.CanvasTexture(c);
    })();
    const floor = new T.Mesh(new T.PlaneGeometry(14, 14), new T.MeshStandardMaterial({ color: 0x0b0b0c, roughness: .38, metalness: .25, transparent: true, alphaMap: floorAlpha, depthWrite: false }));
    floor.rotation.x = -Math.PI / 2;
    floor.position.y = -1.32;
    floor.receiveShadow = true;
    scene.add(floor);
    const pool = new T.Mesh(new T.PlaneGeometry(7, 7), new T.MeshBasicMaterial({ map: floorTex, transparent: true, depthWrite: false, opacity: .5 }));
    pool.rotation.x = -Math.PI / 2;
    pool.position.y = -1.31;
    scene.add(pool);

    /* ---------- Lastik dokusu (diş deseni + yanak yazısı) ---------- */
    const makeTireTextures = () => {
        const W = 4096, H = 512;
        const col = document.createElement('canvas'); col.width = W; col.height = H;
        const bmp = document.createElement('canvas'); bmp.width = W; bmp.height = H;
        const c = col.getContext('2d'), b = bmp.getContext('2d');
        c.fillStyle = '#141416'; c.fillRect(0, 0, W, H);
        b.fillStyle = '#7a7a7a'; b.fillRect(0, 0, W, H);

        // Diş bölgesi: profilin ortası (v ≈ .34–.66)
        const t0 = H * .34, t1 = H * .66, mid = (t0 + t1) / 2;
        b.fillStyle = '#d8d8d8'; b.fillRect(0, t0, W, t1 - t0);
        const N = 72, step = W / N;
        b.fillStyle = '#101010'; c.fillStyle = '#0b0b0c';
        for (let i = 0; i < N; i++) {
            const x = i * step;
            // V biçimli yanal oluklar
            [b, c].forEach(k => {
                k.beginPath();
                k.moveTo(x, t0); k.lineTo(x + 9, t0); k.lineTo(x + step * .55 + 9, mid); k.lineTo(x + 9, t1); k.lineTo(x, t1); k.lineTo(x + step * .55, mid); k.closePath();
                k.fill();
            });
            // ince lameller
            b.fillRect(x + step * .3, t0 + 18, 3, (t1 - t0) * .28);
            b.fillRect(x + step * .3, t1 - 18 - (t1 - t0) * .28, 3, (t1 - t0) * .28);
        }
        // boyuna kanallar
        [mid - 46, mid + 42].forEach(y => { b.fillRect(0, y, W, 9); c.fillRect(0, y, W, 9); });

        // Yanak yazıları (iki yanak)
        const label = 'BAŞTUĞ OTO LASTİK  ·  KARAMAN  ·  205/55 R16 91V  ·  ';
        const fontPx = 30;
        const draw = (k, y, flip, color) => {
            k.save();
            k.font = `${fontPx}px Anton, Impact, sans-serif`;
            k.fillStyle = color;
            k.textBaseline = 'middle';
            if (flip) { k.translate(0, y); k.scale(-1, -1); k.translate(-W, 0); y = 0; }
            const w = k.measureText(label).width;
            for (let x = 0; x < W; x += w) k.fillText(label, x, y);
            k.restore();
        };
        draw(c, H * .80, false, '#26262a'); draw(b, H * .80, false, '#8c8c8c');
        draw(c, H * .20, true, '#26262a'); draw(b, H * .20, true, '#8c8c8c');
        // yanak halkaları
        [H * .9, H * .7, H * .3, H * .1].forEach(y => { c.fillStyle = '#1d1d20'; c.fillRect(0, y, W, 4); b.fillStyle = '#a0a0a0'; b.fillRect(0, y, W, 4); });

        const map = new T.CanvasTexture(col); map.encoding = T.sRGBEncoding;
        const bump = new T.CanvasTexture(bmp);
        [map, bump].forEach(t => { t.anisotropy = renderer.capabilities.getMaxAnisotropy(); t.wrapS = T.RepeatWrapping; });
        return { map, bump };
    };

    /* ---------- Model ---------- */
    const wheel = new T.Group();      // poz (bakış açısı)
    const spin = new T.Group();       // dönen kısım
    wheel.add(spin);
    scene.add(wheel);

    const R = 1.0;
    // Lastik kesiti: kare-oval (süperelips), torna ile döndürülür
    const prof = [];
    const cx = .835, a = .175, bw = .34, n = 3.6;
    for (let i = 0; i <= 64; i++) {
        const th = lerp(-Math.PI * .82, Math.PI * .82, i / 64);
        const co = Math.cos(th), si = Math.sin(th);
        const x = cx + a * Math.sign(co) * Math.pow(Math.abs(co), 2 / n);
        const y = bw * Math.sign(si) * Math.pow(Math.abs(si), 2 / n);
        prof.push(new T.Vector2(x * R, y));
    }
    const tireGeo = new T.LatheGeometry(prof, 220);
    tireGeo.rotateX(Math.PI / 2);   // dönme ekseni Z (kameraya bakar)
    const tex = makeTireTextures();
    const rubber = new T.MeshStandardMaterial({ color: 0xffffff, map: tex.map, bumpMap: tex.bump, bumpScale: .018, roughness: .82, metalness: 0, envMapIntensity: .35 });
    const tire = new T.Mesh(tireGeo, rubber);
    tire.castShadow = true;
    spin.add(tire);

    const chrome = new T.MeshStandardMaterial({ color: 0xffffff, metalness: 1, roughness: .14, envMapIntensity: 2.2 });
    const satin = new T.MeshStandardMaterial({ color: 0xc9ccd2, metalness: 1, roughness: .3, envMapIntensity: 1.8 });
    const darkMetal = new T.MeshStandardMaterial({ color: 0x1c1c1f, metalness: .7, roughness: .55 });

    // jant gövdesi
    const barrel = new T.Mesh(new T.CylinderGeometry(.665, .665, .6, 96, 1, true), darkMetal);
    barrel.rotation.x = Math.PI / 2;
    spin.add(barrel);
    const lip = new T.Mesh(new T.TorusGeometry(.668, .026, 20, 160), chrome);
    lip.position.z = .27;
    spin.add(lip);
    const lipFace = new T.Mesh(new T.RingGeometry(.6, .668, 128), chrome);
    lipFace.position.z = .262;
    spin.add(lipFace);

    // fren diski + kaliper (dönmez)
    const disc = new T.Mesh(new T.CylinderGeometry(.52, .52, .05, 96), new T.MeshStandardMaterial({ color: 0x55575c, metalness: .85, roughness: .35 }));
    disc.rotation.x = Math.PI / 2;
    disc.position.z = .06;
    wheel.add(disc);
    {
        const s = new T.Shape();
        s.absarc(0, 0, .6, Math.PI * .62, Math.PI * 1.08, false);
        s.absarc(0, 0, .43, Math.PI * 1.08, Math.PI * .62, true);
        const cal = new T.Mesh(new T.ExtrudeGeometry(s, { depth: .14, bevelEnabled: true, bevelSize: .02, bevelThickness: .02, bevelSegments: 3, curveSegments: 24 }),
            new T.MeshStandardMaterial({ color: 0xb30d18, metalness: .3, roughness: .3, envMapIntensity: .9 }));
        cal.position.z = .05;
        wheel.add(cal);
        redGlow.position.set(-.45, .35, .6);
    }

    // jant kolları: 5 çift, kaburgalı
    {
        const s = new T.Shape();
        s.moveTo(-.045, .15); s.lineTo(-.075, .6); s.quadraticCurveTo(0, .63, .075, .6); s.lineTo(.045, .15); s.quadraticCurveTo(0, .13, -.045, .15);
        const geo = new T.ExtrudeGeometry(s, { depth: .07, bevelEnabled: true, bevelSize: .014, bevelThickness: .02, bevelSegments: 4 });
        for (let i = 0; i < 10; i++) {
            const m = new T.Mesh(geo, i % 2 ? satin : chrome);
            m.rotation.z = (i * TAU) / 10 + (i % 2 ? .1 : -.1) + Math.floor(i / 2) * 0;
            m.position.z = .16;
            m.castShadow = true;
            spin.add(m);
        }
    }
    // göbek, bijonlar, kapak
    const hub = new T.Mesh(new T.CylinderGeometry(.16, .17, .1, 64), chrome);
    hub.rotation.x = Math.PI / 2; hub.position.z = .22;
    spin.add(hub);
    for (let i = 0; i < 5; i++) {
        const nut = new T.Mesh(new T.CylinderGeometry(.022, .022, .05, 6), satin);
        const ang = (i * TAU) / 5 + Math.PI / 10;
        nut.rotation.x = Math.PI / 2;
        nut.position.set(Math.cos(ang) * .105, Math.sin(ang) * .105, .285);
        spin.add(nut);
    }
    const cap = new T.Mesh(new T.CylinderGeometry(.062, .062, .02, 48), new T.MeshStandardMaterial({ color: 0x141416, metalness: .4, roughness: .4 }));
    cap.rotation.x = Math.PI / 2; cap.position.z = .282;
    spin.add(cap);
    const dot = new T.Mesh(new T.CircleGeometry(.024, 32), new T.MeshBasicMaterial({ color: 0xe4002b }));
    dot.position.z = .293;
    spin.add(dot);

    /* ---------- Parıltılar (zemin üstünde süzülen tozlar) ---------- */
    const P = SMALL ? 180 : 420;
    const pPos = new Float32Array(P * 3);
    const pSeed = new Float32Array(P);
    for (let i = 0; i < P; i++) {
        pPos[i * 3] = (Math.random() - .5) * 9;
        pPos[i * 3 + 1] = -1.3 + Math.random() * 1.6;
        pPos[i * 3 + 2] = (Math.random() - .5) * 5;
        pSeed[i] = Math.random() * 10;
    }
    const pGeo = new T.BufferGeometry();
    pGeo.setAttribute('position', new T.BufferAttribute(pPos, 3));
    const spark = (() => {
        const c = document.createElement('canvas'); c.width = c.height = 64;
        const x = c.getContext('2d');
        const r = x.createRadialGradient(32, 32, 0, 32, 32, 32);
        r.addColorStop(0, 'rgba(255,255,255,1)'); r.addColorStop(.3, 'rgba(255,255,255,.5)'); r.addColorStop(1, 'rgba(255,255,255,0)');
        x.fillStyle = r; x.fillRect(0, 0, 64, 64);
        return new T.CanvasTexture(c);
    })();
    const pMat = new T.PointsMaterial({ size: .045, map: spark, transparent: true, depthWrite: false, blending: T.AdditiveBlending, opacity: .7 });
    const points = new T.Points(pGeo, pMat);
    scene.add(points);

    /* ---------- Pozlar ---------- */
    // [x, y, rotY, rotX, ölçek]
    const isMobile = () => window.innerWidth < 900;
    const poses = () => isMobile()
        ? [[0, .52, 0, 0, .8], [.05, .6, -.78, .14, .74], [0, .2, -Math.PI / 2, .2, .7]]
        : [[0, -.36, 0, 0, .9], [1.05, 0, -.8, .16, 1], [0, -.12, -Math.PI / 2, .22, .9]];

    let progress = 0, smoothP = 0, stage = -1, visible = false;
    let introT = 0, introDone = false;
    const INTRO = 2300;
    let light = null;
    const setStage = s => {
        if (s === stage) return;
        stage = s;
        stages.forEach((el, i) => el.classList.toggle('is-on', i === s));
        dots.forEach((el, i) => el.classList.toggle('is-on', i === s));
    };

    const resize = () => {
        const w = canvas.clientWidth, h = canvas.clientHeight;
        if (!w || !h) return;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.fov = w / h < .8 ? 44 : 30;
        camera.updateProjectionMatrix();
    };
    window.addEventListener('resize', resize);

    const readScroll = () => {
        const r = section.getBoundingClientRect();
        const total = r.height - window.innerHeight;
        progress = clamp(-r.top / (total || 1), 0, 1);
        visible = r.top < window.innerHeight && r.bottom > 0;
    };
    window.addEventListener('scroll', readScroll, { passive: true });

    new IntersectionObserver(([e]) => { if (e.isIntersecting) { resize(); readScroll(); } }, { rootMargin: '200px' }).observe(section);

    let last = performance.now();
    let spinAngle = 0;
    const loop = now => {
        requestAnimationFrame(loop);
        if (!visible) { last = now; return; }
        const dt = Math.min(.05, (now - last) / 1000);
        last = now;
        smoothP += (progress - smoothP) * Math.min(1, dt * 6);
        const p = smoothP;

        if (introDone) setStage(p < .1 ? 0 : p < .28 ? -1 : p < .66 ? 1 : 2);

        // açık zeminden karanlığa geçiş
        const dark = smooth(.08, .3, p);
        section.style.setProperty('--dark', dark.toFixed(3));
        const isLight = dark < .5;
        if (isLight !== light) { light = isLight; section.classList.toggle('r3d--light', isLight); }
        section.style.setProperty('--gy', (p * window.innerHeight * .9).toFixed(1) + 'px');
        floor.material.opacity = .18 + .82 * dark;
        pool.material.opacity = .5 * dark;
        spot.intensity = 2.2 + dark * 1.4;

        const ps = poses();
        const k1 = smooth(.2, .44, p), k2 = smooth(.56, .8, p);
        const pose = ps[0].map((v, i) => lerp(lerp(v, ps[1][i], k1), ps[2][i], k2));
        const bob = Math.sin(now / 900) * .035;
        // açılış: lastik yandan görünür, dönerek yüzünü gösterir (Silent Velocity)
        introT = Math.min(1, introT + (dt * 1000) / INTRO);
        const ie = 1 - Math.pow(1 - Math.min(1, introT * 1.15), 4);
        wheel.position.set(pose[0], pose[1] + bob * ie, 0);
        wheel.rotation.set(pose[3], pose[2] + (1 - ie) * Math.PI * .47, 0);
        wheel.scale.setScalar(pose[4] * (.86 + .14 * (1 - Math.pow(1 - introT, 3))));

        spinAngle += dt * .35;
        const introSpin = -5.2 * (1 - Math.pow(1 - introT, 4));
        spin.rotation.z = -(spinAngle + p * TAU * 1.5) + introSpin;

        // dış hatlı yazı: kayar, son sahnede söner
        if (outline) {
            outline.style.setProperty('--ox', (-p * 18).toFixed(2) + 'vw');
            outline.style.setProperty('--oo', (dark * (1 - k2 * .85)).toFixed(3));
        }

        // parıltılar yukarı süzülür
        const arr = pGeo.attributes.position.array;
        for (let i = 0; i < P; i++) {
            arr[i * 3 + 1] += dt * (.04 + (pSeed[i] % 1) * .06);
            if (arr[i * 3 + 1] > .5) arr[i * 3 + 1] = -1.3;
        }
        pGeo.attributes.position.needsUpdate = true;
        pMat.opacity = (.45 + Math.sin(now / 700) * .15) * dark;

        renderer.render(scene, camera);
    };

    const start = () => {
        resize(); readScroll(); requestAnimationFrame(loop);
        setTimeout(() => section.classList.add('is-title'), 950);
        setTimeout(() => { introDone = true; document.body.classList.add('intro-done'); }, 1800);
    };
    if (document.fonts && document.fonts.load) {
        // yanak yazısı Anton ile çizilsin diye fontu bekle, dokuyu yenile
        document.fonts.load('30px Anton').then(() => {
            const t = makeTireTextures();
            rubber.map.dispose(); rubber.bumpMap.dispose();
            rubber.map = t.map; rubber.bumpMap = t.bump; rubber.needsUpdate = true;
        }).catch(() => {});
    }
    start();
})();
