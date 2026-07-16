<?php
include 'conexao.php';

$activeTab = $_POST['tab'] ?? $_GET['tab'] ?? 'perfil';

// ===== HANDLE PROJECT CRUD =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') { if (isset($_POST['salvar_perfil'])) {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $subtitulo = $_POST['subtitulo'] ?? 'Desenvolvedor Full Stack';
    $github = $_POST['github'] ?? '';
    $instagram = $_POST['instagram'] ?? '';
    $linkedin = $_POST['linkedin'] ?? '';
    $email = $_POST['email'] ?? '';
    $whatsapp = $_POST['whatsapp'] ?? '';

    if (!is_dir('uploads')) mkdir('uploads', 0755, true);

    $foto = $_FILES['foto']['name'];

    if (!empty($foto) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($foto, PATHINFO_EXTENSION);
        $nomeArquivo = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
        $caminho = 'uploads/' . $nomeArquivo;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminho)) {
            $sql = "UPDATE perfil SET nome=?, descricao=?, subtitulo=?, foto=?, github=?, instagram=?, linkedin=?, email=?, whatsapp=? WHERE id=1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $descricao, $subtitulo, $nomeArquivo, $github, $instagram, $linkedin, $email, $whatsapp]);
        }
    } else {
        $sql = "UPDATE perfil SET nome=?, descricao=?, subtitulo=?, github=?, instagram=?, linkedin=?, email=?, whatsapp=? WHERE id=1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $descricao, $subtitulo, $github, $instagram, $linkedin, $email, $whatsapp]);
    }} else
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

                // Save extra images
                if (isset($_FILES['imagens_extras'])) {
                    $total_extras = count($_FILES['imagens_extras']['name']);
                    $stmtImg = $pdo->prepare("INSERT INTO projeto_imagens (projeto_id, imagem) VALUES (?, ?)");
                    for ($i = 0; $i < $total_extras; $i++) {
                        if ($_FILES['imagens_extras']['error'][$i] === UPLOAD_ERR_OK) {
                            $extExtra = pathinfo($_FILES['imagens_extras']['name'][$i], PATHINFO_EXTENSION);
                            $imagemExtra = uniqid('proj_extra_', true) . '.' . $extExtra;
                            $destinoExtra = "uploads/$imagemExtra";
                            if (move_uploaded_file($_FILES['imagens_extras']['tmp_name'][$i], $destinoExtra)) {
                                $stmtImg->execute([$projId, $imagemExtra]);
                            }
                        }
                    }
                }
            }
        }
    }
    // Update Project
    elseif (isset($_POST['proj_nome'])) {
        $id = $_POST['proj_id'] ?? null;
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM projetos WHERE id = ?");
            $stmt->execute([$id]);
            $projeto = $stmt->fetch();
            if ($projeto) {
                $nome = $_POST['proj_nome'];
                $descricao = $_POST['proj_descricao'];
                $descricao_longa = $_POST['proj_descricao_longa'] ?? '';
                $status = $_POST['proj_status'] ?? 'em desenvolvimento';
                $github_url = $_POST['proj_github_url'] ?? '';
                $demo_url = $_POST['proj_demo_url'] ?? '';
                $tecnologiasInput = $_POST['proj_tecnologias'] ?? '';
                $imagem_atual = $projeto['foto'];

                if (isset($_FILES['proj_imagem']) && $_FILES['proj_imagem']['error'] === UPLOAD_ERR_OK) {
                    $check = getimagesize($_FILES['proj_imagem']['tmp_name']);
                    if ($check !== false) {
                        $ext = pathinfo($_FILES['proj_imagem']['name'], PATHINFO_EXTENSION);
                        $nova_imagem = uniqid('proj_', true) . '.' . $ext;
                        $destino = "uploads/$nova_imagem";
                        if (!is_dir('uploads')) mkdir('uploads', 0755, true);
                        if (move_uploaded_file($_FILES['proj_imagem']['tmp_name'], $destino)) {
                            if (file_exists("uploads/$imagem_atual")) unlink("uploads/$imagem_atual");
                            $imagem_atual = $nova_imagem;
                        }
                    }
                }

                $stmt = $pdo->prepare("UPDATE projetos SET nome=?, descricao=?, descricao_longa=?, foto=?, status=?, github_url=?, demo_url=? WHERE id=?");
                $stmt->execute([$nome, $descricao, $descricao_longa, $imagem_atual, $status, $github_url, $demo_url, $id]);

                $pdo->prepare("DELETE FROM projeto_tecnologias WHERE projeto_id = ?")->execute([$id]);
                if (!empty($tecnologiasInput)) {
                    $tags = array_filter(array_map('trim', explode(',', $tecnologiasInput)));
                    $stmtTech = $pdo->prepare("INSERT INTO projeto_tecnologias (projeto_id, tecnologia) VALUES (?, ?)");
                    foreach ($tags as $tag) {
                        $stmtTech->execute([$id, $tag]);
                    }
                }

                // Save new extra images during update
                if (isset($_FILES['proj_imagens_extras'])) {
                    $total_extras = count($_FILES['proj_imagens_extras']['name']);
                    $stmtImg = $pdo->prepare("INSERT INTO projeto_imagens (projeto_id, imagem) VALUES (?, ?)");
                    for ($i = 0; $i < $total_extras; $i++) {
                        if ($_FILES['proj_imagens_extras']['error'][$i] === UPLOAD_ERR_OK) {
                            $extExtra = pathinfo($_FILES['proj_imagens_extras']['name'][$i], PATHINFO_EXTENSION);
                            $imagemExtra = uniqid('proj_extra_', true) . '.' . $extExtra;
                            $destinoExtra = "uploads/$imagemExtra";
                            if (move_uploaded_file($_FILES['proj_imagens_extras']['tmp_name'][$i], $destinoExtra)) {
                                $stmtImg->execute([$id, $imagemExtra]);
                            }
                        }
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
            
            // Delete extra images from filesystem
            $stmtImg = $pdo->prepare("SELECT imagem FROM projeto_imagens WHERE projeto_id = ?");
            $stmtImg->execute([$id]);
            $imagens_extras = $stmtImg->fetchAll();
            foreach ($imagens_extras as $img) {
                $imgPath = "uploads/" . $img['imagem'];
                if (file_exists($imgPath)) unlink($imgPath);
            }
            // Cascade delete handles DB removal

            $pdo->prepare("DELETE FROM projetos WHERE id = ?")->execute([$id]);
        }
    }
    // Delete Extra Image specifically
    elseif (isset($_POST['excluir_imagem_id'])) {
        $imgId = $_POST['excluir_imagem_id'];
        $stmt = $pdo->prepare("SELECT imagem FROM projeto_imagens WHERE id = ?");
        $stmt->execute([$imgId]);
        $imagem = $stmt->fetch();
        if ($imagem) {
            $imgPath = "uploads/" . $imagem['imagem'];
            if (file_exists($imgPath)) unlink($imgPath);
            $pdo->prepare("DELETE FROM projeto_imagens WHERE id = ?")->execute([$imgId]);
        }
        // stay on same tab (projects)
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

    header("Location: paineladm.php?tab=" . ($activeTab ?? 'projetos'));
    exit;
}

$perfil = $pdo->query("SELECT * FROM perfil WHERE id=1")->fetch();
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
    <link rel="stylesheet" href="assets/css/output.css">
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

        function openProjectMenu(data) {
            const menu = document.getElementById('side-menu-proj');
            const overlay = document.getElementById('side-menu-overlay');
            const title = document.getElementById('proj-menu-title');

            document.getElementById('proj_id').value = data.id;
            document.getElementById('proj_nome_field').value = data.nome;
            document.getElementById('proj_descricao_field').value = data.descricao;
            document.getElementById('proj_descricao_longa_field').value = data.descricao_longa || '';
            document.getElementById('proj_github_url_field').value = data.github_url || '';
            document.getElementById('proj_demo_url_field').value = data.demo_url || '';
            document.getElementById('proj_tecnologias_field').value = data.tecnologias || '';

            const statusField = document.getElementById('proj_status_field');
            const status = (data.status || '').toLowerCase();
            statusField.value = (status === 'concluido' || status === 'concluído') ? 'concluido' : 'em desenvolvimento';

            const preview = document.getElementById('proj-preview');
            if (preview) preview.src = 'uploads/' + data.foto;

            const extraContainer = document.getElementById('proj_imagens_extras_container');
            if (extraContainer) {
                extraContainer.innerHTML = '';
                if (data.imagens_extras && data.imagens_extras.length > 0) {
                    data.imagens_extras.forEach(img => {
                        extraContainer.innerHTML += `
                            <div class="relative group rounded-lg overflow-hidden border border-white/10 aspect-square">
                                <img src="uploads/${img.imagem}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-sm">
                                    <button type="button" onclick="deleteExtraImage(${img.id})" class="w-8 h-8 rounded-full bg-red-500/20 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    extraContainer.innerHTML = '<p class="text-xs text-slate-500 col-span-3">Nenhuma imagem extra.</p>';
                }
            }

            title.innerText = 'Editar Projeto';

            menu.classList.add('side-menu-open');
            overlay.classList.add('overlay-open');
            document.body.style.overflow = 'hidden';
        }

        function closeProjectMenu() {
            const menu = document.getElementById('side-menu-proj');
            const overlay = document.getElementById('side-menu-overlay');

            menu.classList.remove('side-menu-open');
            overlay.classList.remove('overlay-open');
            document.body.style.overflow = 'auto';
        }

        function deleteExtraImage(imgId) {
            if(confirm('Tem certeza que deseja excluir esta imagem?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="tab" value="projetos">
                    <input type="hidden" name="excluir_imagem_id" value="${imgId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function previewImage(input) { if (input.files && input.files[0]) { const reader = new FileReader(); reader.onload = (e) => { document.getElementById('preview').src = e.target.result; }; reader.readAsDataURL(input.files[0]); } }
        function previewProjectImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => { document.getElementById('proj-preview').src = e.target.result; };
                reader.readAsDataURL(input.files[0]);
            }
        }
        function closeAllMenus() {
            closeExpMenu();
            closeSkillMenu();
            closeProjectMenu();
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
                <a href="exportar_html.php?redirect=1" class="px-4 py-2 rounded-xl bg-primary/10 hover:bg-primary/20 text-primary text-xs font-bold border border-primary/20 transition-all flex items-center gap-2 group">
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
            <a href="?tab=perfil" class="px-5 py-2.5 rounded-xl glass text-xs font-bold uppercase tracking-widest transition-all <?php echo $activeTab === 'perfil' ? 'tab-active' : 'text-slate-400 hover:text-white'; ?>"><i class="fa-solid fa-user mr-1"></i> Perfil</a>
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

        <!-- ===== PERFIL TAB ===== --> <?php if ($activeTab === 'perfil'): ?><div class="max-w-xl mx-auto glass p-6 sm:p-10 rounded-2xl border border-white/10"><form method="POST" enctype="multipart/form-data" class="space-y-5"><input type="hidden" name="tab" value="perfil"><input type="hidden" name="salvar_perfil" value="1">
                <!-- Photo -->
                <div class="flex flex-col items-center mb-4">
                    <div class="relative group">
                        <div class="w-28 h-28 rounded-2xl overflow-hidden border-2 border-white/10 group-hover:border-primary/50 transition-all">
                            <img id="preview" src="uploads/<?= htmlspecialchars($perfil['foto'] ?? 'default-avatar.png') ?>" class="w-full h-full object-cover">
                        </div>
                        <label class="absolute -bottom-2 -right-2 w-9 h-9 bg-gradient-to-r from-primary to-secondary rounded-lg flex items-center justify-center text-black cursor-pointer shadow-lg hover:scale-110 transition-all">
                            <i class="fa-solid fa-camera text-sm"></i>
                            <input type="file" name="foto" accept="image/*" class="hidden" onchange="previewImage(this)">
                        </label>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="form-label">Nome de Exibicao</label>
                        <input type="text" name="nome" value="<?= htmlspecialchars($perfil['nome'] ?? '') ?>" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Subtitulo / Cargo</label>
                        <input type="text" name="subtitulo" value="<?= htmlspecialchars($perfil['subtitulo'] ?? '') ?>" placeholder="Ex: Desenvolvedor Full Stack" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Biografia</label>
                        <textarea name="descricao" rows="3" class="form-input resize-none"><?= htmlspecialchars($perfil['descricao'] ?? '') ?></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="form-label"><i class="fa-brands fa-github mr-1"></i> GitHub URL</label>
                            <input type="url" name="github" value="<?= htmlspecialchars($perfil['github'] ?? '') ?>" class="form-input" placeholder="https://github.com/...">
                        </div>
                        <div>
                            <label class="form-label"><i class="fa-brands fa-instagram mr-1"></i> Instagram URL</label>
                            <input type="url" name="instagram" value="<?= htmlspecialchars($perfil['instagram'] ?? '') ?>" class="form-input" placeholder="https://instagram.com/...">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="form-label"><i class="fa-brands fa-linkedin mr-1"></i> LinkedIn URL</label>
                            <input type="url" name="linkedin" value="<?= htmlspecialchars($perfil['linkedin'] ?? '') ?>" class="form-input" placeholder="https://linkedin.com/in/...">
                        </div>
                        <div>
                            <label class="form-label"><i class="fa-solid fa-envelope mr-1"></i> Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($perfil['email'] ?? '') ?>" class="form-input" placeholder="seu@email.com">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-3">
                        <div>
                            <label class="form-label"><i class="fa-brands fa-whatsapp mr-1"></i> WhatsApp</label>
                            <input type="text" name="whatsapp" value="<?= htmlspecialchars($perfil['whatsapp'] ?? '') ?>" class="form-input" placeholder="Ex: 5511999999999">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-black font-black py-4 rounded-xl transition-all flex items-center justify-center gap-2 hover:opacity-90 shadow-lg shadow-primary/20 mt-4">
                    <i class="fa-solid fa-check-double"></i> SALVAR ALTERACOES
                </button>
            </form></div><?php endif; ?>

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
                            <label class="form-label">URL</label>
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
                                <span class="text-[10px] text-slate-500">Selecionar imagem de capa</span>
                                <input type="file" name="imagem" accept="image/*" required class="absolute inset-0 opacity-0 cursor-pointer">
                            </label>
                        </div>
                        <div>
                            <label class="form-label">Imagens Extras da Galeria (opcional)</label>
                            <label class="relative w-full h-24 bg-white/5 border-2 border-dashed border-white/10 rounded-xl flex flex-col items-center justify-center gap-1 hover:bg-white/10 hover:border-primary/30 transition-all cursor-pointer">
                                <i class="fa-solid fa-images text-xl text-slate-500"></i>
                                <span class="text-[10px] text-slate-500">Selecionar múltiplas imagens</span>
                                <input type="file" name="imagens_extras[]" accept="image/*" multiple class="absolute inset-0 opacity-0 cursor-pointer">
                            </label>
                        </div>
                        <button type="submit" class="btn-primary flex items-center justify-center gap-2 mt-4">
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
                        
                        $imgStmt = $pdo->prepare("SELECT * FROM projeto_imagens WHERE projeto_id = ? ORDER BY id ASC");
                        $imgStmt->execute([$p['id']]);
                        $imgs_extras = $imgStmt->fetchAll(PDO::FETCH_ASSOC);

                        $projData = $p;
                        $projData['tecnologias'] = implode(', ', $techs);
                        $projData['imagens_extras'] = $imgs_extras;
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
                                <button type="button" onclick='openProjectMenu(<?= json_encode($projData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="flex-1 py-2 rounded-lg bg-primary/10 hover:bg-primary text-primary hover:text-black border border-primary/20 text-[10px] font-black uppercase tracking-wider transition-all text-center">
                                    <i class="fa-solid fa-pencil mr-1"></i> Editar
                                </button>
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

    <!-- Side Menu for Projects -->
    <div id="side-menu-proj" class="fixed inset-y-0 right-0 w-full sm:w-[450px] bg-[#030712] border-l border-white/10 z-[60] transform translate-x-full transition-transform duration-300 ease-in-out glass">
        <div class="h-full flex flex-col p-8">
            <div class="flex items-center justify-between mb-10">
                <h2 id="proj-menu-title" class="text-2xl font-black text-white uppercase tracking-tighter">Editar Projeto</h2>
                <button onclick="closeProjectMenu()" class="w-10 h-10 rounded-full flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/5 transition-all">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <form method="POST" enctype="multipart/form-data" class="space-y-5 flex-1 overflow-y-auto pr-4 custom-scrollbar">
                <input type="hidden" name="tab" value="projetos">
                <input type="hidden" name="proj_id" id="proj_id">

                <div class="flex items-center gap-4">
                    <img id="proj-preview" src="" alt="Preview" class="w-20 h-20 object-cover rounded-xl border border-white/10 flex-shrink-0">
                    <div class="flex-1">
                        <label class="form-label">Nova Imagem (opcional)</label>
                        <label class="relative overflow-hidden w-full h-20 bg-white/5 border-2 border-dashed border-white/10 rounded-xl flex flex-col items-center justify-center gap-1 hover:bg-white/10 hover:border-primary/30 transition-all cursor-pointer">
                            <i class="fa-solid fa-cloud-arrow-up text-lg text-slate-500"></i>
                            <span class="text-[10px] text-slate-500">Trocar imagem</span>
                            <input type="file" name="proj_imagem" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" onchange="previewProjectImage(this)">
                        </label>
                    </div>
                </div>

                <div>
                    <label class="form-label">Nome</label>
                    <input type="text" name="proj_nome" id="proj_nome_field" required class="form-input" placeholder="Nome do projeto">
                </div>
                <div>
                    <label class="form-label">Descricao Curta</label>
                    <textarea name="proj_descricao" id="proj_descricao_field" required rows="2" class="form-input resize-none" placeholder="Descricao resumida..."></textarea>
                </div>
                <div>
                    <label class="form-label">Descricao Longa (opcional)</label>
                    <textarea name="proj_descricao_longa" id="proj_descricao_longa_field" rows="3" class="form-input resize-none" placeholder="Descricao detalhada para pagina de detalhes..."></textarea>
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select name="proj_status" id="proj_status_field" class="form-input appearance-none cursor-pointer">
                        <option value="em desenvolvimento">Em desenvolvimento</option>
                        <option value="concluido">Concluido</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">GitHub URL (opcional)</label>
                    <input type="url" name="proj_github_url" id="proj_github_url_field" class="form-input" placeholder="https://github.com/...">
                </div>
                <div>
                    <label class="form-label">URL</label>
                    <input type="url" name="proj_demo_url" id="proj_demo_url_field" class="form-input" placeholder="https://...">
                </div>
                <div>
                    <label class="form-label">Tecnologias (separadas por virgula)</label>
                    <input type="text" name="proj_tecnologias" id="proj_tecnologias_field" class="form-input" placeholder="PHP, SQLite, Tailwind">
                </div>

                <div>
                    <label class="form-label">Adicionar Mais Imagens Extras</label>
                    <label class="relative overflow-hidden w-full h-16 bg-white/5 border-2 border-dashed border-white/10 rounded-xl flex flex-col items-center justify-center gap-1 hover:bg-white/10 hover:border-primary/30 transition-all cursor-pointer">
                        <i class="fa-solid fa-images text-lg text-slate-500"></i>
                        <span class="text-[10px] text-slate-500">Selecionar imagens</span>
                        <input type="file" name="proj_imagens_extras[]" accept="image/*" multiple class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                    </label>
                </div>
                
                <div>
                    <label class="form-label mb-2 block">Imagens Extras Existentes</label>
                    <div id="proj_imagens_extras_container" class="grid grid-cols-3 gap-2">
                        <!-- JS will populate this -->
                    </div>
                </div>

                <div class="pt-6 pb-4">
                    <button type="submit" class="btn-primary w-full shadow-lg shadow-primary/20">
                        SALVAR PROJETO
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
    <script src="assets/js/lightning.js"></script>
</body>
</html>
