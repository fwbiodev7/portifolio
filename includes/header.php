<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portfólio | <?php echo isset($nome_perfil) ? $nome_perfil : 'Desenvolvedor'; ?></title>
    <meta name="description" content="<?php echo isset($subtitulo) ? $subtitulo : ''; ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS do Tailwind (Compilado localmente) -->
    <link rel="stylesheet" href="assets/css/output.css">
</head>
<body class="antialiased overflow-x-hidden selection:bg-primary/30 selection:text-white relative font-sans noise grid-bg">

    <!-- Cursor Glow (Desktop Only) -->
    <div id="cursorGlow" class="cursor-glow hidden lg:block"></div>

    <canvas id="particlesCanvas" class="fixed inset-0 pointer-events-none z-0"></canvas>

    <!-- Background Decorations -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-[10%] left-[20%] w-[30%] h-[30%] bg-sky-500/5 rounded-full blur-[100px] animate-pulse"></div>
        <div class="absolute bottom-[10%] right-[20%] w-[30%] h-[30%] bg-violet-500/5 rounded-full blur-[100px] animate-pulse" style="animation-delay: 2s;"></div>
    </div>

    <!-- Navigation -->
    <header id="mainHeader" class="fixed top-0 left-0 right-0 z-50 glass-nav transition-all duration-500">
        <div class="container mx-auto px-4 sm:px-6 py-3 flex justify-between items-center">
            <!-- Logo -->
            <a href="#" class="flex items-center gap-3 group">
                <div class="relative w-10 h-10 rounded-xl overflow-hidden p-[2px] bg-gradient-to-br from-primary via-secondary to-accent">
                    <div class="w-full h-full bg-dark-900 rounded-[10px] flex items-center justify-center group-hover:bg-transparent transition-all duration-500">
                        <i class="fa-solid fa-bolt text-white group-hover:scale-110 transition-transform text-sm"></i>
                    </div>
                </div>
                <span class="text-lg font-bold tracking-tight text-white hidden sm:block"><?php echo isset($nome_perfil) ? $nome_perfil : ''; ?></span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-8">
                <a href="#sobre" class="text-sm font-medium text-gray-400 hover:text-white transition-colors relative group/nav">
                    Sobre
                    <span class="absolute -bottom-1 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-hover/nav:w-full"></span>
                </a>
                <a href="#habilidades" class="text-sm font-medium text-gray-400 hover:text-white transition-colors relative group/nav">
                    Habilidades
                    <span class="absolute -bottom-1 left-0 w-0 h-[2px] bg-secondary transition-all duration-300 group-hover/nav:w-full"></span>
                </a>
                <a href="#experiencia" class="text-sm font-medium text-gray-400 hover:text-white transition-colors relative group/nav">
                    Experiência
                    <span class="absolute -bottom-1 left-0 w-0 h-[2px] bg-accent transition-all duration-300 group-hover/nav:w-full"></span>
                </a>
                <a href="#projetos" class="text-sm font-medium text-gray-400 hover:text-white transition-colors relative group/nav">
                    Projetos
                    <span class="absolute -bottom-1 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-hover/nav:w-full"></span>
                </a>
                <a href="#contato" class="text-sm font-medium text-gray-400 hover:text-white transition-colors relative group/nav">
                    Contato
                    <span class="absolute -bottom-1 left-0 w-0 h-[2px] bg-secondary transition-all duration-300 group-hover/nav:w-full"></span>
                </a>

                <div class="w-px h-6 bg-white/10"></div>

                <div class="flex items-center gap-2">
                    <a href="paineladm.php" title="Admin" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white flex items-center justify-center transition-all border border-white/5">
                        <i class="fa-solid fa-gear text-xs"></i>
                    </a>
                </div>
            </nav>

            <!-- Mobile Menu Toggle -->
            <button id="menuToggle" class="lg:hidden relative z-[70] w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex flex-col justify-center items-center gap-[5px] text-white hover:bg-white/10 transition-all group" aria-expanded="false" aria-controls="mobileMenu" aria-label="Alternar menu">
                <span class="w-5 h-[2px] bg-current rounded-full transition-transform duration-300 origin-center group-[.is-active]:translate-y-[7px] group-[.is-active]:rotate-45"></span>
                <span class="w-5 h-[2px] bg-current rounded-full transition-opacity duration-300 origin-center group-[.is-active]:opacity-0"></span>
                <span class="w-5 h-[2px] bg-current rounded-full transition-transform duration-300 origin-center group-[.is-active]:-translate-y-[7px] group-[.is-active]:-rotate-45"></span>
            </button>
        </div>
    </header>

    <!-- Mobile Menu -->
    <nav id="mobileMenu" aria-hidden="true" class="fixed top-0 right-0 w-80 max-w-full h-full z-[60] bg-dark-900/95 backdrop-blur-xl border-l border-white/10 p-8 pt-24 flex flex-col gap-6 transform translate-x-full transition-transform duration-300 ease-in-out">
        <a href="#sobre" class="mobile-link text-lg font-semibold text-gray-300 hover:text-white transition-colors border-b border-white/5 pb-3">Sobre</a>
        <a href="#habilidades" class="mobile-link text-lg font-semibold text-gray-300 hover:text-white transition-colors border-b border-white/5 pb-3">Habilidades</a>
        <a href="#experiencia" class="mobile-link text-lg font-semibold text-gray-300 hover:text-white transition-colors border-b border-white/5 pb-3">Experiência</a>
        <a href="#projetos" class="mobile-link text-lg font-semibold text-gray-300 hover:text-white transition-colors border-b border-white/5 pb-3">Projetos</a>
        <a href="#contato" class="mobile-link text-lg font-semibold text-gray-300 hover:text-white transition-colors border-b border-white/5 pb-3">Contato</a>
        <div class="mt-auto pt-6 flex gap-3">
            <?php if (!empty($github)): ?>
            <a href="<?php echo htmlspecialchars($github); ?>" target="_blank" class="flex-1 py-3 rounded-xl bg-white/5 border border-white/10 text-center text-slate-300 hover:text-white hover:bg-white/10 transition-all">
                <i class="fa-brands fa-github"></i>
            </a>
            <?php endif; ?>
            <?php if (!empty($instagram)): ?>
            <a href="<?php echo htmlspecialchars($instagram); ?>" target="_blank" class="flex-1 py-3 rounded-xl bg-white/5 border border-white/10 text-center text-slate-300 hover:text-white hover:bg-white/10 transition-all">
                <i class="fa-brands fa-instagram"></i>
            </a>
            <?php endif; ?>
            <?php if (!empty($perfil['whatsapp'])): ?>
            <a href="https://wa.me/<?php echo preg_replace('/\D/', '', $perfil['whatsapp']); ?>" target="_blank" class="flex-1 py-3 rounded-xl bg-white/5 border border-white/10 text-center text-slate-300 hover:text-white hover:bg-white/10 transition-all">
                <i class="fa-brands fa-whatsapp"></i>
            </a>
            <?php endif; ?>
        </div>
    </nav>
    <div id="menuOverlay" class="fixed inset-0 bg-black/50 z-[55] opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out"></div>
