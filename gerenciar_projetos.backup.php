<?php
include 'conexao.php';

$activeTab = $_POST['tab'] ?? $_GET['tab'] ?? 'projetos';

// ===== HANDLE PROJECT CRUD =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add Project
    if (isset($_POST['nome'], $_POST['descricao'], $_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $nome = $_POST['nome'];
        $descricao = $_POST['descricao'];
        $descricao_longa = $_POST['descricao_longa'] ?? '';
        $status = $_POST['status'] ?? 'em desenvolvimento';
        $github_url = $_POST['github_url'] ?? '';
        $demo_url = $_POST['demo_url'] ?? '';
        $tecnologias = $_POST['tecnologias'] ?? '';

        $check = getimagesize($_FILES['imagem']['tmp_name']);
        if ($check !== false) {
            $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $imagem = uniqid('proj_', true) . '.' . $ext;
            $destino = "uploads/$imagem";
            if (!is_dir('uploads')) mkdir('uploads', 0755, true);
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                $stmt = $pdo->prepare("INSERT INTO projetos (nome, descricao, descricao_longa, foto, status, github_url, demo_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nome, $descricao, $descricao_longa, $imagem, $status, $github_url, $demo_url]);
                $projId = $pdo->lastInsertId();

                // Save technologies
                if (!empty($tecnologias)) {
                    $tags = array_filter(array_map('trim', explode(',', $tecnologias)));
                    $stmtTech = $pdo->prepare("INSERT INTO projeto_tecnologias (projeto_id, tecnologia) VALUES (?, ?)");
                    foreach ($tags as $tag) {
                        $stmtTech->execute([$projId, $tag]);
                    }
                }
            }
        }
    }
    // Delete Project
    elseif (isset($_POST['excluir_id'])) {
        $id = $_POST['excluir_id'];
        $stmt = $pdo->prepare("SELECT foto FROM projetos WHERE id = ?");
        $stmt->execute([$id]);
        $projeto = $stmt->fetch();
        if ($projeto) {
            $imagemPath = "uploads/" . $projeto['foto'];
            if (file_exists($imagemPath)) unlink($imagemPath);
            $pdo->prepare("DELETE FROM projetos WHERE id = ?")->execute([$id]);
        }
    }
    // Delete Skill
    elseif (isset($_POST['excluir_skill'])) {
        $pdo->prepare("DELETE FROM habilidades WHERE id = ?")->execute([$_POST['excluir_skill']]);
    }
    // Add/Update Skill
    elseif (isset($_POST['skill_nome'])) {
        if (!empty($_POST['skill_id'])) {
            // Update
            $stmt = $pdo->prepare("UPDATE habilidades SET nome = ?, nivel = ?, categoria = ?, icon = ?, ordem = ? WHERE id = ?");
            $stmt->execute([
                $_POST['skill_nome'],
                (int)($_POST['skill_nivel'] ?? 80),
                $_POST['skill_categoria'] ?? 'frontend',
                $_POST['skill_icon'] ?? 'fa-code',
                (int)($_POST['skill_ordem'] ?? 0),
                $_POST['skill_id']
            ]);
        } else {
            // Add
            $stmt = $pdo->prepare("INSERT INTO habilidades (nome, nivel, categoria, icon, ordem) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['skill_nome'],
                (int)($_POST['skill_nivel'] ?? 80),
                $_POST['skill_categoria'] ?? 'frontend',
                $_POST['skill_icon'] ?? 'fa-code',
                (int)($_POST['skill_ordem'] ?? 0)
            ]);
        }
    }
    // Delete Experience
    elseif (isset($_POST['excluir_exp'])) {
        $pdo->prepare("DELETE FROM experiencias WHERE id = ?")->execute([$_POST['excluir_exp']]);
    }
    // Add/Update Experience
    elseif (isset($_POST['exp_titulo'])) {
        if (!empty($_POST['exp_id'])) {
            // Update
            $stmt = $pdo->prepare("UPDATE experiencias SET titulo = ?, subtitulo = ?, periodo = ?, descricao = ?, ordem = ? WHERE id = ?");
            $stmt->execute([
                $_POST['exp_titulo'],
                $_POST['exp_subtitulo'],
                $_POST['exp_periodo'],
                $_POST['exp_descricao'],
                (int)($_POST['exp_ordem'] ?? 0),
                $_POST['exp_id']
            ]);
        } else {
            // Add
            $stmt = $pdo->prepare("INSERT INTO experiencias (titulo, subtitulo, periodo, descricao, ordem) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['exp_titulo'],
                $_POST['exp_subtitulo'],
                $_POST['exp_periodo'],
                $_POST['exp_descricao'],
                (int)($_POST['exp_ordem'] ?? 0)
            ]);
        }
    }

    header("Location: gerenciar_projetos.php?tab=" . ($activeTab ?? 'projetos'));
    exit;
}

$projetos = $pdo->query("SELECT * FROM projetos ORDER BY id DESC")->fetchAll();
$habilidades = $pdo->query("SELECT * FROM habilidades ORDER BY ordem ASC")->fetchAll();
$experiencias = $pdo->query("SELECT * FROM experiencias ORDER BY ordem ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Painel Admin | <?php echo htmlspecialchars($nome_perfil ?? 'Portfolio'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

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
        body { background-color: #030712; color: #f3f4f6; }
        .glass { background: rgba(15,23,42,0.4); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.05); }
        .text-gradient { background: linear-gradient(135deg, #38bdf8, #8b5cf6); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #030712; }
        ::-webkit-scrollbar-thumb { background: #312e81; border-radius: 10px; }
        .tab-active { background: linear-gradient(135deg, #38bdf8, #8b5cf6); color: #000; font-weight: 700; border-color: transparent; }
        .form-input { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 12px 16px; color: #fff; font-size: 14px; outline: none; transition: border-color 0.3s; }
        .form-input:focus { border-color: rgba(56,189,248,0.5); }
        .form-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #94a3b8; margin-bottom: 6px; display: block; }
        .btn-primary { width: 100%; background: linear-gradient(135deg, #38bdf8, #8b5cf6); color: #000; font-weight: 700; padding: 14px; border-radius: 12px; transition: all 0.3s; cursor: pointer; }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
        
        /* Side Menu Styles */
        #side-menu-exp { transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .side-menu-open { transform: translateX(0) !important; }
        .overlay-open { opacity: 1 !important; pointer-events: auto !important; }
    </style>

    <script>
        function openExpMenu(data = null) {
            const menu = document.getElementById('side-menu-exp');
            const overlay = document.getElementById('side-menu-overlay');
            const title = document.getElementById('exp-menu-title');
            
            // Fill form if data is provided
            document.getElementById('exp_id').value = data ? data.id : '';
            document.getElementById('exp_titulo').value = data ? data.titulo : '';
            document.getElementById('exp_subtitulo').value = data ? data.subtitulo : '';
            document.getElementById('exp_periodo').value = data ? data.periodo : '';
            document.getElementById('exp_descricao').value = data ? data.descricao : '';
            document.getElementById('exp_ordem').value = data ? data.ordem : 0;
            
            title.innerText = data ? 'Editar Experiência' : 'Nova Experiência';
            
            menu.classList.add('side-menu-open');
            overlay.classList.add('overlay-open');
            document.body.style.overflow = 'hidden';
        }

        function closeExpMenu() {
            const menu = document.getElementById('side-menu-exp');
            const overlay = document.getElementById('side-menu-overlay');
            
            menu.classList.remove('side-menu-open');
            overlay.classList.remove('overlay-open');
            document.body.style.overflow = 'auto';
        }

        function openSkillMenu(data = null) {
            const menu = document.getElementById('side-menu-skill');
            const overlay = document.getElementById('side-menu-overlay');
            const title = document.getElementById('skill-menu-title');
            
            document.getElementById('skill_id').value = data ? data.id : '';
            document.getElementById('skill_nome_field').value = data ? data.nome : '';
            document.getElementById('skill_nivel_field').value = data ? data.nivel : 80;
            document.getElementById('skill_categoria_field').value = data ? data.categoria : 'frontend';
            document.getElementById('skill_icon_field').value = data ? data.icon : 'fa-code';
            document.getElementById('skill_ordem_field').value = data ? data.ordem : 0;
            
            title.innerText = data ? 'Editar Habilidade' : 'Nova Habilidade';
            
            menu.classList.add('side-menu-open');
            overlay.classList.add('overlay-open');
            document.body.style.overflow = 'hidden';
        }

        function closeSkillMenu() {
            const menu = document.getElementById('side-menu-skill');
            const overlay = document.getElementById('side-menu-overlay');
            
            menu.classList.remove('side-menu-open');
            overlay.classList.remove('overlay-open');
            document.body.style.overflow = 'auto';
        }

        function closeAllMenus() {
            closeExpMenu();
            closeSkillMenu();
        }
    </script>
</head>
<body class="antialiased font-sans min-h-screen">

    <!-- Background -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute top-[-10%] right-[-10%] w-[40%] h-[40%] bg-sky-600/8 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[40%] h-[40%] bg-violet-600/5 rounded-full blur-[120px]"></div>
    </div>

    <!-- Nav -->
    <nav class="fixed top-0 left-0 right-0 z-50 px-4 sm:px-6 py-3">
        <div class="container mx-auto flex justify-between items-center bg-black/60 backdrop-blur-xl border border-white/10 rounded-2xl px-4 sm:px-6 py-3">
            <a href="index.php" class="flex items-center gap-2 group">
                <div class="w-8 h-8 bg-gradient-to-br from-primary to-secondary rounded-lg flex items-center justify-center text-black font-black">
                    <i class="fa-solid fa-arrow-left text-sm"></i>
                </div>
                <span class="text-white font-bold hidden sm:inline">Voltar</span>
            </a>
            <h1 class="text-white font-black text-lg tracking-tighter">ADMIN <span class="text-gradient">PANEL</span></h1>
            
            <div class="flex items-center gap-2">
                <a href="export_json.php?redirect=1" class="px-4 py-2 rounded-xl bg-primary/10 hover:bg-primary/20 text-primary text-xs font-bold border border-primary/20 transition-all flex items-center gap-2 group">
                    <i class="fa-solid fa-sync group-hover:rotate-180 transition-transform duration-500"></i>
                    Sincronizar GitHub
                </a>
                <a href="index.html" target="_blank" class="w-10 h-10 rounded-xl bg-white/5 hover:bg-white/10 text-white flex items-center justify-center border border-white/10 transition-all" title="Ver Site Estático">
                    <i class="fa-solid fa-rocket text-xs"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- Tabs -->
    <main class="container mx-auto pt-28 pb-12 px-4 sm:px-6">
        <div class="flex flex-wrap gap-3 mb-8 justify-center">
            <a href="?tab=projetos" class="px-5 py-2.5 rounded-xl glass text-xs font-bold uppercase tracking-widest transition-all <?php echo $activeTab === 'projetos' ? 'tab-active' : 'text-slate-400 hover:text-white'; ?>">
                <i class="fa-solid fa-folder mr-1"></i> Projetos
            </a>
            <a href="?tab=skills" class="px-5 py-2.5 rounded-xl glass text-xs font-bold uppercase tracking-widest transition-all <?php echo $activeTab === 'skills' ? 'tab-active' : 'text-slate-400 hover:text-white'; ?>">
                <i class="fa-solid fa-layer-group mr-1"></i> Habilidades
            </a>
            <a href="?tab=experiencias" class="px-5 py-2.5 rounded-xl glass text-xs font-bold uppercase tracking-widest transition-all <?php echo $activeTab === 'experiencias' ? 'tab-active' : 'text-slate-400 hover:text-white'; ?>">
                <i class="fa-solid fa-briefcase mr-1"></i> Experiencias
            </a>
        </div>

        <!-- ===== PROJETOS TAB ===== -->
        <?php if ($activeTab === 'projetos'): ?>
        <div class="grid lg:grid-cols-12 gap-8">
            <?php if (isset($_GET['exported'])): ?>
            <div class="mb-8 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center gap-3 animate-fade-in">
                <i class="fa-solid fa-check-circle"></i>
                <span class="text-sm font-medium">Site estático atualizado com sucesso para o GitHub!</span>
            </div>
            <?php endif; ?>
            <!-- Add Form -->
            <div class="lg:col-span-4">
                <div class="glass rounded-2xl p-6 sticky top-28">
                    <h2 class="text-xl font-black text-white mb-6 uppercase tracking-tighter flex items-center gap-2">
                        <i class="fa-solid fa-plus text-primary"></i> Novo Projeto
                    </h2>
                    <form method="POST" enctype="multipart/form-data" class="space-y-4">
                        <input type="hidden" name="tab" value="projetos">
                        <div>
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" placeholder="Nome do projeto" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Descricao Curta</label>
                            <textarea name="descricao" placeholder="Descricao resumida..." required rows="2" class="form-input resize-none"></textarea>
                        </div>
                        <div>
                            <label class="form-label">Descricao Longa (opcional)</label>
                            <textarea name="descricao_longa" placeholder="Descricao detalhada para pagina de detalhes..." rows="3" class="form-input resize-none"></textarea>
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select name="status" class="form-input appearance-none cursor-pointer">
                                <option value="em desenvolvimento">Em desenvolvimento</option>
                                <option value="concluido">Concluido</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">GitHub URL (opcional)</label>
                            <input type="url" name="github_url" placeholder="https://github.com/..." class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Demo URL (opcional)</label>
                            <input type="url" name="demo_url" placeholder="https://..." class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Tecnologias (separadas por virgula)</label>
                            <input type="text" name="tecnologias" placeholder="PHP, SQLite, Tailwind" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Imagem de Capa</label>
                            <label class="relative w-full h-24 bg-white/5 border-2 border-dashed border-white/10 rounded-xl flex flex-col items-center justify-center gap-1 hover:bg-white/10 hover:border-primary/30 transition-all cursor-pointer">
                                <i class="fa-solid fa-cloud-arrow-up text-xl text-slate-500"></i>
                                <span class="text-[10px] text-slate-500">Selecionar imagem</span>
                                <input type="file" name="imagem" accept="image/*" required class="absolute inset-0 opacity-0 cursor-pointer">
                            </label>
                        </div>
                        <button type="submit" class="btn-primary flex items-center justify-center gap-2">
                            <i class="fa-solid fa-plus"></i> ADICIONAR
                        </button>
                    </form>
                </div>
            </div>

            <!-- Project List -->
            <div class="lg:col-span-8">
                <h2 class="text-2xl font-black text-white tracking-tighter uppercase mb-6">
                    Projetos <span class="text-gradient">(<?php echo count($projetos); ?>)</span>
                </h2>

                <?php if (empty($projetos)): ?>
                <div class="glass p-12 rounded-2xl text-center">
                    <i class="fa-solid fa-folder-open text-4xl text-slate-600 mb-4"></i>
                    <p class="text-slate-500 font-medium">Nenhum projeto ainda. Adicione o primeiro!</p>
                </div>
                <?php else: ?>
                <div class="grid sm:grid-cols-2 gap-5">
                    <?php foreach ($projetos as $p):
                        $techStmt = $pdo->prepare("SELECT tecnologia FROM projeto_tecnologias WHERE projeto_id = ?");
                        $techStmt->execute([$p['id']]);
                        $techs = $techStmt->fetchAll(PDO::FETCH_COLUMN);
                    ?>
                    <div class="glass rounded-xl overflow-hidden group hover:border-primary/20 transition-all">
                        <div class="aspect-video relative overflow-hidden">
                            <img src="uploads/<?= htmlspecialchars($p['foto']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute top-3 left-3">
                                <span class="px-2 py-1 rounded-full bg-black/60 backdrop-blur-md text-[9px] font-black uppercase text-primary tracking-wider">
                                    <?= htmlspecialchars($p['status']) ?>
                                </span>
                            </div>
                            <div class="absolute bottom-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                <span class="px-2 py-1 rounded bg-black/50 backdrop-blur text-[9px] text-slate-300 font-mono">
                                    <?= date('d/m/Y', strtotime($p['data_criacao'])) ?>
                                </span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-base font-bold text-white mb-1"><?= htmlspecialchars($p['nome']) ?></h3>
                            <p class="text-slate-400 text-xs line-clamp-2 mb-3"><?= htmlspecialchars($p['descricao']) ?></p>

                            <?php if (!empty($techs)): ?>
                            <div class="flex flex-wrap gap-1 mb-3">
                                <?php foreach ($techs as $t): ?>
                                <span class="px-2 py-0.5 rounded bg-white/5 text-[9px] text-slate-400 border border-white/5"><?= htmlspecialchars($t) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <div class="flex gap-2">
                                <a href="editar_projeto.php?id=<?= $p['id'] ?>" class="flex-1 py-2 rounded-lg bg-primary/10 hover:bg-primary text-primary hover:text-black border border-primary/20 text-[10px] font-black uppercase tracking-wider transition-all text-center">
                                    <i class="fa-solid fa-pencil mr-1"></i> Editar
                                </a>
                                <form method="POST" onsubmit="return confirm('Excluir este projeto?');" class="flex-1">
                                    <input type="hidden" name="tab" value="projetos">
                                    <input type="hidden" name="excluir_id" value="<?= $p['id'] ?>">
                                    <button class="w-full py-2 rounded-lg bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/20 text-[10px] font-black uppercase tracking-wider transition-all">
                                        <i class="fa-solid fa-trash mr-1"></i> Excluir
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- ===== SKILLS TAB ===== -->
        <?php if ($activeTab === 'skills'): ?>
        <div class="max-w-5xl mx-auto space-y-6">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-black text-white tracking-tighter uppercase">
                    Habilidades <span class="text-gradient">(<?php echo count($habilidades); ?>)</span>
                </h2>
                <button onclick="openSkillMenu()" class="px-5 py-2.5 rounded-xl bg-primary text-black font-black text-xs uppercase tracking-wider hover:opacity-90 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Adicionar
                </button>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($habilidades as $sk): ?>
                <div class="glass rounded-xl p-5 group hover:border-primary/20 transition-all">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center text-primary">
                                <i class="fa-solid <?php echo htmlspecialchars($sk['icon'] ?? 'fa-code'); ?>"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-white text-sm"><?php echo htmlspecialchars($sk['nome']); ?></h3>
                                <span class="text-[10px] text-slate-500 uppercase font-bold tracking-wider"><?php echo htmlspecialchars($sk['categoria']); ?></span>
                            </div>
                        </div>
                        <div class="flex gap-1">
                            <button onclick='openSkillMenu(<?php echo json_encode($sk); ?>)' class="w-8 h-8 rounded-lg bg-primary/10 hover:bg-primary text-primary hover:text-black flex items-center justify-center transition-all opacity-100 sm:opacity-0 sm:group-hover:opacity-100">
                                <i class="fa-solid fa-pencil text-xs"></i>
                            </button>
                            <form method="POST">
                                <input type="hidden" name="tab" value="skills">
                                <input type="hidden" name="excluir_skill" value="<?php echo $sk['id']; ?>">
                                <button type="submit" class="w-8 h-8 rounded-lg bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white flex items-center justify-center transition-all opacity-100 sm:opacity-0 sm:group-hover:opacity-100">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="h-1.5 bg-white/5 rounded-full overflow-hidden mb-1">
                        <div class="h-full bg-gradient-to-r from-primary to-secondary rounded-full transition-all duration-1000" style="width: <?php echo (int)$sk['nivel']; ?>%"></div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[10px] text-slate-500 font-mono">Nível</span>
                        <span class="text-[10px] text-slate-400 font-mono"><?php echo (int)$sk['nivel']; ?>%</span>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if (empty($habilidades)): ?>
                <div class="col-span-full glass p-12 rounded-2xl text-center">
                    <i class="fa-solid fa-layer-group text-4xl text-slate-600 mb-4"></i>
                    <p class="text-slate-500 font-medium">Nenhuma habilidade cadastrada. Adicione sua primeira skill!</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- ===== EXPERIENCIAS TAB ===== -->
        <?php if ($activeTab === 'experiencias'): ?>
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-black text-white tracking-tighter uppercase">
                    Experiencias <span class="text-gradient">(<?php echo count($experiencias); ?>)</span>
                </h2>
                <button onclick="openExpMenu()" class="px-5 py-2.5 rounded-xl bg-primary text-black font-black text-xs uppercase tracking-wider hover:opacity-90 transition-all flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Adicionar
                </button>
            </div>

            <div class="grid gap-4">
                <?php foreach ($experiencias as $exp): ?>
                <div class="glass rounded-xl p-6 group flex items-start gap-4 hover:border-primary/20 transition-all">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="px-3 py-1 rounded-full bg-primary/10 text-primary text-[10px] font-black uppercase tracking-wider">
                                <?php echo htmlspecialchars($exp['periodo']); ?>
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-white"><?php echo htmlspecialchars($exp['titulo']); ?></h3>
                        <p class="text-sm text-secondary font-medium mb-2"><?php echo htmlspecialchars($exp['subtitulo']); ?></p>
                        <p class="text-sm text-slate-400 leading-relaxed"><?php echo htmlspecialchars($exp['descricao']); ?></p>
                    </div>
                    <div class="flex flex-col gap-2">
                        <button onclick='openExpMenu(<?php echo json_encode($exp); ?>)' class="w-9 h-9 rounded-lg bg-primary/10 hover:bg-primary text-primary hover:text-black flex items-center justify-center transition-all flex-shrink-0">
                            <i class="fa-solid fa-pencil text-sm"></i>
                        </button>
                        <form method="POST" onsubmit="return confirm('Excluir esta experiencia?');">
                            <input type="hidden" name="tab" value="experiencias">
                            <input type="hidden" name="excluir_exp" value="<?php echo $exp['id']; ?>">
                            <button class="w-9 h-9 rounded-lg bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white flex items-center justify-center transition-all flex-shrink-0">
                                <i class="fa-solid fa-trash text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($experiencias)): ?>
            <div class="glass p-12 rounded-2xl text-center">
                <i class="fa-solid fa-briefcase text-4xl text-slate-600 mb-4"></i>
                <p class="text-slate-500 font-medium">Nenhuma experiencia cadastrada. Comece adicionando uma!</p>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </main>

    <!-- Side Menu for Experiences -->
    <div id="side-menu-exp" class="fixed inset-y-0 right-0 w-full sm:w-[450px] bg-[#030712] border-l border-white/10 z-[60] transform translate-x-full transition-transform duration-300 ease-in-out glass">
        <div class="h-full flex flex-col p-8">
            <div class="flex items-center justify-between mb-10">
                <h2 id="exp-menu-title" class="text-2xl font-black text-white uppercase tracking-tighter">Nova Experiência</h2>
                <button onclick="closeExpMenu()" class="w-10 h-10 rounded-full flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form method="POST" class="space-y-6 flex-1 overflow-y-auto pr-4 custom-scrollbar">
                <input type="hidden" name="tab" value="experiencias">
                <input type="hidden" name="exp_id" id="exp_id">
                <div>
                    <label class="form-label">Título / Cargo</label>
                    <input type="text" name="exp_titulo" id="exp_titulo" required class="form-input" placeholder="Ex: Desenvolvedor Full Stack">
                </div>
                <div>
                    <label class="form-label">Subtítulo / Empresa</label>
                    <input type="text" name="exp_subtitulo" id="exp_subtitulo" required class="form-input" placeholder="Ex: Tech Solutions Inc.">
                </div>
                <div>
                    <label class="form-label">Período</label>
                    <input type="text" name="exp_periodo" id="exp_periodo" required class="form-input" placeholder="Ex: Jan 2023 - Presente">
                </div>
                <div>
                    <label class="form-label">Descrição</label>
                    <textarea name="exp_descricao" id="exp_descricao" required rows="8" class="form-input resize-none" placeholder="Descreva suas principais conquistas e responsabilidades..."></textarea>
                </div>
                <div>
                    <label class="form-label">Ordem</label>
                    <input type="number" name="exp_ordem" id="exp_ordem" value="0" class="form-input">
                </div>
                
                <div class="pt-6 pb-4">
                    <button type="submit" class="btn-primary w-full shadow-lg shadow-primary/20">
                        SALVAR EXPERIÊNCIA
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Side Menu for Skills -->
    <div id="side-menu-skill" class="fixed inset-y-0 right-0 w-full sm:w-[450px] bg-[#030712] border-l border-white/10 z-[60] transform translate-x-full transition-transform duration-300 ease-in-out glass">
        <div class="h-full flex flex-col p-8">
            <div class="flex items-center justify-between mb-10">
                <h2 id="skill-menu-title" class="text-2xl font-black text-white uppercase tracking-tighter">Nova Habilidade</h2>
                <button onclick="closeSkillMenu()" class="w-10 h-10 rounded-full flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            
            <form method="POST" class="space-y-6 flex-1 overflow-y-auto pr-4 custom-scrollbar">
                <input type="hidden" name="tab" value="skills">
                <input type="hidden" name="skill_id" id="skill_id">
                <div>
                    <label class="form-label">Nome da Habilidade</label>
                    <input type="text" name="skill_nome" id="skill_nome_field" required class="form-input" placeholder="Ex: React, PHP, Figma">
                </div>
                <div>
                    <label class="form-label">Nível (0-100)</label>
                    <input type="number" name="skill_nivel" id="skill_nivel_field" min="0" max="100" value="80" class="form-input">
                </div>
                <div>
                    <label class="form-label">Categoria</label>
                    <select name="skill_categoria" id="skill_categoria_field" class="form-input appearance-none cursor-pointer">
                        <option value="frontend">Frontend</option>
                        <option value="backend">Backend</option>
                        <option value="tools">Ferramentas</option>
                        <option value="design">Design</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Ícone (FontAwesome class)</label>
                    <div class="flex gap-3">
                        <input type="text" name="skill_icon" id="skill_icon_field" value="fa-code" class="form-input font-mono text-sm" placeholder="fa-code">
                        <div class="w-12 h-12 rounded-xl bg-white/5 flex items-center justify-center text-primary flex-shrink-0 border border-white/10">
                            <i id="skill-icon-preview" class="fa-solid fa-code text-xl"></i>
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-2 italic">Dica: Use classes do FontAwesome 6 (ex: fa-brands fa-js)</p>
                </div>
                <div>
                    <label class="form-label">Ordem de Exibição</label>
                    <input type="number" name="skill_ordem" id="skill_ordem_field" value="0" class="form-input">
                </div>
                
                <div class="pt-6 pb-4">
                    <button type="submit" class="btn-primary w-full shadow-lg shadow-primary/20">
                        SALVAR HABILIDADE
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Overlay -->
    <div id="side-menu-overlay" onclick="closeAllMenus()" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[55] opacity-0 pointer-events-none transition-opacity duration-300"></div>

    <script>
        // Icon preview update
        document.getElementById('skill_icon_field')?.addEventListener('input', (e) => {
            const preview = document.getElementById('skill-icon-preview');
            if (preview) {
                preview.className = `fa-solid ${e.target.value}`;
            }
        });
    </script>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(56,189,248,0.3); }
    </style>
</body>
</html>
