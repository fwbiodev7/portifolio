document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const nav = document.getElementById('site-nav');
    const mobile = window.matchMedia('(max-width: 900px)');
    const setMenu = (open, restoreFocus = false) => {
        if (!menuButton || !nav) return;
        menuButton.setAttribute('aria-expanded', String(open));
        menuButton.setAttribute('aria-label', open ? 'Fechar navegação' : 'Abrir navegação');
        const menuLabel = menuButton.querySelector('.menu-label');
        if (menuLabel) menuLabel.textContent = open ? 'Fechar' : 'Menu';
        nav.classList.toggle('is-open', open);
        document.body.classList.toggle('menu-open', open);
        if (open) nav.querySelector('a')?.focus();
        else if (restoreFocus) menuButton.focus();
    };
    menuButton?.addEventListener('click', () => setMenu(menuButton.getAttribute('aria-expanded') !== 'true'));
    nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setMenu(false)));
    document.addEventListener('click', event => {
        if (menuButton?.getAttribute('aria-expanded') === 'true' && !event.target.closest('.site-header')) setMenu(false, true);
    });
    document.addEventListener('keydown', event => {
        if (menuButton?.getAttribute('aria-expanded') !== 'true') return;
        if (event.key === 'Escape') setMenu(false, true);
        if (event.key === 'Tab') {
            const links = [...nav.querySelectorAll('a')];
            const last = links[links.length - 1];
            if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); menuButton.focus(); }
            else if (event.shiftKey && document.activeElement === menuButton) { event.preventDefault(); last?.focus(); }
        }
    });
    mobile.addEventListener('change', () => setMenu(false));

    const cards = [...document.querySelectorAll('.project-card')];
    const grid = document.querySelector('.projects-grid');
    document.querySelectorAll('[data-filter]').forEach(button => button.addEventListener('click', () => {
        const filter = button.dataset.filter;
        document.querySelectorAll('[data-filter]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
        cards.forEach(card => { card.hidden = filter !== 'all' && card.dataset.status !== filter; });
        grid?.classList.toggle('is-filtered', filter !== 'all');
        const archiveHeading = document.querySelector('.projects-archive-heading');
        if (archiveHeading) archiveHeading.hidden = !cards.some(card => card.classList.contains('project-compact') && !card.hidden);
        const count = cards.filter(card => !card.hidden).length;
        const status = document.getElementById('filter-status');
        if (status) status.textContent = `${count} ${count === 1 ? 'projeto exibido' : 'projetos exibidos'}.`;
    }));

    const homeLinks = [...(nav?.querySelectorAll('a') ?? [])];
    const sections = homeLinks.map(link => {
        const url = new URL(link.href);
        return url.pathname === location.pathname || (location.pathname.endsWith('/') && url.pathname.endsWith('index.php'))
            ? { link, section: document.getElementById(url.hash.slice(1)) } : null;
    }).filter(item => item?.section);
    if (sections.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    homeLinks.forEach(link => link.removeAttribute('aria-current'));
                    sections.find(item => item.section === entry.target)?.link.setAttribute('aria-current', 'location');
                }
            });
        }, { rootMargin: '-15% 0px -55% 0px', threshold: 0 });
        sections.forEach(item => observer.observe(item.section));
    }

    const form = document.getElementById('contactForm');
    const feedback = document.getElementById('contact-feedback');
    if (form && feedback) {
        const showFeedback = (message, state) => {
            feedback.textContent = message;
            feedback.dataset.state = state;
            feedback.hidden = false;
        };
        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (!form.reportValidity()) return;
            const submit = form.querySelector('button[type="submit"]');
            submit.disabled = true;
            submit.textContent = 'Enviando…';
            feedback.hidden = true;
            try {
                const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' }, signal: AbortSignal.timeout(15000) });
                if (!response.ok) throw new Error('Servidor indisponível');
                const result = await response.json();
                if (!result.success) throw new Error(result.message || 'Não foi possível enviar. Tente novamente.');
                showFeedback('Mensagem registrada! Obrigado pelo contato.', 'success');
                form.reset();
            } catch (error) {
                showFeedback('Não foi possível enviar agora. Sua mensagem foi preservada; tente novamente ou use o email ou WhatsApp.', 'error');
            } finally {
                submit.disabled = false;
                submit.replaceChildren(document.createTextNode('Enviar mensagem '));
                const arrow = document.createElement('span');
                arrow.setAttribute('aria-hidden', 'true');
                arrow.textContent = '↗';
                submit.append(arrow);
            }
        });
    }

    const lightbox = document.getElementById('image-lightbox');
    if (lightbox) {
        const image = lightbox.querySelector('img');
        document.querySelectorAll('[data-lightbox]').forEach(trigger => trigger.addEventListener('click', () => {
            image.src = trigger.dataset.lightbox;
            image.alt = trigger.querySelector('img')?.alt || 'Imagem ampliada do projeto';
            lightbox.showModal();
        }));
        lightbox.querySelector('.lightbox-close')?.addEventListener('click', () => lightbox.close());
        lightbox.addEventListener('click', event => {
            const bounds = lightbox.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) lightbox.close();
        });
    }
});
