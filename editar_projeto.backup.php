<?php
include 'conexao.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: gerenciar_projetos.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM projetos WHERE id = ?");
$stmt->execute([$id]);
$projeto = $stmt->fetch();
if (!$projeto) { header("Location: gerenciar_projetos.php"); exit; }

// Get existing technologies
$techStmt = $pdo->prepare("SELECT tecnologia FROM projeto_tecnologias WHERE projeto_id = ?");
$techStmt->execute([$id]);
$tecnologias = $techStmt->fetchAll(PDO::FETCH_COLUMN);
$techString = implode(', ', $tecnologias);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $descricao_longa = $_POST['descricao_longa'] ?? '';
    $status = $_POST['status'];
    $github_url = $_POST['github_url'] ?? '';
    $demo_url = $_POST['demo_url'] ?? '';
    $tecnologiasInput = $_POST['tecnologias'] ?? '';
    $imagem_atual = $projeto['foto'];

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $check = getimagesize($_FILES['imagem']['tmp_name']);
        if ($check !== false) {
            $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
            $nova_imagem = uniqid('proj_', true) . '.' . $ext;
            $destino = "uploads/$nova_imagem";
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                if (file_exists("uploads/$imagem_atual")) unlink("uploads/$imagem_atual");
                $imagem_atual = $nova_imagem;
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE projetos SET nome=?, descricao=?, descricao_longa=?, foto=?, status=?, github_url=?, demo_url=? WHERE id=?");
    $stmt->execute([$nome, $descricao, $descricao_longa, $imagem_atual, $status, $github_url, $demo_url, $id]);

    // Update technologies
    $pdo->prepare("DELETE FROM projeto_tecnologias WHERE projeto_id = ?")->execute([$id]);
    if (!empty($tecnologiasInput)) {
        $tags = array_filter(array_map('trim', explode(',', $tecnologiasInput)));
        $stmtTech = $pdo->prepare("INSERT INTO projeto_tecnologias (projeto_id, tecnologia) VALUES (?, ?)");
        foreach ($tags as $tag) $stmtTech->execute([$id, $tag]);
    }

    header("Location: gerenciar_projetos.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Editar Projeto | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { sans: ['Outfit', 'sans-serif'] },
                colors: { primary: '#38bdf8', secondary: '#8b5cf6', dark: { 900: '#030712', 800: '#0f172a' } }
            }}
        }
    </script>
    <style>
        body { background-color: #030712; color: #f3f4f6; }
        .glass { background: rgba(15,23,42,0.4); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.05); }
        .text-gradient { background: linear-gradient(135deg, #38bdf8, #8b5cf6); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }
        .form-input { width: 100%; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 12px 16px; color: #fff; font-size: 14px; outline: none; transition: border-color 0.3s; }
        .form-input:focus { border-color: rgba(56,189,248,0.5); }
        .form-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #94a3b8; margin-bottom: 6px; display: block; }
    </style>
</head>
<body class="antialiased font-sans min-h-screen">
    <nav class="fixed top-0 left-0 w-full z-50 px-4 sm:px-6 py-3">
        <div class="container mx-auto flex justify-between items-center bg-black/60 backdrop-blur-xl border border-white/10 rounded-2xl px-6 py-3">
            <a href="gerenciar_projetos.php" class="flex items-center gap-2 group">
                <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center text-black font-black">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </div>
                <span class="text-white font-bold hidden sm:inline">Cancelar</span>
            </a>
            <h1 class="text-white font-black text-lg tracking-tighter uppercase">Editar <span class="text-gradient">Projeto</span></h1>
        </div>
    </nav>

    <main class="container mx-auto pt-28 pb-12 px-4 sm:px-6 max-w-3xl">
        <form method="POST" enctype="multipart/form-data" class="glass p-6 sm:p-8 rounded-2xl space-y-5">
            <div class="flex items-center gap-4 mb-2">
                <img src="uploads/<?= htmlspecialchars($projeto['foto']) ?>" class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-xl border border-white/10 flex-shrink-0">
                <div class="flex-1">
                    <label class="form-label">Nova Imagem (opcional)</label>
                    <label class="relative overflow-hidden w-full h-20 bg-white/5 border-2 border-dashed border-white/10 rounded-xl flex flex-col items-center justify-center gap-1 hover:bg-white/10 hover:border-primary/30 transition-all cursor-pointer">
                        <i class="fa-solid fa-cloud-arrow-up text-lg text-slate-500"></i>
                        <span class="text-[10px] text-slate-500">Trocar imagem</span>
                        <input type="file" name="imagem" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                    </label>
                </div>
            </div>

            <div>
                <label class="form-label">Nome</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($projeto['nome']) ?>" required class="form-input">
            </div>
            <div>
                <label class="form-label">Descricao Curta</label>
                <textarea name="descricao" required rows="2" class="form-input resize-none"><?= htmlspecialchars($projeto['descricao']) ?></textarea>
            </div>
            <div>
                <label class="form-label">Descricao Longa (pagina de detalhes)</label>
                <textarea name="descricao_longa" rows="3" class="form-input resize-none"><?= htmlspecialchars($projeto['descricao_longa'] ?? '') ?></textarea>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input appearance-none">
                        <option value="em desenvolvimento" <?= $projeto['status'] === 'em desenvolvimento' ? 'selected' : '' ?>>Em desenvolvimento</option>
                        <option value="concluido" <?= ($projeto['status'] === 'concluido' || $projeto['status'] === 'concluído') ? 'selected' : '' ?>>Concluido</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Tecnologias (separadas por virgula)</label>
                    <input type="text" name="tecnologias" value="<?= htmlspecialchars($techString) ?>" class="form-input" placeholder="PHP, Tailwind, SQLite">
                </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">GitHub URL</label>
                    <input type="url" name="github_url" value="<?= htmlspecialchars($projeto['github_url'] ?? '') ?>" class="form-input" placeholder="https://github.com/...">
                </div>
                <div>
                    <label class="form-label">Demo URL</label>
                    <input type="url" name="demo_url" value="<?= htmlspecialchars($projeto['demo_url'] ?? '') ?>" class="form-input" placeholder="https://...">
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-black font-black py-4 rounded-xl transition-all flex items-center justify-center gap-2 hover:opacity-90 shadow-lg shadow-primary/20">
                <i class="fa-solid fa-floppy-disk"></i> SALVAR ALTERACOES
            </button>
        </form>
    </main>
</body>
</html>