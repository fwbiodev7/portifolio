<?php
/**
 * Script de Inicializacao do Banco de Dados SQLite
 * Este script cria o arquivo database.db e as tabelas necessarias.
 */

$db_file = __DIR__ . '/database.db';

if (file_exists($db_file)) {
    echo "O banco de dados ja existe em: $db_file\n";
}

try {
    $pdo = new PDO("sqlite:" . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Criando tabelas...\n";

    // Perfil
    $pdo->exec("CREATE TABLE IF NOT EXISTS perfil (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        descricao TEXT NOT NULL,
        subtitulo TEXT DEFAULT 'Desenvolvedor Full Stack',
        foto TEXT DEFAULT 'default-avatar.png',
        github TEXT DEFAULT 'https://github.com/fwbiodev7',
        instagram TEXT DEFAULT 'https://instagram.com/fwbio7',
        linkedin TEXT DEFAULT '',
        email TEXT DEFAULT ''
    )");

    // Projetos
    $pdo->exec("CREATE TABLE IF NOT EXISTS projetos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        descricao TEXT NOT NULL,
        descricao_longa TEXT DEFAULT '',
        foto TEXT NOT NULL,
        status TEXT DEFAULT 'em desenvolvimento',
        github_url TEXT DEFAULT '',
        demo_url TEXT DEFAULT '',
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Habilidades / Skills
    $pdo->exec("CREATE TABLE IF NOT EXISTS habilidades (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        nivel INTEGER DEFAULT 80,
        categoria TEXT DEFAULT 'frontend',
        icon TEXT DEFAULT 'fa-code',
        ordem INTEGER DEFAULT 0
    )");

    // Tecnologias dos projetos (many-to-many)
    $pdo->exec("CREATE TABLE IF NOT EXISTS projeto_tecnologias (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        projeto_id INTEGER NOT NULL,
        tecnologia TEXT NOT NULL,
        FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE CASCADE
    )");

    // Imagens extras dos projetos (one-to-many)
    $pdo->exec("CREATE TABLE IF NOT EXISTS projeto_imagens (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        projeto_id INTEGER NOT NULL,
        imagem TEXT NOT NULL,
        ordem INTEGER DEFAULT 0,
        FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE CASCADE
    )");

    // Timeline de experiencia
    $pdo->exec("CREATE TABLE IF NOT EXISTS experiencias (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT NOT NULL,
        subtitulo TEXT NOT NULL,
        periodo TEXT NOT NULL,
        descricao TEXT NOT NULL,
        ordem INTEGER DEFAULT 0
    )");

    // Mensagens de Contato
    $pdo->exec("CREATE TABLE IF NOT EXISTS mensagens (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        email TEXT NOT NULL,
        mensagem TEXT NOT NULL,
        data TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Migracoes: add novas colunas em tabelas existentes
    $cols = $pdo->query("PRAGMA table_info(perfil)")->fetchAll();
    $colNames = array_column($cols, 'name');
    if (!in_array('subtitulo', $colNames)) {
        $pdo->exec("ALTER TABLE perfil ADD COLUMN subtitulo TEXT DEFAULT 'Desenvolvedor Full Stack'");
    }
    if (!in_array('github', $colNames)) {
        $pdo->exec("ALTER TABLE perfil ADD COLUMN github TEXT DEFAULT 'https://github.com/fwbiodev7'");
    }
    if (!in_array('instagram', $colNames)) {
        $pdo->exec("ALTER TABLE perfil ADD COLUMN instagram TEXT DEFAULT 'https://instagram.com/fwbio7'");
    }
    if (!in_array('linkedin', $colNames)) {
        $pdo->exec("ALTER TABLE perfil ADD COLUMN linkedin TEXT DEFAULT ''");
    }
    if (!in_array('email', $colNames)) {
        $pdo->exec("ALTER TABLE perfil ADD COLUMN email TEXT DEFAULT ''");
    }

    $cols2 = $pdo->query("PRAGMA table_info(projetos)")->fetchAll();
    $colNames2 = array_column($cols2, 'name');
    if (!in_array('descricao_longa', $colNames2)) {
        $pdo->exec("ALTER TABLE projetos ADD COLUMN descricao_longa TEXT DEFAULT ''");
    }
    if (!in_array('github_url', $colNames2)) {
        $pdo->exec("ALTER TABLE projetos ADD COLUMN github_url TEXT DEFAULT ''");
    }
    if (!in_array('demo_url', $colNames2)) {
        $pdo->exec("ALTER TABLE projetos ADD COLUMN demo_url TEXT DEFAULT ''");
    }

    // Seed perfil
    $count = $pdo->query("SELECT COUNT(*) FROM perfil")->fetchColumn();
    if ($count == 0) {
        echo "Inserindo perfil inicial...\n";
        $stmt = $pdo->prepare("INSERT INTO perfil (id, nome, descricao, subtitulo, foto) VALUES (1, ?, ?, ?, ?)");
        $stmt->execute([
            'Fabio Dev',
            'Transformando ideias em experiencias digitais de alta performance com codigo limpo e design moderno.',
            'Desenvolvedor Full Stack',
            'default-avatar.png'
        ]);
    }

    // Seed skills
    $countSkills = $pdo->query("SELECT COUNT(*) FROM habilidades")->fetchColumn();
    if ($countSkills == 0) {
        $skills = [
            ['PHP', 90, 'backend', 'fa-php', 1],
            ['JavaScript', 85, 'frontend', 'fa-js', 2],
            ['React / Next.js', 80, 'frontend', 'fa-react', 3],
            ['HTML5 / CSS3', 95, 'frontend', 'fa-html5', 4],
            ['Tailwind CSS', 88, 'frontend', 'fa-css3-alt', 5],
            ['SQLite / MySQL', 75, 'backend', 'fa-database', 6],
            ['Git / GitHub', 85, 'tools', 'fa-git-alt', 7],
            ['Node.js', 70, 'backend', 'fa-node-js', 8],
            ['Python', 65, 'backend', 'fa-python', 9],
            ['Docker', 60, 'tools', 'fa-docker', 10],
            ['Figma', 70, 'design', 'fa-figma', 11],
            ['TypeScript', 75, 'frontend', 'fa-code', 12],
        ];
        $stmt = $pdo->prepare("INSERT INTO habilidades (nome, nivel, categoria, icon, ordem) VALUES (?, ?, ?, ?, ?)");
        foreach ($skills as $s) {
            $stmt->execute($s);
        }
    }

    // Seed experiencias
    $countExp = $pdo->query("SELECT COUNT(*) FROM experiencias")->fetchColumn();
    if ($countExp == 0) {
        $exps = [
            ['Formacao Tecnico', 'Analise e Desenvolvimento de Sistemas', '2023 - 2025', 'Formacao tecnica com foco em desenvolvimento web, banco de dados e engenharia de software.', 1],
            ['Primeiro Projeto Full Stack', 'Sistema de Gestao Web', '2024', 'Desenvolvimento de um sistema completo com PHP, SQLite e Tailwind CSS com painel administrativo.', 2],
            ['Portfolio v2', 'Redesign Completo', '2026', 'Nova versao do portfolio com design responsivo, animacoes avancadas e experiencia aprimorada.', 3],
        ];
        $stmt = $pdo->prepare("INSERT INTO experiencias (titulo, subtitulo, periodo, descricao, ordem) VALUES (?, ?, ?, ?, ?)");
        foreach ($exps as $e) {
            $stmt->execute($e);
        }
    }

    // Seed projeto exemplo
    $countProj = $pdo->query("SELECT COUNT(*) FROM projetos")->fetchColumn();
    if ($countProj == 0) {
        echo "Inserindo projeto de exemplo...\n";
        $stmt = $pdo->prepare("INSERT INTO projetos (nome, descricao, descricao_longa, foto, status, github_url, demo_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            'Meu Portfolio Moderno',
            'Um projeto de portfolio desenvolvido com PHP, SQLite e Tailwind CSS, focado em alta performance e design premium.',
            'Este projeto representa a evolucao do meu portfolio pessoal, construido do zero com tecnologias modernas. Inclui painel administrativo para gerenciamento de projetos, design responsivo e animacoes suaves. O foco e demonstrar habilidades em desenvolvimento full stack com atencao especial a UI/UX.',
            'proj_69a9b8a3850632.19328204.png',
            'concluido',
            'https://github.com/fwbiodev7',
            ''
        ]);
        $projId = $pdo->lastInsertId();
        $stmt2 = $pdo->prepare("INSERT INTO projeto_tecnologias (projeto_id, tecnologia) VALUES (?, ?)");
        foreach (['PHP', 'SQLite', 'Tailwind CSS', 'JavaScript'] as $tech) {
            $stmt2->execute([$projId, $tech]);
        }
    }

    echo "Banco de dados SQLite inicializado com sucesso!\n";

} catch (PDOException $e) {
    die("Erro ao inicializar o banco: " . $e->getMessage());
}
?>
