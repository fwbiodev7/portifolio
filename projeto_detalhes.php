<?php
include 'conexao.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM projetos WHERE id = ?");
$stmt->execute([$id]);
$projeto = $stmt->fetch();
if (!$projeto) { header('Location: index.php'); exit; }

// Get related technologies
$techStmt = $pdo->prepare("SELECT tecnologia FROM projeto_tecnologias WHERE projeto_id = ?");
$techStmt->execute([$id]);
$tecnologias = $techStmt->fetchAll(PDO::FETCH_COLUMN);

// Get extra images
$imgStmt = $pdo->prepare("SELECT imagem FROM projeto_imagens WHERE projeto_id = ? ORDER BY id ASC");
$imgStmt->execute([$id]);
$imagens_extras = $imgStmt->fetchAll(PDO::FETCH_COLUMN);

// Get related projects (excluding current)
$relatedStmt = $pdo->prepare("SELECT id, nome, foto, status FROM projetos WHERE id != ? ORDER BY id DESC LIMIT 3");
$relatedStmt->execute([$id]);
$relacionados = $relatedStmt->fetchAll();

$perfil = $pdo->query("SELECT nome FROM perfil LIMIT 1")->fetch() ?: [];
$nome_perfil = htmlspecialchars($perfil['nome'] ?? 'Portfolio');
$statusClass = (strtolower($projeto['status'] ?? '') === 'concluido' || strtolower($projeto['status'] ?? '') === 'conclu\xC3\xADdo') ? 'concluido' : 'em_desenvolvimento';
$descricao_longa = !empty($projeto['descricao_longa']) ? $projeto['descricao_longa'] : $projeto['descricao'];
?>
<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($projeto['nome']); ?> | <?php echo $nome_perfil; ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] },
                    colors: {
                        primary: '#38bdf8', secondary: '#8b5cf6', accent: '#22d3ee',
                        dark: { 950: '#000000', 900: '#030712', 800: '#0f172a', 700: '#1e293b' }
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --chrome-electric-text: linear-gradient(112deg, #fff 0%, #eef7ff 9%, #8fa2b8 18%, #f9fdff 27%, #5d748e 36%, #d9e7f5 45%, #15d9ff 53%, #f8fbff 59%, #718aa8 69%, #c6d6e7 78%, #7a5cff 88%, #fff 100%);
            --chrome-electric-border: linear-gradient(135deg, rgba(255,255,255,.98), rgba(134,154,178,.95) 16%, rgba(255,255,255,.98) 29%, rgba(21,217,255,.95) 45%, rgba(71,94,130,.96) 58%, rgba(236,246,255,.98) 72%, rgba(122,92,255,.92) 86%, rgba(255,255,255,.96));
            --chrome-electric-dark: linear-gradient(145deg, rgba(3,7,18,.98), rgba(7,13,31,.96) 48%, rgba(2,6,16,.98));
            --chrome-electric-glow: 0 0 10px rgba(21,217,255,.35), 0 0 26px rgba(124,58,237,.24), 0 0 46px rgba(56,189,248,.16);
        }
        body { background-color: #030712; color: #f3f4f6; }
        .glass-nav { background: rgba(3,7,18,0.6); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid rgba(255,255,255,0.05); }
        .glass-card { background: rgba(15,23,42,0.4); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.05); box-shadow: 0 4px 30px rgba(0,0,0,.3); }
        .glass-card:hover { border-color: rgba(180,235,255,.38); box-shadow: 0 20px 40px rgba(0,0,0,.5), var(--chrome-electric-glow); }
        .text-gradient { background: radial-gradient(circle at 18% 18%, rgba(255,255,255,.98) 0 6%, transparent 13%), radial-gradient(circle at 74% 46%, rgba(21,217,255,.9) 0 5%, transparent 12%), var(--chrome-electric-text); background-size: 140% 140%, 180% 180%, 260% 260%; -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent; text-shadow: 0 1px 0 rgba(255,255,255,.82), 0 0 14px rgba(21,217,255,.52), 0 0 34px rgba(124,58,237,.34); }
        .text-primary, .text-secondary, .text-accent, .hover\:text-primary:hover, .group:hover .group-hover\:text-primary { color: #dff8ff; text-shadow: 0 0 10px rgba(21,217,255,.32), 0 0 18px rgba(124,58,237,.22); }
        i.text-primary, i.text-secondary, i.text-accent, .glass-card i { background: var(--chrome-electric-text); background-size: 220% 220%; -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent; filter: drop-shadow(0 0 7px rgba(21,217,255,.38)) drop-shadow(0 0 14px rgba(124,58,237,.18)); }
        .bg-gradient-to-r.from-primary.to-secondary { border: 1px solid transparent; background: var(--chrome-electric-dark) padding-box, var(--chrome-electric-border) border-box; color: #f7fbff; box-shadow: inset 0 1px 0 rgba(255,255,255,.12), 0 10px 28px rgba(0,0,0,.35), 0 0 18px rgba(21,217,255,.22), 0 0 34px rgba(124,58,237,.16); text-shadow: 0 0 9px rgba(21,217,255,.36), 0 0 18px rgba(124,58,237,.22); }
        .bg-gradient-to-r.from-primary.to-secondary:hover { filter: brightness(1.12) saturate(1.08); box-shadow: inset 0 1px 0 rgba(255,255,255,.18), 0 14px 34px rgba(0,0,0,.42), 0 0 24px rgba(21,217,255,.38), 0 0 52px rgba(124,58,237,.26); }
        .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s ease; }
        .reveal.active { opacity: 1; transform: translateY(0); }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #030712; }
        ::-webkit-scrollbar-thumb { background: #312e81; border-radius: 10px; }

        /* Lightbox */
        .lightbox { position: fixed; inset: 0; z-index: 100; background: rgba(0,0,0,0.9); display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: all 0.3s ease; cursor: zoom-out; }
        .lightbox.active { opacity: 1; visibility: visible; }
        .lightbox img { max-width: 90vw; max-height: 90vh; object-fit: contain; border-radius: 12px; }
    </style>
</head>
<body class="antialiased overflow-x-hidden font-sans">

    <!-- Lightbox -->
    <div id="lightbox" class="lightbox">
        <img id="lightboxImg" src="" alt="">
    </div>

    <!-- Nav -->
    <header class="fixed top-0 left-0 right-0 z-50 glass-nav">
        <div class="container mx-auto px-4 sm:px-6 py-3 flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-3 text-slate-400 hover:text-white transition-all group">
                <div class="w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-primary/10 transition-colors">
                    <i class="fa-solid fa-arrow-left text-sm group-hover:-translate-x-1 transition-transform"></i>
                </div>
                <span class="text-xs font-bold uppercase tracking-widest hidden sm:inline">Voltar ao Portfolio</span>
            </a>
            <div class="flex items-center gap-2">
                <a href="index.php#projetos" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white flex items-center justify-center transition-all border border-white/5" title="Todos os Projetos">
                    <i class="fa-solid fa-grid-2 text-xs"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Image -->
    <section class="pt-20 relative">
        <div class="w-full h-[50vh] sm:h-[60vh] overflow-hidden relative cursor-zoom-in" id="heroImage">
            <img src="uploads/<?php echo htmlspecialchars($projeto['foto']); ?>"
                 alt="<?php echo htmlspecialchars($projeto['nome']); ?>"
                 class="w-full h-full object-cover brightness-75 hover:brightness-90 transition-all duration-700"
                 loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-dark-900/40 to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6 sm:p-12 container mx-auto">
                <div class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest backdrop-blur-xl border border-white/10 mb-4
                    <?php echo $statusClass === 'concluido' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400'; ?>">
                    <span class="relative flex h-2 w-2 mr-2">
                        <?php if ($statusClass === 'concluido'): ?>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        <?php else: ?>
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                        <?php endif; ?>
                    </span>
                    <?php echo htmlspecialchars($projeto['status'] ?? 'Em progresso'); ?>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black tracking-tighter text-white drop-shadow-2xl">
                    <?php echo htmlspecialchars($projeto['nome']); ?>
                </h1>
                <p class="text-slate-400 text-sm mt-2 max-w-xl">Criado em <?php echo date('d/m/Y', strtotime($projeto['data_criacao'] ?? 'now')); ?></p>
            </div>
        </div>
    </section>

    <!-- Content -->
    <main class="container mx-auto px-4 sm:px-6 py-12 max-w-5xl">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8 reveal">
                <div class="glass-card rounded-2xl p-8">
                    <h3 class="text-xs font-black uppercase tracking-[0.3em] text-primary mb-6 flex items-center gap-4">
                        <i class="fa-solid fa-align-left"></i> Sobre o Projeto
                        <div class="h-px flex-grow bg-white/5"></div>
                    </h3>
                    <div class="text-slate-300 text-base leading-relaxed space-y-4">
                        <?php echo nl2br(htmlspecialchars($descricao_longa)); ?>
                    </div>
                </div>

                <!-- Links Externos -->
                <?php if (!empty($projeto['github_url']) || !empty($projeto['demo_url'])): ?>
                <div class="glass-card rounded-2xl p-8">
                    <h3 class="text-xs font-black uppercase tracking-[0.3em] text-secondary mb-6 flex items-center gap-4">
                        <i class="fa-solid fa-link"></i> Links
                        <div class="h-px flex-grow bg-white/5"></div>
                    </h3>
                    <div class="flex flex-wrap gap-4">
                        <?php if ($projeto['github_url']): ?>
                        <a href="<?php echo htmlspecialchars($projeto['github_url']); ?>" target="_blank" class="px-6 py-3 rounded-xl glass-subtle text-white font-bold text-sm hover:bg-white/10 transition-all flex items-center gap-2">
                            <i class="fa-brands fa-github"></i> Ver no GitHub
                        </a>
                        <?php endif; ?>
                        <?php if ($projeto['demo_url']): ?>
                        <a href="<?php echo htmlspecialchars($projeto['demo_url']); ?>" target="_blank" class="px-6 py-3 rounded-xl bg-gradient-to-r from-primary to-secondary text-white font-bold text-sm hover:opacity-90 transition-all flex items-center gap-2">
                            <i class="fa-solid fa-external-link-alt"></i> URL
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Galeria -->
                <?php if (!empty($imagens_extras)): ?>
                <div class="glass-card rounded-2xl p-8 mt-8">
                    <h3 class="text-xs font-black uppercase tracking-[0.3em] text-primary mb-6 flex items-center gap-4">
                        <i class="fa-regular fa-images"></i> Galeria
                        <div class="h-px flex-grow bg-white/5"></div>
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <?php foreach ($imagens_extras as $img): ?>
                        <div class="aspect-square rounded-xl overflow-hidden cursor-zoom-in gallery-item">
                            <img src="uploads/<?php echo htmlspecialchars($img); ?>" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500" loading="lazy">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6 reveal" style="transition-delay: 0.2s;">
                <!-- Info Card -->
                <div class="glass-card rounded-2xl p-6 space-y-5">
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-500">Informacoes</h4>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-calendar text-primary mt-0.5"></i>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Data</p>
                                <p class="text-sm text-white font-medium"><?php echo date('d/m/Y', strtotime($projeto['data_criacao'] ?? 'now')); ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-info text-secondary mt-0.5"></i>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Status</p>
                                <p class="text-sm text-white font-medium"><?php echo htmlspecialchars(ucfirst($projeto['status'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tecnologias -->
                <?php if (!empty($tecnologias)): ?>
                <div class="glass-card rounded-2xl p-6">
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-500 mb-4">Tecnologias</h4>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($tecnologias as $tech): ?>
                        <span class="px-3 py-1.5 rounded-lg bg-white/5 border border-white/10 text-xs text-slate-300 font-medium hover:border-primary/30 hover:text-primary transition-all">
                            <?php echo htmlspecialchars($tech); ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Navegacao -->
                <div class="glass-card rounded-2xl p-6 space-y-3">
                    <h4 class="text-xs font-black uppercase tracking-widest text-slate-500 mb-2">Navegacao</h4>
                    <a href="index.php" class="w-full py-3 rounded-xl bg-gradient-to-r from-primary to-secondary text-white font-bold text-xs uppercase tracking-widest text-center hover:opacity-90 transition-all block">
                        <i class="fa-solid fa-home mr-1"></i> Portfolio
                    </a>
                    <a href="index.php#projetos" class="w-full py-3 rounded-xl bg-white/5 border border-white/10 text-white font-bold text-xs uppercase tracking-widest text-center hover:bg-white/10 transition-all block">
                        <i class="fa-solid fa-grid-2 mr-1"></i> Todos os Projetos
                    </a>
                </div>
            </div>
        </div>

        <!-- Projetos Relacionados -->
        <?php if (!empty($relacionados)): ?>
        <div class="mt-16 reveal">
            <h3 class="text-2xl font-black tracking-tighter mb-8 text-center">
                Projetos <span class="text-gradient">Relacionados</span>
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($relacionados as $rel): ?>
                <a href="projeto_detalhes.php?id=<?php echo $rel['id']; ?>" class="glass-card rounded-xl overflow-hidden group block">
                    <div class="h-40 overflow-hidden">
                        <img src="uploads/<?php echo htmlspecialchars($rel['foto']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">
                    </div>
                    <div class="p-4">
                        <h4 class="text-sm font-bold text-white group-hover:text-primary transition-colors line-clamp-1"><?php echo htmlspecialchars($rel['nome']); ?></h4>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <!-- Footer -->
    <footer class="border-t border-white/5 bg-dark-950/50 backdrop-blur-xl py-8 mt-16">
        <div class="container mx-auto px-6 text-center">
            <p class="text-slate-600 text-xs">&copy; <?php echo date('Y'); ?> <span class="text-slate-400"><?php echo $nome_perfil; ?></span></p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Reveal
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('active'); });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Lightbox
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightboxImg');

        document.querySelectorAll('#heroImage, .gallery-item').forEach(item => {
            item.addEventListener('click', () => {
                lightboxImg.src = item.querySelector('img').src;
                lightbox.classList.add('active');
            });
        });

        lightbox.addEventListener('click', () => lightbox.classList.remove('active'));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') lightbox.classList.remove('active'); });
    });
    <script src="assets/js/lightning.js"></script>
</body>
</html>
