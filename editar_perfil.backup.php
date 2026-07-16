<?php
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    }

    header("Location: index.php");
    exit;
}

$perfil = $pdo->query("SELECT * FROM perfil WHERE id=1")->fetch();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil | Portfolio</title>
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
<body class="antialiased font-sans min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none z-0">
        <div class="absolute top-1/4 left-1/4 w-[60%] h-[60%] bg-sky-600/8 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[60%] h-[60%] bg-violet-600/5 rounded-full blur-[120px]"></div>
    </div>

    <div class="w-full max-w-xl relative z-10">
        <div class="glass p-6 sm:p-10 rounded-2xl border border-white/10">

            <a href="index.php" class="absolute -top-5 left-6 bg-dark-900 border border-white/10 px-4 py-2 rounded-xl text-xs font-bold uppercase text-slate-400 hover:text-white hover:border-primary/50 transition-all flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Voltar
            </a>

            <div class="text-center mb-8 mt-2">
                <h2 class="text-3xl font-black text-white tracking-tighter uppercase">Editar <span class="text-gradient">Perfil</span></h2>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1">Personalize sua identidade</p>
            </div>

            <form method="POST" enctype="multipart/form-data" class="space-y-5">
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
            </form>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => { document.getElementById('preview').src = e.target.result; }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
