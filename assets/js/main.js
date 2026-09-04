document.addEventListener('DOMContentLoaded', () => {

    // ===== Cursor Glow =====
    const cursorGlow = document.getElementById('cursorGlow');
    if (cursorGlow) {
        document.addEventListener('mousemove', (e) => {
            cursorGlow.style.left = e.clientX + 'px';
            cursorGlow.style.top = e.clientY + 'px';
        });
    }

    // ===== Header Scroll =====
    const header = document.getElementById('mainHeader');
    if (header) {
        window.addEventListener('scroll', () => {
            header.classList.toggle('scrolled', window.scrollY > 50);
        });
    }

    // ===== Mobile Menu (Modern & Accessible) =====
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    const menuOverlay = document.getElementById('menuOverlay');
    let isMenuOpen = false;
    let lastToggleTime = 0;

    function getScrollbarWidth() {
        return window.innerWidth - document.documentElement.clientWidth;
    }

    function toggleMenu(forceClose = false) {
        if (!mobileMenu || !menuToggle) return;
        
        // Anti-ghost-click throttle (500ms para evitar cliques sintéticos atrasados do mobile)
        const now = Date.now();
        if (now - lastToggleTime < 500) return;
        lastToggleTime = now;

        const willOpen = forceClose ? false : !isMenuOpen;
        if (isMenuOpen === willOpen) return; // Se já está no estado desejado, não faz nada
        isMenuOpen = willOpen;
        
        const scrollbarWidth = getScrollbarWidth();

        if (isMenuOpen) {
            // Open Menu
            menuToggle.classList.add('is-active');
            menuToggle.setAttribute('aria-expanded', 'true');
            
            mobileMenu.classList.remove('translate-x-full');
            mobileMenu.classList.add('translate-x-0');
            mobileMenu.setAttribute('aria-hidden', 'false');
            
            if (menuOverlay) {
                menuOverlay.classList.remove('opacity-0', 'pointer-events-none');
                menuOverlay.classList.add('opacity-100', 'pointer-events-auto');
            }
            
            // Prevent scroll leak & layout shift
            document.body.style.paddingRight = `${scrollbarWidth}px`;
            document.body.style.overflow = 'hidden';
            
            // Focus first link for A11y after transition
            const firstLink = mobileMenu.querySelector('a');
            if (firstLink) setTimeout(() => firstLink.focus(), 300);
            
        } else {
            // Close Menu
            menuToggle.classList.remove('is-active');
            menuToggle.setAttribute('aria-expanded', 'false');
            
            mobileMenu.classList.remove('translate-x-0');
            mobileMenu.classList.add('translate-x-full');
            mobileMenu.setAttribute('aria-hidden', 'true');
            
            if (menuOverlay) {
                menuOverlay.classList.remove('opacity-100', 'pointer-events-auto');
                menuOverlay.classList.add('opacity-0', 'pointer-events-none');
            }
            
            // Restore scroll with slight delay to prevent layout jump during transition
            setTimeout(() => {
                document.body.style.paddingRight = '';
                document.body.style.overflow = '';
            }, 300);
        }
    }

    if (menuToggle) {
        // Usamos pointerdown para resposta imediata no touch, caindo graciosamente para click no mouse
        menuToggle.addEventListener('pointerdown', (e) => {
            if (e.pointerType === 'mouse' && e.button !== 0) return; // Só botão esquerdo
            e.preventDefault(); 
            e.stopPropagation();
            toggleMenu();
        });
        
        // Se pointerdown não for suportado ou falhar, o click é capturado (mas o throttle de 500ms bloqueia duplicatas)
        menuToggle.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            toggleMenu();
        });
    }

    if (menuOverlay) {
        menuOverlay.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if(isMenuOpen) toggleMenu(true);
        });
    }

    // Close on link click
    document.querySelectorAll('.mobile-link').forEach(link => {
        link.addEventListener('click', () => {
            if(isMenuOpen) toggleMenu(true);
        });
    });

    // Close on ESC key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isMenuOpen) {
            toggleMenu(true);
            menuToggle.focus();
        }
    });

    // Removido o document.addEventListener('click') pois o menuOverlay 
    // com fixed inset-0 já intercepta todos os cliques fora do menu de forma muito mais segura no mobile!

    // ===== Scroll Reveal =====
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

    document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => {
        revealObserver.observe(el);
    });

    // ===== Skill Bar Animation =====
    const skillObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const bars = entry.target.querySelectorAll('.skill-bar-fill');
                bars.forEach(bar => {
                    bar.style.width = bar.dataset.width;
                });
            }
        });
    }, { threshold: 0.3 });

    const skillsSection = document.getElementById('habilidades');
    if (skillsSection) skillObserver.observe(skillsSection);

    // ===== Counter Animation =====
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.querySelectorAll('.counter').forEach(counter => {
                    const target = parseInt(counter.dataset.target) || 0;
                    let current = 0;
                    const step = Math.max(1, Math.floor(target / 40));
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        counter.textContent = current;
                    }, 40);
                });
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.counter').forEach(c => counterObserver.observe(c.closest('.glass-card') || c));

    // ===== Typing Effect =====
    const phrases = [
        'Desenvolvimento Web Moderno',
        'Design Responsivo & Clean',
        'PHP + SQLite + Tailwind CSS',
        'React & Next.js',
        'Código Limpo & Performático'
    ];
    const typingEl = document.getElementById('typingText');
    let phraseIdx = 0, charIdx = 0, isDeleting = false;

    function type() {
        if (!typingEl) return;
        const current = phrases[phraseIdx];
        typingEl.textContent = current.substring(0, charIdx);

        if (!isDeleting && charIdx < current.length) {
            charIdx++;
            setTimeout(type, 60);
        } else if (isDeleting && charIdx > 0) {
            charIdx--;
            setTimeout(type, 30);
        } else if (!isDeleting && charIdx === current.length) {
            setTimeout(() => { isDeleting = true; type(); }, 2000);
            return;
        } else {
            isDeleting = false;
            phraseIdx = (phraseIdx + 1) % phrases.length;
            setTimeout(type, 400);
            return;
        }
    }
    if (typingEl) type();

    // ===== Project Filters =====
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.dataset.filter;

            projectCards.forEach(card => {
                const status = card.dataset.status;
                if (filter === 'all' || status === filter) {
                    card.style.display = '';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => { card.style.display = 'none'; }, 300);
                }
            });
        });
    });

    // ===== Contact Form (Envia via fetch para processa_contato.php) =====
    const contactForm = document.getElementById('contactForm');
    const contactSuccess = document.getElementById('contactSuccess');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const staticHost = window.location.hostname;
            const isStaticNoPhpHost = staticHost.includes('github.io') || staticHost.includes('vercel.app') || staticHost.includes('netlify.app');

            if (isStaticNoPhpHost) {
                contactForm.reset();
                contactSuccess.innerHTML = '<i class="fa-solid fa-info-circle mr-1"></i> Hospedagem estática detectada: o backend PHP não está disponível aqui. Use o Email ou WhatsApp acima.';
                contactSuccess.classList.remove('hidden', 'bg-red-500/10', 'border-red-500/20', 'text-red-400');
                contactSuccess.classList.add('bg-blue-500/10', 'border-blue-500/20', 'text-blue-400');
                setTimeout(() => contactSuccess.classList.add('hidden'), 7000);
                return;
            }

            const data = new FormData(contactForm);
            
            fetch('processa_contato.php', {
                method: 'POST',
                body: data
            })
            .then(res => res.json())
            .then(response => {
                if(response.success) {
                    contactForm.reset();
                    contactSuccess.innerHTML = '<i class="fa-solid fa-check-circle mr-1"></i> Mensagem enviada com sucesso!';
                    contactSuccess.classList.remove('hidden', 'bg-red-500/10', 'border-red-500/20', 'text-red-400', 'bg-blue-500/10', 'border-blue-500/20', 'text-blue-400');
                    contactSuccess.classList.add('bg-emerald-500/10', 'border-emerald-500/20', 'text-emerald-400');
                } else {
                    contactSuccess.innerHTML = '<i class="fa-solid fa-circle-exclamation mr-1"></i> Erro: ' + response.message;
                    contactSuccess.classList.remove('hidden', 'bg-emerald-500/10', 'border-emerald-500/20', 'text-emerald-400', 'bg-blue-500/10', 'border-blue-500/20', 'text-blue-400');
                    contactSuccess.classList.add('bg-red-500/10', 'border-red-500/20', 'text-red-400');
                }
                setTimeout(() => contactSuccess.classList.add('hidden'), 5000);
            })
            .catch(error => {
                contactSuccess.innerHTML = '<i class="fa-solid fa-info-circle mr-1"></i> O servidor de mensagens não está disponível. Por favor, use o email ou WhatsApp acima.';
                contactSuccess.classList.remove('hidden', 'bg-emerald-500/10', 'border-emerald-500/20', 'text-emerald-400', 'bg-red-500/10', 'border-red-500/20', 'text-red-400');
                contactSuccess.classList.add('bg-blue-500/10', 'border-blue-500/20', 'text-blue-400');
                setTimeout(() => contactSuccess.classList.add('hidden'), 6000);
            });
        });
    }

    // ===== Smooth Scroll for Anchor Links =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    initResponsiveSidebar();
    initContactDock();
    initParticles();
});

// =======================================================
// Responsive SideBar (Drawer with backdrop & ScrollSpy)
// =======================================================
function initResponsiveSidebar() {
    const sidebar = document.getElementById('appSidebar');
    if (!sidebar) return;

    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('sidebarToggleBtn') || document.getElementById('menuToggle');
    const closeBtn = document.getElementById('sidebarCloseBtn');
    const navLinks = sidebar.querySelectorAll('.nav_list a');

    let sidebarOpen = false;

    function openSidebar() {
        sidebarOpen = true;
        sidebar.classList.add('mobile-open');
        if (backdrop) backdrop.classList.add('active');
        document.body.style.overflow = window.innerWidth < 1024 ? 'hidden' : '';
    }

    function closeSidebar() {
        sidebarOpen = false;
        sidebar.classList.remove('mobile-open');
        if (backdrop) backdrop.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Toggle button in header
    if (toggleBtn) {
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (sidebarOpen) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    // Close button inside sidebar
    if (closeBtn) {
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            closeSidebar();
        });
    }

    // Backdrop click closes sidebar
    if (backdrop) {
        backdrop.addEventListener('click', () => {
            closeSidebar();
        });
    }

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebarOpen) {
            closeSidebar();
        }
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('pointerdown', (e) => {
        if (sidebarOpen && !sidebar.contains(e.target) && (!toggleBtn || !toggleBtn.contains(e.target))) {
            closeSidebar();
        }
    });

    // Smooth scroll for sidebar links and auto close
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const targetId = link.getAttribute('href');
            if (targetId && targetId.startsWith('#')) {
                if (targetId === '#') {
                    e.preventDefault();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    closeSidebar();
                    return;
                }
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    closeSidebar();
                }
            } else {
                closeSidebar();
            }
        });
    });

    // ScrollSpy to update active state as user scrolls
    const sections = [];
    navLinks.forEach(link => {
        const id = link.getAttribute('href');
        if (id && id.startsWith('#') && id.length > 1) {
            const sec = document.querySelector(id);
            if (sec) sections.push({ id, el: sec, link });
        }
    });

    function updateActiveNav() {
        const scrollPos = window.scrollY + window.innerHeight * 0.35;
        let currentSection = null;

        for (let i = sections.length - 1; i >= 0; i--) {
            if (scrollPos >= sections[i].el.offsetTop) {
                currentSection = sections[i];
                break;
            }
        }

        sections.forEach(item => item.link.classList.remove('active'));
        if (currentSection) {
            currentSection.link.classList.add('active');
        } else if (window.scrollY < 200 && navLinks[0]) {
            // Near the top
            navLinks[0].classList.add('active');
        }
    }

    window.addEventListener('scroll', updateActiveNav, { passive: true });
    updateActiveNav();
}

// =======================================================
// Contact Dock 3D Keyboard Animation
// =======================================================
function initContactDock() {
    const dockContainer = document.querySelector('.dock-container');
    const casing = document.querySelector('.dock-casing');
    if (!dockContainer || !casing) return;

    const keys = Array.from(casing.querySelectorAll('.key'));
    if (!keys.length) return;

    let activeIndex = -1;

    function updateKeys(hoveredIdx) {
        keys.forEach((key, idx) => {
            if (hoveredIdx === -1) {
                // Estado de repouso (Flat 2D)
                key.style.setProperty('--s', '1');
                key.style.setProperty('--y', '0px');
                key.style.setProperty('--z', '0px');
                key.style.setProperty('--r', '0deg');
                key.style.setProperty('--glow-opacity', '0');
                key.style.setProperty('--z-index', '1');
                key.classList.remove('is-active');
            } else if (idx === hoveredIdx) {
                // Tecla diretamente em foco (Flat 2D com leve elevação)
                key.style.setProperty('--s', '1.06');
                key.style.setProperty('--y', '-5px');
                key.style.setProperty('--z', '0px');
                key.style.setProperty('--r', '180deg');
                key.style.setProperty('--glow-opacity', '0.9');
                key.style.setProperty('--z-index', '10');
                key.classList.add('is-active');
            } else {
                // Efeito suave nos vizinhos (Flat 2D)
                const distance = Math.abs(idx - hoveredIdx);
                if (distance === 1) {
                    key.style.setProperty('--s', '1.02');
                    key.style.setProperty('--y', '-2px');
                    key.style.setProperty('--z', '0px');
                    key.style.setProperty('--r', '0deg');
                    key.style.setProperty('--glow-opacity', '0.15');
                    key.style.setProperty('--z-index', '5');
                    key.classList.remove('is-active');
                } else {
                    key.style.setProperty('--s', '1');
                    key.style.setProperty('--y', '0px');
                    key.style.setProperty('--z', '0px');
                    key.style.setProperty('--r', '0deg');
                    key.style.setProperty('--glow-opacity', '0');
                    key.style.setProperty('--z-index', '1');
                    key.classList.remove('is-active');
                }
            }
        });
    }

    // Cada tecla gerencia seu hover diretamente
    keys.forEach((key, idx) => {
        key.addEventListener('mouseenter', () => {
            activeIndex = idx;
            updateKeys(idx);
        });

        // Touch support
        key.addEventListener('touchstart', (e) => {
            if (activeIndex !== idx) {
                e.preventDefault();
                activeIndex = idx;
                updateKeys(idx);
            }
        }, { passive: false });
    });

    casing.addEventListener('mouseleave', () => {
        activeIndex = -1;
        updateKeys(-1);
    });

    dockContainer.addEventListener('mouseleave', () => {
        activeIndex = -1;
        updateKeys(-1);
    });

    // Fechar ao tocar fora no mobile
    document.addEventListener('touchstart', (e) => {
        if (!casing.contains(e.target)) {
            activeIndex = -1;
            updateKeys(-1);
        }
    });
}

// Network Particles Background
function initParticles() {
    // Disable particles on mobile to save battery and performance
    if (window.innerWidth < 768) return;

    const canvas = document.getElementById('particlesCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let width, height, particles = [];
    const connectionDistance = 150;
    const colors = ['rgba(56, 189, 248, 0.4)', 'rgba(139, 92, 246, 0.4)'];

    function resize() {
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = width;
        canvas.height = height;
    }

    class Particle {
        constructor() {
            this.x = Math.random() * width;
            this.y = Math.random() * height;
            this.vx = (Math.random() - 0.5) * 0.8;
            this.vy = (Math.random() - 0.5) * 0.8;
            this.radius = Math.random() * 2 + 1;
            this.color = colors[Math.floor(Math.random() * colors.length)];
        }
        update() {
            this.x += this.vx;
            this.y += this.vy;
            if (this.x < 0 || this.x > width) this.vx *= -1;
            if (this.y < 0 || this.y > height) this.vy *= -1;
        }
        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
            ctx.fillStyle = this.color;
            ctx.fill();
        }
    }

    function createParticles() {
        particles = [];
        let numParticles = Math.floor((width * height) / 15000);
        if (numParticles > 80) numParticles = 80; // reduced max particles for performance
        for (let i = 0; i < numParticles; i++) {
            particles.push(new Particle());
        }
    }

    function animate() {
        ctx.clearRect(0, 0, width, height);
        for (let i = 0; i < particles.length; i++) {
            particles[i].update();
            particles[i].draw();
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < connectionDistance) {
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.strokeStyle = `rgba(139, 92, 246, ${0.15 * (1 - dist / connectionDistance)})`;
                    ctx.lineWidth = 1;
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(animate);
    }

    window.addEventListener('resize', () => { 
        if (window.innerWidth < 768) {
            ctx.clearRect(0, 0, width, height);
            particles = [];
        } else {
            resize(); 
            createParticles(); 
        }
    });
    resize();
    createParticles();
    animate();
}
