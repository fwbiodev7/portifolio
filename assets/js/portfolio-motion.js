document.addEventListener('DOMContentLoaded', () => {
    const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    const header = document.querySelector('.site-header');
    const progress = document.querySelector('.scroll-progress');
    let scheduled = false;
    const updateScroll = () => {
        const available = document.documentElement.scrollHeight - innerHeight;
        if (progress) progress.style.transform = `scaleX(${available > 0 ? Math.min(1, scrollY / available) : 0})`;
        header?.classList.toggle('has-scrolled', scrollY > 30);
        scheduled = false;
    };
    addEventListener('scroll', () => {
        if (!scheduled) { scheduled = true; requestAnimationFrame(updateScroll); }
    }, { passive: true });
    addEventListener('resize', updateScroll, { passive: true });
    updateScroll();

    let observer;
    const revealTargets = document.querySelectorAll('.section-heading, .project-card, .about-intro, .about-content, .stack, .experience-row, .contact-copy, .contact-form-panel, .detail-heading, .detail-story, .detail-sidebar, .gallery-item, .related-card');
    if (!preference.matches && 'IntersectionObserver' in window) {
        observer = new IntersectionObserver(entries => entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        }), { threshold: .06, rootMargin: '0px 0px -25px 0px' });
        document.body.classList.add('motion-ready');
        revealTargets.forEach((target, index) => {
            target.style.setProperty('--reveal-delay', `${(index % 3) * 65}ms`);
            target.classList.add('reveal-item');
            if (target.getBoundingClientRect().top < innerHeight - 30) target.classList.add('is-visible');
            else observer.observe(target);
        });
    }

    const circuitHosts = [...document.querySelectorAll('.button, .project-card, .contact-channel, .related-card, .filter-button, .nav-link, .nav-contact, .menu-toggle')];
    const refreshCircuit = host => {
        const svg = host.querySelector(':scope > .hover-circuit');
        if (!svg) return;
        const width = Math.max(4, host.clientWidth);
        const height = Math.max(4, host.clientHeight);
        const radius = Math.min(parseFloat(getComputedStyle(host).borderTopLeftRadius) || 6, height / 2);
        svg.setAttribute('viewBox', `0 0 ${width} ${height}`);
        svg.querySelectorAll('rect').forEach(rect => {
            rect.setAttribute('x', '1');
            rect.setAttribute('y', '1');
            rect.setAttribute('width', String(width - 2));
            rect.setAttribute('height', String(height - 2));
            rect.setAttribute('rx', String(Math.max(0, radius - 1)));
        });
    };
    circuitHosts.forEach(host => {
        host.classList.add('has-hover-circuit');
        let pointerInside = false;
        let pointerFrame = 0;
        let pointX = 0;
        let pointY = 0;
        const activate = () => {
            const active = !preference.matches && (pointerInside || host.contains(document.activeElement));
            host.classList.toggle('is-interacting', active);
            if (!active) return;
            if (!host.querySelector(':scope > .hover-circuit')) {
                const aura = document.createElement('span');
                aura.className = 'hover-aura';
                aura.setAttribute('aria-hidden', 'true');
                host.prepend(aura);
                const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svg.setAttribute('class', 'hover-circuit');
                svg.setAttribute('aria-hidden', 'true');
                svg.setAttribute('focusable', 'false');
                svg.setAttribute('preserveAspectRatio', 'none');
                ['circuit-line', 'circuit-point'].forEach(className => {
                    const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
                    rect.setAttribute('class', className);
                    rect.setAttribute('pathLength', '100');
                    svg.append(rect);
                });
                host.append(svg);
            }
            refreshCircuit(host);
        };
        host.addEventListener('pointerenter', () => {
            pointerInside = finePointer.matches;
            activate();
        });
        host.addEventListener('pointerleave', () => { pointerInside = false; activate(); });
        host.addEventListener('focusin', activate);
        host.addEventListener('focusout', () => requestAnimationFrame(activate));
        host.addEventListener('pointermove', event => {
            if (preference.matches || !finePointer.matches) return;
            pointX = event.clientX;
            pointY = event.clientY;
            if (pointerFrame) return;
            pointerFrame = requestAnimationFrame(() => {
                pointerFrame = 0;
                if (preference.matches) return;
                const rect = host.getBoundingClientRect();
                host.style.setProperty('--hover-x', `${(pointX - rect.left) / rect.width * 100}%`);
                host.style.setProperty('--hover-y', `${(pointY - rect.top) / rect.height * 100}%`);
            });
        }, { passive: true });
    });
    if ('ResizeObserver' in window) {
        const circuitSizes = new ResizeObserver(entries => entries.forEach(entry => {
            if (entry.target.classList.contains('is-interacting')) refreshCircuit(entry.target);
        }));
        circuitHosts.forEach(host => circuitSizes.observe(host));
    }

    const stage = document.querySelector('.creative-stage');
    const hero = document.querySelector('.hero-project');
    const resetTilt = () => {
        hero?.style.removeProperty('--tilt-x');
        hero?.style.removeProperty('--tilt-y');
    };
    stage?.addEventListener('pointermove', event => {
        if (preference.matches || !finePointer.matches) return;
        const rect = stage.getBoundingClientRect();
        const x = (event.clientX - rect.left) / rect.width;
        const y = (event.clientY - rect.top) / rect.height;
        stage.style.setProperty('--spot-x', `${x * 100}%`);
        stage.style.setProperty('--spot-y', `${y * 100}%`);
        hero?.style.setProperty('--tilt-x', `${(0.5 - y) * 8}deg`);
        hero?.style.setProperty('--tilt-y', `${(x - 0.5) * 10}deg`);
    }, { passive: true });
    stage?.addEventListener('pointerleave', resetTilt);

    document.querySelectorAll('.magnetic').forEach(button => {
        button.addEventListener('pointermove', event => {
            if (preference.matches || !finePointer.matches) return;
            const rect = button.getBoundingClientRect();
            button.style.transform = `translate(${(event.clientX - rect.left - rect.width / 2) * .07}px, ${(event.clientY - rect.top - rect.height / 2) * .12}px)`;
        }, { passive: true });
        button.addEventListener('pointerleave', () => button.style.removeProperty('transform'));
    });

    document.querySelectorAll('.project-visual').forEach(visual => visual.addEventListener('pointermove', event => {
        if (preference.matches || !finePointer.matches) return;
        const rect = visual.getBoundingClientRect();
        visual.style.setProperty('--card-x', `${(event.clientX - rect.left) / rect.width * 100}%`);
        visual.style.setProperty('--card-y', `${(event.clientY - rect.top) / rect.height * 100}%`);
    }, { passive: true }));

    // Brief white arcs stay within their host and never obstruct an action.
    const lastSpark = new WeakMap();
    const spark = host => {
        if (!host || preference.matches || document.hidden || host.querySelector('.electric-bolt')) return;
        const now = performance.now();
        if (now - (lastSpark.get(host) ?? -Infinity) < 1800) return;
        lastSpark.set(host, now);
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('viewBox', '0 0 64 42');
        svg.setAttribute('class', 'electric-bolt');
        if (Math.random() > .5) svg.classList.add('is-bottom');
        if (Math.random() > .5) svg.classList.add('is-left');
        svg.setAttribute('aria-hidden', 'true');
        svg.setAttribute('focusable', 'false');
        const paths = [
            ['M3 30 L15 20 L12 16 L29 18 L26 10 L39 12 L47 3 L44 18 L59 12', 'M29 18 L36 27 L45 24 L52 34'],
            ['M5 7 L18 13 L14 21 L32 16 L28 27 L42 22 L48 35 L60 31', 'M32 16 L40 7 L49 10 L55 3'],
            ['M2 23 L13 25 L19 12 L25 19 L39 9 L36 22 L49 20 L59 32', 'M25 19 L28 31 L38 30 L42 39']
        ];
        const pair = paths[Math.floor(Math.random() * paths.length)];
        pair.forEach((d, index) => {
            const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('d', d);
            if (index) path.setAttribute('class', 'electric-branch');
            svg.append(path);
        });
        host.classList.add('electric-host');
        host.append(svg);
        setTimeout(() => svg.remove(), 700);
    };
    document.querySelectorAll('.button, .project-card, .hero-project, .wordmark, .stack-list li, .contact-channel, .related-card').forEach(host => {
        host.addEventListener('pointerenter', () => { if (finePointer.matches) spark(host); });
        host.addEventListener('focusin', () => spark(host));
    });
    const autoHosts = [...document.querySelectorAll('.hero-project, .detail-cover')];
    let autoTick = 0;
    let sparkTimer;
    const stopSparks = () => { clearInterval(sparkTimer); sparkTimer = undefined; };
    const startSparks = () => {
        stopSparks();
        if (!autoHosts.length || preference.matches || document.hidden) return;
        sparkTimer = setInterval(() => {
            const visible = autoHosts.filter(host => {
                const rect = host.getBoundingClientRect();
                return rect.width > 0 && rect.height > 0 && rect.top >= -40 && rect.top < innerHeight - 50;
            });
            if (!visible.length) return;
            autoTick += 1;
            spark(visible[autoTick % visible.length]);
        }, 8000);
    };
    document.addEventListener('visibilitychange', () => {
        document.body.classList.toggle('page-idle', document.hidden);
        if (document.hidden) stopSparks(); else startSparks();
    });
    preference.addEventListener('change', () => {
        if (preference.matches) {
            observer?.disconnect();
            document.body.classList.remove('motion-ready');
            document.querySelectorAll('.electric-bolt').forEach(item => item.remove());
            circuitHosts.forEach(host => host.classList.remove('is-interacting'));
            resetTilt();
            document.querySelectorAll('.magnetic').forEach(button => button.style.removeProperty('transform'));
        }
        startSparks();
    });
    addEventListener('pagehide', stopSparks);
    addEventListener('pageshow', startSparks);
    startSparks();
});
