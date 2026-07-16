/**
 * Lightning Border Effect — Dynamic, realistic, chaotic sparks.
 * Bolts flash rapidly, branch out, and simulate a real electrical storm on hover.
 */
(function () {
    'use strict';

    // ── Config ────────────────────────────────────────────────────────────────
    const CFG = {
        padding      : 8,
        segLen       : 8,      // [MODIFICADO] Menor = linhas mais "quebradas" e serrilhadas (caótico)
        jitter       : 14,     // [MODIFICADO] Maior = desvios mais agressivos da linha reta
        fadeDuration : 150,    // [MODIFICADO] Fade in/out do hover bem mais responsivo
        mainWidth    : 1.2,    // [MODIFICADO] Levemente mais espesso para o núcleo brilhar
        branchChance : 0.15,   // [MODIFICADO] Muito mais ramificações (forquilhas de raio)
        branchLen    : 4,      // [MODIFICADO] Ramificações mais longas e visíveis
        branchWidth  : 0.5,

        palette: {
            core  : '#ffffff',   // pure white
            inner : '#e0f2fe',   // sky-50
            outer : '#7dd3fc',   // sky-300
        },

        // [MODIFICADO] Opacidades e blurs ligeiramente aumentados para um glow elétrico real
        glowLayers: [
            { blur: 16, widthAdd: 5, alpha: 0.15 }, // Outer bloom pulsante
            { blur:  5, widthAdd: 2, alpha: 0.40 }, // Soft inner haze
            { blur:  0, widthAdd: 0, alpha: 0.95 }, // Núcleo estourado de branco
        ],

        // Spark lifecycle (Efeito estroboscópico de raio real)
        maxSparks   : 4,      // [MODIFICADO] Permite mais raios simultâneos (tempestade)
        spawnEvery  : 60,     // [MODIFICADO] Nascem numa velocidade frenética
        fadeInMs    : 20,     // [MODIFICADO] Flash quase instantâneo ao nascer
        holdMs      : 40,     // [MODIFICADO] Fica aceso por uma fração de segundo (flicker)
        fadeOutMs   : 120,    // [MODIFICADO] Apaga rápido, deixando um rastro visual curto
    };

    // ── Helpers ───────────────────────────────────────────────────────────────
    function rand(min, max) { return Math.random() * (max - min) + min; }
    function scrollX()      { return window.scrollX || window.pageXOffset || 0; }
    function scrollY()      { return window.scrollY || window.pageYOffset || 0; }

    function pageRect(el) {
        const r = el.getBoundingClientRect();
        return { top: r.top + scrollY(), left: r.left + scrollX(), w: r.width, h: r.height };
    }

    function syncPosition(canvas, el) {
        if (!canvas) return;
        const r = pageRect(el);
        canvas.style.top  = `${r.top  - CFG.padding - 10}px`;
        canvas.style.left = `${r.left - CFG.padding - 10}px`;
    }

    // ── Build a lightning bolt between two points ─────────────────────────────
    function makeBolt(x1, y1, x2, y2) {
        const dx   = x2 - x1;
        const dy   = y2 - y1;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 1) return { pts: [{ x: x1, y: y1 }], branches: [] };

        const steps = Math.max(2, Math.floor(dist / CFG.segLen));
        const ux = dx / dist, uy = dy / dist;
        const nx = -uy,       ny =  ux;

        const pts = [{ x: x1, y: y1 }];
        for (let i = 1; i < steps; i++) {
            const t   = i / steps;
            const env = Math.sin(t * Math.PI);
            const off = rand(-CFG.jitter, CFG.jitter) * env;
            pts.push({ x: x1 + dx * t + nx * off, y: y1 + dy * t + ny * off });
        }
        pts.push({ x: x2, y: y2 });

        const branches = [];
        for (let i = 1; i < pts.length - 1; i++) {
            if (Math.random() < CFG.branchChance) {
                const p   = pts[i];
                const b   = [{ x: p.x, y: p.y }];
                let bx = p.x, by = p.y;
                const ang = Math.atan2(uy, ux) + rand(-1.5, 1.5); // [MODIFICADO] Ângulos mais abertos
                for (let j = 0; j < CFG.branchLen; j++) {
                    bx += Math.cos(ang) * CFG.segLen * 0.8 + rand(-2, 2);
                    by += Math.sin(ang) * CFG.segLen * 0.8 + rand(-2, 2);
                    b.push({ x: bx, y: by });
                }
                branches.push(b);
            }
        }
        return { pts, branches };
    }

    // ── Draw path with layered glow ───────────────────────────────────────────
    function drawGlowPath(ctx, pts, width, alpha) {
        if (pts.length < 2 || alpha <= 0) return;
        const pal = CFG.palette;
        for (const layer of CFG.glowLayers) {
            ctx.save();
            ctx.globalAlpha = Math.min(1, layer.alpha * alpha);
            ctx.strokeStyle = layer.widthAdd >= 4 ? pal.outer
                            : layer.widthAdd >= 1 ? pal.inner
                            : pal.core;
            ctx.lineWidth   = width + layer.widthAdd;
            ctx.lineCap     = 'round';
            ctx.lineJoin    = 'round';
            ctx.shadowColor = pal.outer;
            ctx.shadowBlur  = layer.blur;
            ctx.beginPath();
            ctx.moveTo(pts[0].x, pts[0].y);
            for (let i = 1; i < pts.length; i++) ctx.lineTo(pts[i].x, pts[i].y);
            ctx.stroke();
            ctx.restore();
        }
    }

    // ── Generate bolt endpoints for a random PARTIAL edge segment ─────────────
    function randomEdgeBolt(cw, ch) {
        const p    = CFG.padding;
        const edge = Math.floor(Math.random() * 4); // 0=top 1=right 2=bottom 3=left

        function partialEdge(ax, ay, bx, by) {
            // [MODIFICADO] Raios variam mais de tamanho (20% a 90% da borda)
            const coverage = rand(0.20, 0.90);
            const start    = rand(0, 1 - coverage);
            const end      = start + coverage;
            return {
                x1: ax + (bx - ax) * start,
                y1: ay + (by - ay) * start,
                x2: ax + (bx - ax) * end,
                y2: ay + (by - ay) * end,
            };
        }

        let seg;
        switch (edge) {
            case 0: seg = partialEdge(p,      p,      cw - p, p);      break; // top
            case 1: seg = partialEdge(cw - p, p,      cw - p, ch - p); break; // right
            case 2: seg = partialEdge(cw - p, ch - p, p,      ch - p); break; // bottom
            case 3: seg = partialEdge(p,      ch - p, p,      p);      break; // left
        }
        return { ...makeBolt(seg.x1, seg.y1, seg.x2, seg.y2), edge };
    }

    // ── Spark object with its own fade lifecycle ──────────────────────────────
    function createSpark(cw, ch) {
        return {
            bolt   : randomEdgeBolt(cw, ch),
            alpha  : 0,
            phase  : 'in',   // 'in' | 'hold' | 'out' | 'dead'
            elapsed: 0,
        };
    }

    function updateSpark(spark, dt) {
        spark.elapsed += dt;
        switch (spark.phase) {
            case 'in':
                spark.alpha = Math.min(1, spark.elapsed / CFG.fadeInMs);
                if (spark.elapsed >= CFG.fadeInMs) { spark.phase = 'hold'; spark.elapsed = 0; }
                break;
            case 'hold':
                spark.alpha = 1;
                if (spark.elapsed >= CFG.holdMs) { spark.phase = 'out'; spark.elapsed = 0; }
                break;
            case 'out':
                spark.alpha = Math.max(0, 1 - spark.elapsed / CFG.fadeOutMs);
                if (spark.elapsed >= CFG.fadeOutMs) { spark.phase = 'dead'; spark.alpha = 0; }
                break;
        }
    }

    // ── Render all active sparks ──────────────────────────────────────────────
    function drawFrame(canvas, sparks, masterAlpha) {
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        if (masterAlpha <= 0) return;

        for (const spark of sparks) {
            if (spark.phase === 'dead') continue;
            const a = spark.alpha * masterAlpha;
            drawGlowPath(ctx, spark.bolt.pts, CFG.mainWidth, a);
            for (const b of spark.bolt.branches) {
                drawGlowPath(ctx, b, CFG.branchWidth, a * 0.55);
            }
        }
    }

    // ── Attach lightning to one element ──────────────────────────────────────
    function attachLightning(el) {
        let canvas      = null;
        let sparks      = [];
        let intervalId  = null;
        let rafId       = null;
        let alpha       = 0;
        let targetAlpha = 0;
        let spawnTimer  = 0;
        let lastTick    = 0;

        function fadeTick(now, last) {
            if (!canvas) { rafId = null; return; }
            const dt  = now - last;
            const dir = targetAlpha > alpha ? 1 : -1;
            alpha = Math.min(1, Math.max(0, alpha + dir * (dt / CFG.fadeDuration)));
            canvas.style.opacity = alpha;
            const done = dir > 0 ? alpha >= targetAlpha : alpha <= targetAlpha;
            if (done) {
                alpha = targetAlpha;
                rafId = null;
                if (alpha === 0) {
                    clearInterval(intervalId);
                    intervalId = null;
                    sparks = [];
                    canvas.remove();
                    canvas = null;
                }
                return;
            }
            rafId = requestAnimationFrame(t => fadeTick(t, now));
        }

        function startFade(to) {
            targetAlpha = to;
            if (rafId !== null) return;
            rafId = requestAnimationFrame(t => fadeTick(t, t));
        }

        el.addEventListener('mouseenter', function () {
            if (!canvas) {
                const r    = pageRect(el);
                canvas     = document.createElement('canvas');
                canvas.width  = Math.ceil(r.w) + CFG.padding * 2 + 20;
                canvas.height = Math.ceil(r.h) + CFG.padding * 2 + 20;

                Object.assign(canvas.style, {
                    position      : 'absolute',
                    top           : `${r.top  - CFG.padding - 10}px`,
                    left          : `${r.left - CFG.padding - 10}px`,
                    width         : `${canvas.width}px`,
                    height        : `${canvas.height}px`,
                    pointerEvents : 'none',
                    zIndex        : '9999',
                    opacity       : '0',
                });

                const bodyPos = getComputedStyle(document.body).position;
                if (bodyPos === 'static') document.body.style.position = 'relative';
                document.body.appendChild(canvas);

                sparks.push(createSpark(canvas.width, canvas.height));
                lastTick   = performance.now();
                spawnTimer = 0;

                intervalId = setInterval(() => {
                    if (!canvas) return;

                    const now = performance.now();
                    const dt  = now - lastTick;
                    lastTick  = now;

                    for (const s of sparks) updateSpark(s, dt);
                    sparks = sparks.filter(s => s.phase !== 'dead');

                    spawnTimer += dt;
                    if (spawnTimer >= CFG.spawnEvery) {
                        spawnTimer = 0;
                        if (sparks.length < CFG.maxSparks) {
                            sparks.push(createSpark(canvas.width, canvas.height));
                        }
                    }

                    syncPosition(canvas, el);
                    drawFrame(canvas, sparks, alpha);
                }, 1000 / 60); // [MODIFICADO] Passou de 30fps para 60fps para a animação ficar ultra fluída
            }
            startFade(1);
        });

        el.addEventListener('mouseleave', function () {
            startFade(0);
        });
    }

    // ── Init ─────────────────────────────────────────────────────────────────
    function init() {
        const selectors = [
            '.glass-card',
            '.btn-storm',
            'a.group',
            'a[href="#projetos"]',
            'a[href*="github"]',
            '.filter-btn',
            '.glass-subtle.rounded-xl',
            'button#menuToggle',
        ];
        const els = document.querySelectorAll(selectors.join(', '));
        console.log('[Lightning] Found', els.length, 'elements');
        els.forEach(el => attachLightning(el));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();