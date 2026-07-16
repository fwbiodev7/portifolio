/**
 * Lightning Border Effect — Linear Circuit Loop.
 * The lightning travels continuously around the perimeter of the container,
 * completing a full loop alone while maintaining the chaotic look within the path.
 */
(function () {
    'use strict';

    // ── Config ────────────────────────────────────────────────────────────────
    const CFG = {
        padding      : 25,     // Espaço para os desvios não cliparem
        segLen       : 6,      // Segmentos levemente menores para precisão no trajeto linear
        jitter       : 8,      // Jitter calibrado para não quebrar a ilusão de linha contínua
        fadeDuration : 150,    
        mainWidth    : 1.4,    // Um pouco mais grosso para destacar a "corrente" correndo
        branchChance : 0.08,   // Ramificações mais sutis para não perder o foco do circuito
        branchLen    : 3,      
        branchWidth  : 0.5,

        // Velocidade do circuito
        circuitSpeed : 0.003,  // Velocidade com que o raio corre pela borda (menor = mais lento)
        boltLength   : 0.35,   // O tamanho do raio em relação ao perímetro total (0.35 = 35% do contorno)

        palette: {
            core  : '#ffffff',   
            inner : '#e0f2fe',   
            outer : '#7dd3fc',   
        },

        glowLayers: [
            { blur: 16, widthAdd: 5, alpha: 0.15 }, 
            { blur:  5, widthAdd: 2, alpha: 0.40 }, 
            { blur:  0, widthAdd: 0, alpha: 0.95 }, 
        ],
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
        canvas.style.top  = `${r.top  - CFG.padding}px`;
        canvas.style.left = `${r.left - CFG.padding}px`;
    }

    // Maps a 0->1 scalar to an (X,Y) coordinate strictly tracking the border perimeter
    function getPerimeterPoint(t, w, h) {
        const p = CFG.padding;
        const inset = 3; // Margem para contornar perfeitamente o elemento
        
        const xMin = p + inset;
        const yMin = p + inset;
        const xMax = w - p - inset;
        const yMax = h - p - inset;

        const sideW = xMax - xMin;
        const sideH = yMax - yMin;
        const totalPerimeter = (sideW + sideH) * 2;

        // Normaliza o t para ficar entre 0 e 1 de forma circular
        t = (t % 1 + 1) % 1;

        let currentDist = t * totalPerimeter;

        // Borda Superior (Esquerda -> Direita)
        if (currentDist <= sideW) {
            return { x: xMin + currentDist, y: yMin };
        }
        currentDist -= sideW;

        // Borda Direita (Topo -> Baixo)
        if (currentDist <= sideH) {
            return { x: xMax, y: yMin + currentDist };
        }
        currentDist -= sideH;

        // Borda Inferior (Direita -> Esquerda)
        if (currentDist <= sideW) {
            return { x: xMax - currentDist, y: yMax };
        }
        currentDist -= sideW;

        // Borda Esquerda (Baixo -> Topo)
        return { x: xMin, y: yMax - currentDist };
    }

    // ── Build a dynamic lightning bolt along the perimeter path ───────────────
    function makeLinearCircuitBolt(progress, cw, ch) {
        const startT = progress;
        const endT   = progress + CFG.boltLength;
        
        // Descobre os pontos inicial e final no perímetro
        const pStart = getPerimeterPoint(startT, cw, ch);
        const pEnd   = getPerimeterPoint(endT, cw, ch);

        const dx   = pEnd.x - pStart.x;
        const dy   = pEnd.y - pStart.y;
        const dist = Math.sqrt(dx * dx + dy * dy);

        if (dist < 1) return { pts: [pStart], branches: [] };

        const steps = Math.max(4, Math.floor(dist / CFG.segLen));
        const pts = [pStart];

        // Gera os pontos seguindo o contorno com base na interpolação do perímetro
        for (let i = 1; i < steps; i++) {
            const stepT = startT + (CFG.boltLength * (i / steps));
            const basePt = getPerimeterPoint(stepT, cw, ch);

            // Adiciona o jitter ortogonal para manter o aspecto elétrico
            const env = Math.sin((i / steps) * Math.PI);
            const angle = Math.atan2(dy, dx) + Math.PI / 2;
            const off = rand(-CFG.jitter, CFG.jitter) * env;

            pts.push({
                x: basePt.x + Math.cos(angle) * off,
                y: basePt.y + Math.sin(angle) * off
            });
        }
        pts.push(pEnd);

        // Ramificações curtas saindo da corrente principal
        const branches = [];
        for (let i = 1; i < pts.length - 1; i++) {
            if (Math.random() < CFG.branchChance) {
                const p = pts[i];
                const b = [{ x: p.x, y: p.y }];
                let bx = p.x, by = p.y;
                const ang = Math.atan2(dy, dx) + rand(-1.2, 1.2);
                for (let j = 0; j < CFG.branchLen; j++) {
                    bx += Math.cos(ang) * CFG.segLen * 0.8 + rand(-1.5, 1.5);
                    by += Math.sin(ang) * CFG.segLen * 0.8 + rand(-1.5, 1.5);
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

    // ── Attach lightning to one element ──────────────────────────────────────
    function attachLightning(el) {
        let canvas      = null;
        let intervalId  = null;
        let rafId       = null;
        let alpha       = 0;
        let targetAlpha = 0;
        let progress    = 0; // Controla a posição atual do circuito (0 a 1)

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
                const r       = pageRect(el);
                canvas        = document.createElement('canvas');
                canvas.width  = Math.ceil(r.w) + CFG.padding * 2;
                canvas.height = Math.ceil(r.h) + CFG.padding * 2;

                Object.assign(canvas.style, {
                    position      : 'absolute',
                    top           : `${r.top  - CFG.padding}px`,
                    left          : `${r.left - CFG.padding}px`,
                    width         : `${canvas.width}px`,
                    height        : `${canvas.height}px`,
                    pointerEvents : 'none',
                    zIndex        : '9999',
                    opacity       : '0',
                });

                const bodyPos = getComputedStyle(document.body).position;
                if (bodyPos === 'static') document.body.style.position = 'relative';
                document.body.appendChild(canvas);

                progress = Math.random(); // Inicia em um ponto aleatório do circuito

                intervalId = setInterval(() => {
                    if (!canvas) return;
                    const ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    // Atualiza a posição linear do circuito
                    progress += CFG.circuitSpeed;
                    if (progress > 1) progress -= 1;

                    // Cria o raio linear baseado no progresso
                    const bolt = makeLinearCircuitBolt(progress, canvas.width, canvas.height);

                    // Desenha
                    if (alpha > 0) {
                        drawGlowPath(ctx, bolt.pts, CFG.mainWidth, alpha);
                        for (const b of bolt.branches) {
                            drawGlowPath(ctx, b, CFG.branchWidth, alpha * 0.55);
                        }
                    }

                    syncPosition(canvas, el);
                }, 1000 / 60); // 60fps estável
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
            // Seletores adicionais para Painel Adm e Projetos
            'button[type="submit"]',
            'a.btn',
            '.admin-card',
            '.project-card',
            'a[href*="projetos.php"]',
            'a[href*="paineladm.php"]',
            'a[href*="index.php"]',
            '.action-btn'
        ];
        const els = document.querySelectorAll(selectors.join(', '));
        els.forEach(el => attachLightning(el));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();