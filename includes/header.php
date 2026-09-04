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

            <!-- Mobile Menu Toggle Button (Sleek, glowing, visible on mobile & tablet < 1024px) -->
            <button id="sidebarToggleBtn" class="flex lg:hidden items-center justify-center w-10 h-10 rounded-xl bg-slate-900/80 border border-white/10 text-cyan-400 hover:text-white transition-all shadow-lg active:scale-95" aria-label="Abrir Menu">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </div>
    </header>

    <!-- Sidebar Backdrop Overlay -->
    <div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>

    <!-- ===================== RESPONSIVE SIDEBAR (Image 1 @ilmah) ===================== -->
    <aside id="appSidebar" class="sidebar" aria-label="Navegação Lateral">
        <div class="logo_content">
            <div class="logo_brand">
                <div class="logo_icon">
                    <i class="fa-solid fa-bolt"></i>
                </div>
            </div>
            <button id="sidebarCloseBtn" class="sidebar-close-btn" aria-label="Fechar Menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <ul class="nav_list">
            <li>
                <a href="#" class="active" title="Início">
                    <i class="fa-solid fa-house"></i>
                    <span class="links_name">Início</span>
                </a>
            </li>
            <li>
                <a href="#sobre" title="Sobre">
                    <i class="fa-solid fa-user"></i>
                    <span class="links_name">Sobre</span>
                </a>
            </li>
            <li>
                <a href="#habilidades" title="Habilidades">
                    <i class="fa-solid fa-code"></i>
                    <span class="links_name">Habilidades</span>
                </a>
            </li>
            <li>
                <a href="#experiencia" title="Experiência">
                    <i class="fa-solid fa-briefcase"></i>
                    <span class="links_name">Experiência</span>
                </a>
            </li>
            <li>
                <a href="#projetos" title="Projetos">
                    <i class="fa-solid fa-folder-open"></i>
                    <span class="links_name">Projetos</span>
                </a>
            </li>
            <li>
                <a href="#contato" title="Contato">
                    <i class="fa-solid fa-comment-dots"></i>
                    <span class="links_name">Contato</span>
                </a>
            </li>
        </ul>
    </aside>
