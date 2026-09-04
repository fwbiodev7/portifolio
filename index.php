<?php
include 'conexao.php';

$perfil = $pdo->query("SELECT * FROM perfil LIMIT 1")->fetch() ?: [];
$nome_perfil = htmlspecialchars($perfil['nome'] ?? 'Portfolio');
$subtitulo = htmlspecialchars($perfil['subtitulo'] ?? 'Desenvolvedor Full Stack');
$descricao = htmlspecialchars($perfil['descricao'] ?? '');
$foto = $perfil['foto'] ?? 'default-avatar.png';
$github = $perfil['github'] ?? 'https://github.com/fwbiodev7';
$instagram = $perfil['instagram'] ?? 'https://instagram.com/fwbio7';
$linkedin = $perfil['linkedin'] ?? '';
$email = $perfil['email'] ?? '';

$projetos = $pdo->query("SELECT * FROM projetos ORDER BY id DESC")->fetchAll();
$habilidades = $pdo->query("SELECT * FROM habilidades ORDER BY ordem ASC")->fetchAll();
$experiencias = $pdo->query("SELECT * FROM experiencias ORDER BY ordem ASC")->fetchAll();

// Contadores para stats
$totalProjetos = $pdo->query("SELECT COUNT(*) FROM projetos")->fetchColumn();
$totalConcluidos = $pdo->query("SELECT COUNT(*) FROM projetos WHERE status = 'concluido' OR status = 'conclu\xC3\xADdo'")->fetchColumn();
$totalSkills = $pdo->query("SELECT COUNT(*) FROM habilidades")->fetchColumn();
$totalExp = $pdo->query("SELECT COUNT(*) FROM experiencias")->fetchColumn();
?>
<?php include 'includes/header.php'; ?>


    <!-- ===================== HERO ===================== -->
    <section class="relative pt-28 pb-20 lg:pt-36 lg:pb-32 px-4 sm:px-6">
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-20">

                <!-- Text Column -->
                <div class="flex-1 text-left lg:text-center space-y-8 max-w-2xl mx-auto">
                    <!-- Status Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-subtle text-xs tracking-wider font-semibold text-primary lg:mx-auto">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        <?php echo $subtitulo; ?>
                    </div>

                    <!-- Name -->
                    <h1 class="text-5xl sm:text-6xl lg:text-8xl font-black tracking-tighter leading-[0.9]">
                        <span class="text-gradient"><?php echo $nome_perfil; ?></span>
                    </h1>

                    <!-- Typing Effect Container -->
                    <div class="h-8 flex items-center justify-start lg:justify-center">
                        <span id="typingText" class="font-mono text-sm sm:text-base text-slate-300"></span>
                        <span class="inline-block w-[2px] h-5 bg-primary ml-1 animate-pulse"></span>
                    </div>

                    <!-- Description -->
                    <p class="text-base lg:text-lg text-slate-300 leading-relaxed max-w-lg mx-auto lg:mx-auto">
                        <?php echo nl2br($descricao); ?>
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row items-start lg:items-center justify-start lg:justify-center gap-4 pt-4">
                        <a href="#projetos" class="group w-full sm:w-auto px-8 py-4 rounded-2xl bg-gradient-to-r from-primary via-secondary to-accent text-white font-bold shadow-lg shadow-primary/20 hover:shadow-primary/40 hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                            Veja meus projetos
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        <?php if ($github): ?>
                        <a href="<?php echo htmlspecialchars($github); ?>" target="_blank" class="w-full sm:w-auto px-8 py-4 rounded-2xl glass-card text-white font-bold hover:bg-white/10 transition-all flex items-center justify-center gap-3">
                            <i class="fa-brands fa-github text-xl"></i> GitHub
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Photo Column -->
                <div class="flex-1 w-full max-w-xs sm:max-w-sm lg:max-w-md relative mx-auto lg:mx-0 hidden">
                    <!-- Glow Behind Photo -->
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/20 via-secondary/20 to-accent/20 rounded-[3rem] blur-3xl scale-90"></div>

                    <div class="relative w-full aspect-square rounded-[2.5rem] overflow-hidden glass-card p-2 border-white/10 animate-float">
                        <div class="w-full h-full rounded-[2rem] overflow-hidden">
                            <img src="uploads/<?php echo htmlspecialchars($foto); ?>"
                                 alt="Foto de <?php echo $nome_perfil; ?>"
                                 class="w-full h-full object-cover brightness-95 hover:scale-105 transition-transform duration-700"
                                 loading="eager">
                        </div>

                        <!-- Floating Badges -->
                        <div class="absolute -bottom-3 -left-3 glass-subtle px-4 py-2 rounded-xl flex items-center gap-2 animate-pulse-glow">
                            <i class="fa-solid fa-code text-primary text-sm"></i>
                            <span class="text-xs font-bold text-white">Dev</span>
                        </div>
                        <div class="absolute -top-3 -right-3 glass-subtle px-4 py-2 rounded-xl flex items-center gap-2">
                            <i class="fa-solid fa-rocket text-secondary text-sm"></i>
                            <span class="text-xs font-bold text-white">Creative</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== STATS ===================== -->
    <section class="py-12 px-4 sm:px-6 reveal">
        <div class="container mx-auto">
            <div class="glass-card rounded-3xl p-8 border-white/10">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 text-left lg:text-center">
                    <div class="space-y-1">
                        <div class="text-4xl lg:text-5xl font-black text-gradient counter" data-target="<?php echo $totalProjetos; ?>">0</div>
                        <div class="text-xs font-bold uppercase tracking-widest text-slate-500">Projetos</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-4xl lg:text-5xl font-black text-gradient counter" data-target="<?php echo $totalConcluidos; ?>">0</div>
                        <div class="text-xs font-bold uppercase tracking-widest text-slate-500">Concluidos</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-4xl lg:text-5xl font-black text-gradient counter" data-target="<?php echo $totalSkills; ?>">0</div>
                        <div class="text-xs font-bold uppercase tracking-widest text-slate-500">Skills</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-4xl lg:text-5xl font-black text-gradient counter" data-target="<?php echo $totalExp; ?>">0</div>
                        <div class="text-xs font-bold uppercase tracking-widest text-slate-500">Experiencias</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== SOBRE ===================== -->
    <section id="sobre" class="py-20 lg:py-32 px-4 sm:px-6">
        <div class="container mx-auto">
            <div class="max-w-4xl mx-auto reveal">
                <!-- Section Header -->
                <div class="text-left lg:text-center mb-16 space-y-4">
                    <span class="text-xs font-black uppercase tracking-[0.3em] text-primary">Quem sou eu</span>
                    <h2 class="text-4xl lg:text-6xl font-black tracking-tighter">Sobre <span class="text-gradient">Mim</span></h2>
                    <div class="w-20 h-1 bg-gradient-to-r from-primary via-secondary to-accent rounded-full lg:mx-auto"></div>
                </div>

                <!-- Content -->
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6 text-slate-300 leading-relaxed">
                        <p class="text-lg text-slate-300 font-medium">
                            Sou apaixonado por tecnologia e desenvolvimento web. Meu foco e criar solucoes que combinam performance, acessibilidade e design moderno.
                        </p>
                        <p>
                            Trabalho com tecnologias como PHP, JavaScript, React, Tailwind CSS e diversas outras ferramentas que me permitem construir aplicacoes completas e responsivas.
                        </p>
                        <p>
                            Estou sempre em busca de novos desafios e aprendizados para evoluir como profissional e entregar projetos de alta qualidade.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-xs font-black uppercase tracking-[0.3em] text-secondary">Tech Stack Principal</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <?php foreach (array_slice($habilidades, 0, 8) as $skill): ?>
                            <div class="glass-subtle rounded-xl px-4 py-3 flex items-center gap-3 hover:border-primary/30 transition-all group/skill">
                                <i class="fa-solid <?php echo htmlspecialchars($skill['icon'] ?? 'fa-code'); ?> text-primary group-hover/skill:scale-125 transition-transform"></i>
                                <span class="text-sm font-medium text-white"><?php echo htmlspecialchars($skill['nome']); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== HABILIDADES ===================== -->
    <section id="habilidades" class="py-20 lg:py-32 px-4 sm:px-6">
        <div class="container mx-auto">
            <div class="text-left lg:text-center mb-16 space-y-4 reveal">
                <span class="text-xs font-black uppercase tracking-[0.3em] text-secondary">Minhas Competencias</span>
                <h2 class="text-4xl lg:text-6xl font-black tracking-tighter">Habili<span class="text-gradient">dades</span></h2>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary via-primary to-accent rounded-full lg:mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
                <?php foreach ($habilidades as $i => $skill):
                    $catColors = [
                        'frontend' => 'from-sky-500 to-cyan-400',
                        'backend'  => 'from-violet-500 to-purple-400',
                        'tools'    => 'from-emerald-500 to-teal-400',
                        'design'   => 'from-pink-500 to-rose-400',
                    ];
                    $gradient = $catColors[$skill['categoria']] ?? 'from-sky-500 to-cyan-400';
                ?>
                <div class="glass-card rounded-2xl p-6 reveal" style="animation-delay: <?php echo $i * 0.08; ?>s;">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br <?php echo $gradient; ?> flex items-center justify-center text-white text-lg flex-shrink-0">
                            <i class="fa-solid <?php echo htmlspecialchars($skill['icon'] ?? 'fa-code'); ?>"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-white"><?php echo htmlspecialchars($skill['nome']); ?></h3>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500"><?php echo htmlspecialchars($skill['categoria']); ?></span>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-xs">
                            <span class="text-slate-300">Nivel</span>
                            <span class="text-white font-mono font-bold"><?php echo (int)$skill['nivel']; ?>%</span>
                        </div>
                        <div class="h-2 bg-white/5 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r <?php echo $gradient; ?> rounded-full skill-bar-fill" data-width="<?php echo (int)$skill['nivel']; ?>%"></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if (empty($habilidades)): ?>
                <div class="col-span-full text-center py-16 glass-card rounded-2xl">
                    <i class="fa-solid fa-layer-group text-4xl text-slate-600 mb-4"></i>
                    <p class="text-slate-500 font-medium">Nenhuma habilidade cadastrada ainda.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ===================== EXPERIENCIA ===================== -->
    <section id="experiencia" class="py-20 lg:py-32 px-4 sm:px-6">
        <div class="container mx-auto max-w-4xl">
            <div class="text-left lg:text-center mb-16 space-y-4 reveal">
                <span class="text-xs font-black uppercase tracking-[0.3em] text-accent">Trajetoria</span>
                <h2 class="text-4xl lg:text-6xl font-black tracking-tighter">Minha <span class="text-gradient">Experiencia</span></h2>
                <div class="w-20 h-1 bg-gradient-to-r from-accent via-primary to-secondary rounded-full lg:mx-auto"></div>
            </div>

            <div class="relative">
                <div class="timeline-line"></div>

                <?php foreach ($experiencias as $i => $exp): ?>
                <div class="relative flex flex-col md:flex-row items-start md:items-center mb-16 last:mb-0 reveal <?php echo $i % 2 === 0 ? '' : 'md:flex-row-reverse'; ?>">
                    <!-- Dot -->
                    <div class="absolute left-5 md:left-1/2 -translate-x-1/2 w-4 h-4 rounded-full bg-gradient-to-br from-primary to-secondary border-4 border-dark-900 z-10 mt-1 md:mt-0"></div>

                    <!-- Card -->
                    <div class="ml-14 md:ml-0 md:w-[calc(50%-40px)] <?php echo $i % 2 === 0 ? 'md:pr-12' : 'md:pl-12'; ?>">
                        <div class="glass-card rounded-2xl p-6">
                            <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-[10px] font-black uppercase tracking-widest mb-3">
                                <?php echo htmlspecialchars($exp['periodo']); ?>
                            </span>
                            <h3 class="text-xl font-bold text-white mb-1"><?php echo htmlspecialchars($exp['titulo']); ?></h3>
                            <p class="text-sm text-secondary font-medium mb-3"><?php echo htmlspecialchars($exp['subtitulo']); ?></p>
                            <p class="text-sm text-slate-300 leading-relaxed"><?php echo htmlspecialchars($exp['descricao']); ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php if (empty($experiencias)): ?>
                <div class="text-center py-16 glass-card rounded-2xl">
                    <i class="fa-solid fa-briefcase text-4xl text-slate-600 mb-4"></i>
                    <p class="text-slate-500 font-medium">Nenhuma experiencia cadastrada ainda.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ===================== PROJETOS ===================== -->
    <section id="projetos" class="py-20 lg:py-32 px-4 sm:px-6">
        <div class="container mx-auto">
            <div class="text-left lg:text-center mb-16 space-y-4 reveal">
                <span class="text-xs font-black uppercase tracking-[0.3em] text-primary">Meus Trabalhos</span>
                <h2 class="text-4xl lg:text-6xl font-black tracking-tighter">Meus <span class="text-gradient">Projetos</span></h2>
                <div class="w-20 h-1 bg-gradient-to-r from-primary via-secondary to-accent rounded-full lg:mx-auto"></div>
            </div>

            <!-- Filter Buttons -->
            <div class="flex flex-wrap justify-start lg:justify-center gap-3 mb-12 reveal">
                <button class="filter-btn active px-5 py-2 rounded-xl glass-subtle text-xs font-bold uppercase tracking-widest text-slate-300 hover:text-white transition-all" data-filter="all">Todos</button>
                <button class="filter-btn px-5 py-2 rounded-xl glass-subtle text-xs font-bold uppercase tracking-widest text-slate-300 hover:text-white transition-all" data-filter="concluido">Concluidos</button>
                <button class="filter-btn px-5 py-2 rounded-xl glass-subtle text-xs font-bold uppercase tracking-widest text-slate-300 hover:text-white transition-all" data-filter="em_desenvolvimento">Em Desenvolvimento</button>
            </div>

            <!-- Projects Grid -->
            <div id="projectsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                <?php if (empty($projetos)): ?>
                    <div class="col-span-full text-center py-24 glass-card rounded-3xl">
                        <div class="w-20 h-20 bg-slate-800/50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                            <i class="fa-solid fa-wind text-3xl text-slate-600"></i>
                        </div>
                        <p class="text-slate-300 text-xl font-bold">Projetos em breve...</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($projetos as $index => $projeto):
                        $statusClass = (strtolower($projeto['status'] ?? '') === 'concluido' || strtolower($projeto['status'] ?? '') === 'conclu\xC3\xADdo') ? 'concluido' : 'em_desenvolvimento';
                    ?>
                    <div class="project-card glass-card rounded-2xl overflow-hidden group flex flex-col reveal"
                         data-status="<?php echo $statusClass; ?>"
                         style="transition-delay: <?php echo $index * 0.1; ?>s;">

                        <!-- Image -->
                        <div class="relative h-56 sm:h-64 overflow-hidden">
                            <img src="uploads/<?php echo htmlspecialchars($projeto['foto'] ?? 'default-project.png'); ?>"
                                 alt="<?php echo htmlspecialchars($projeto['nome']); ?>"
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 group-hover:rotate-1"
                                 loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-dark-900 via-dark-900/10 to-transparent"></div>

                            <!-- Status Badge -->
                            <div class="absolute top-4 right-4 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider backdrop-blur-xl border border-white/10
                                <?php echo $statusClass === 'concluido' ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/20' : 'bg-amber-500/20 text-amber-400 border-amber-500/20'; ?>">
                                <?php echo htmlspecialchars($projeto['status'] ?? 'Em progresso'); ?>
                            </div>

                            <!-- Overlay Actions -->
                            <div class="absolute inset-0 bg-dark-900/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-3">
                                <a href="projeto_detalhes.html?id=<?php echo $projeto['id']; ?>" class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-primary hover:text-black transition-all">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex-grow flex flex-col">
                            <h3 class="text-lg font-bold text-white mb-2 group-hover:text-primary transition-colors line-clamp-1">
                                <?php echo htmlspecialchars($projeto['nome']); ?>
                            </h3>
                            <p class="text-slate-300 text-sm leading-relaxed mb-4 line-clamp-2 flex-grow">
                                <?php echo htmlspecialchars(substr($projeto['descricao'], 0, 150)); ?>
                            </p>

                            <div class="pt-4 border-t border-white/5 flex justify-between items-center">
                                <a href="projeto_detalhes.html?id=<?php echo $projeto['id']; ?>" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-primary hover:text-white transition-colors group/link">
                                    Ver Detalhes
                                    <i class="fa-solid fa-arrow-right text-[10px] group-hover/link:translate-x-1 transition-transform"></i>
                                </a>
                                <span class="text-[10px] text-slate-600 font-mono">
                                    <?php echo date('d/m/Y', strtotime($projeto['data_criacao'] ?? 'now')); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ===================== CONTATO ===================== -->
    <section id="contato" class="py-20 lg:py-32 px-4 sm:px-6">
        <div class="container mx-auto max-w-4xl">
            <div class="text-left lg:text-center mb-10 space-y-4 reveal">
                <span class="text-xs font-black uppercase tracking-[0.3em] text-secondary">Fale Comigo</span>
                <h2 class="text-4xl lg:text-6xl font-black tracking-tighter">Entre em <span class="text-gradient">Contato</span></h2>
                <div class="w-20 h-1 bg-gradient-to-r from-secondary via-primary to-accent rounded-full lg:mx-auto"></div>
            </div>

            <!-- ===================== CONTACT DOCK ANIMATION 3D (Image 2) ===================== -->
            <div class="dock-container reveal">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-900/80 border border-white/10 text-xs font-semibold text-slate-300 mb-5 shadow-lg backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse shadow-[0_0_8px_#22d3ee]"></span>
                    Conexões Rápidas • Passe o mouse ou toque para conectar
                </div>
                <div class="dock-casing" role="toolbar" aria-label="Contact Dock">
                    <ul class="dock-keys">
                        <!-- Key C: GitHub -->
                        <li class="key" style="--brand: #ffffff; --brand-icon: #111827;">
                            <a class="key_hit" href="<?php echo htmlspecialchars($github ?: 'https://github.com/fwbiodev7'); ?>" target="_blank" aria-label="GitHub">
                                <span class="key__glow"></span>
                                <span class="key__cap">
                                    <span class="key__face key__face--letter">C</span>
                                    <span class="key__face key__face--icon"><i class="fa-brands fa-github"></i></span>
                                </span>
                                <span class="key__tip">GitHub</span>
                            </a>
                        </li>

                        <!-- Key O: LinkedIn -->
                        <li class="key" style="--brand: #0a66c2; --brand-icon: #0a66c2;">
                            <a class="key_hit" href="<?php echo htmlspecialchars($linkedin ?: 'https://www.linkedin.com/in/fabio-lima-rodrigues-941336326'); ?>" target="_blank" aria-label="LinkedIn">
                                <span class="key__glow"></span>
                                <span class="key__cap">
                                    <span class="key__face key__face--letter">O</span>
                                    <span class="key__face key__face--icon"><i class="fa-brands fa-linkedin-in"></i></span>
                                </span>
                                <span class="key__tip">LinkedIn</span>
                            </a>
                        </li>

                        <!-- Key N: WhatsApp -->
                        <li class="key" style="--brand: #25d366; --brand-icon: #16a34a;">
                            <a class="key_hit" href="https://wa.me/<?php echo preg_replace('/\D/', '', $perfil['whatsapp'] ?? '5535988442138'); ?>" target="_blank" aria-label="WhatsApp">
                                <span class="key__glow"></span>
                                <span class="key__cap">
                                    <span class="key__face key__face--letter">N</span>
                                    <span class="key__face key__face--icon"><i class="fa-brands fa-whatsapp"></i></span>
                                </span>
                                <span class="key__tip">WhatsApp</span>
                            </a>
                        </li>

                        <!-- Key T: Instagram -->
                        <li class="key" style="--brand: #e1306c; --brand-icon: #e1306c;">
                            <a class="key_hit" href="<?php echo htmlspecialchars($instagram ?: 'https://instagram.com/fwbio7'); ?>" target="_blank" aria-label="Instagram">
                                <span class="key__glow"></span>
                                <span class="key__cap">
                                    <span class="key__face key__face--letter">T</span>
                                    <span class="key__face key__face--icon"><i class="fa-brands fa-instagram"></i></span>
                                </span>
                                <span class="key__tip">Instagram</span>
                            </a>
                        </li>

                        <!-- Key A: E-mail -->
                        <li class="key" style="--brand: #ea4335; --brand-icon: #ea4335;">
                            <a class="key_hit" href="mailto:<?php echo htmlspecialchars($email ?: 'zfabiobrronaldo@gmail.com'); ?>" aria-label="E-mail">
                                <span class="key__glow"></span>
                                <span class="key__cap">
                                    <span class="key__face key__face--letter">A</span>
                                    <span class="key__face key__face--icon"><i class="fa-solid fa-envelope"></i></span>
                                </span>
                                <span class="key__tip">E-mail</span>
                            </a>
                        </li>

                        <!-- Key T: Projetos / Portfólio -->
                        <li class="key" style="--brand: #8b5cf6; --brand-icon: #8b5cf6;">
                            <a class="key_hit" href="#projetos" aria-label="Projetos">
                                <span class="key__glow"></span>
                                <span class="key__cap">
                                    <span class="key__face key__face--letter">T</span>
                                    <span class="key__face key__face--icon"><i class="fa-solid fa-folder-open"></i></span>
                                </span>
                                <span class="key__tip">Projetos</span>
                            </a>
                        </li>

                        <!-- Key O: Voltar ao Topo -->
                        <li class="key" style="--brand: #38bdf8; --brand-icon: #0284c7;">
                            <a class="key_hit" href="#" aria-label="Topo">
                                <span class="key__glow"></span>
                                <span class="key__cap">
                                    <span class="key__face key__face--letter">O</span>
                                    <span class="key__face key__face--icon"><i class="fa-solid fa-arrow-up"></i></span>
                                </span>
                                <span class="key__tip">Voltar ao Topo</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-8 reveal">
                <!-- Info Side -->
                <div class="space-y-6">
                    <div class="glass-card rounded-2xl p-6 space-y-6">
                        <?php if ($email): ?>
                        <a href="mailto:<?php echo htmlspecialchars($email); ?>" class="flex items-center gap-4 p-4 rounded-2xl glass-subtle hover:border-primary/30 transition-all group">
                            <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">Email</p>
                                <span class="text-sm text-white group-hover:text-primary transition-colors"><?php echo htmlspecialchars($email); ?></span>
                            </div>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($perfil['whatsapp'])): ?>
                        <a href="https://wa.me/<?php echo preg_replace('/\D/', '', $perfil['whatsapp']); ?>" target="_blank" class="flex items-center gap-4 p-4 rounded-2xl glass-subtle hover:border-green-500/30 transition-all group">
                            <div class="w-12 h-12 rounded-xl bg-green-500/10 flex items-center justify-center text-green-500 group-hover:scale-110 transition-transform">
                                <i class="fa-brands fa-whatsapp"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">WhatsApp</p>
                                <span class="text-sm text-white group-hover:text-green-500 transition-colors">Conversar Agora</span>
                            </div>
                        </a>
                        <?php endif; ?>

                        <?php if ($linkedin): ?>
                        <a href="<?php echo htmlspecialchars($linkedin); ?>" target="_blank" class="flex items-center gap-4 p-4 rounded-2xl glass-subtle hover:border-blue-500/30 transition-all group">
                            <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-500 group-hover:scale-110 transition-transform">
                                <i class="fa-brands fa-linkedin"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-500">LinkedIn</p>
                                <span class="text-sm text-white group-hover:text-blue-500 transition-colors">Acessar Perfil</span>
                            </div>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Form Side -->
                <div class="glass-card rounded-2xl p-6">
                    <form id="contactForm" class="space-y-4">
                        <div>
                            <input type="text" name="nome" placeholder="Seu Nome" required
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-primary/50 transition-all">
                        </div>
                        <div>
                            <input type="email" name="email" placeholder="Seu Email" required
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-primary/50 transition-all">
                        </div>
                        <div>
                            <textarea name="mensagem" placeholder="Sua Mensagem" required rows="4"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-primary/50 transition-all resize-none"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-white font-bold py-3.5 rounded-xl hover:opacity-90 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i>
                            Enviar Mensagem
                        </button>
                    </form>
                    <div id="contactSuccess" class="hidden mt-4 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm text-center font-medium">
                        <i class="fa-solid fa-check-circle mr-1"></i> Mensagem enviada com sucesso!
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
