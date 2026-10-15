<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#000000">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="icon" href="data:,">
    <link rel="preload" href="assets/fonts/outfit.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preload" href="assets/fonts/handjet-soft-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/css/portfolio.css?v=8">
    <link rel="stylesheet" href="assets/css/portfolio-motion.css?v=10">
    <script src="assets/js/portfolio.js?v=8" defer></script>
    <script src="assets/js/portfolio-motion.js?v=10" defer></script>
</head>
<body>
<div class="portfolio-atmosphere" aria-hidden="true"><span></span><span></span><span></span></div>
<div class="scroll-progress" aria-hidden="true"></div>
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
<header class="site-header"><div class="wrap header-inner">
    <a class="wordmark navbar-brand" href="index.php" data-profile-name="<?= e($nome) ?>" aria-label="<?= e($nome) ?> — início">
        <span class="brand-copy"><strong><?= e($nome) ?><span aria-hidden="true">.</span></strong><small>WEB / MOBILE / GAMES</small></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Abrir navegação"><span class="menu-label">Menu</span><span class="menu-icon" aria-hidden="true"><i></i><i></i></span></button>
    <nav id="site-nav" class="site-nav" aria-label="Navegação principal">
        <p class="mobile-nav-label">Explore o portfólio</p>
        <div class="nav-links">
            <a class="nav-link" href="index.php#projetos"><span class="nav-number" aria-hidden="true">01</span><span>Projetos</span></a>
            <a class="nav-link" href="index.php#sobre"><span class="nav-number" aria-hidden="true">02</span><span>Sobre</span></a>
            <a class="nav-link" href="index.php#experiencia"><span class="nav-number" aria-hidden="true">03</span><span>Trajetória</span></a>
        </div>
        <a class="nav-contact" href="index.php#contato"><span>Vamos conversar</span><span class="nav-cta-icon" aria-hidden="true">↗</span></a>
    </nav>
</div></header>
