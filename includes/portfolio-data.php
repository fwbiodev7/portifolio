<?php
require_once __DIR__ . '/../conexao.php';
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function portfolio_skill_groups(array $skills): array {
    $groups = [
        'frontend' => ['title' => 'Interface & web', 'items' => []],
        'backend' => ['title' => 'Backend & dados', 'items' => []],
        'creative' => ['title' => 'Mobile & games', 'items' => []],
        'tools' => ['title' => 'Ferramentas', 'items' => []],
    ];
    $names = mb_strtolower(implode(' ', array_column($skills, 'nome')), 'UTF-8');
    foreach (['flutter' => ['Flutter / Dart', 'creative'], 'unity' => ['Unity / C#', 'creative'], 'php' => ['PHP', 'backend']] as $needle => [$label, $category]) {
        if (strpos($names, $needle) === false) $skills[] = ['nome' => $label, 'categoria' => $category];
    }
    foreach ($skills as $skill) {
        $name = mb_strtolower($skill['nome'], 'UTF-8');
        $category = $skill['categoria'] ?? 'tools';
        if (preg_match('/flutter|dart|unity|c#/', $name)) $category = 'creative';
        if (!isset($groups[$category])) $category = 'tools';
        $groups[$category]['items'][] = $skill;
    }
    return array_values($groups);
}
function portfolio_present_project(array $project) {
    $text = mb_strtolower(($project['nome'] ?? '') . ' ' . ($project['descricao'] ?? '') . ' ' . ($project['descricao_longa'] ?? ''), 'UTF-8');
    $isMobile = strpos($text, 'flutter') !== false || strpos($text, 'mobile') !== false;
    $project['is_game'] = strpos($text, 'unity') !== false || strpos($text, 'rpg') !== false;
    $project['category'] = $project['is_game'] ? 'Game development' : ($isMobile ? 'Aplicativo mobile' : (strpos($text, 'e-commerce') !== false || strpos($text, 'ecommerce') !== false ? 'E-commerce' : 'Plataforma web'));
    $project['tags'] = array_values(array_filter($project['tecnologias'] ?? []));
    if (!$project['tags']) {
        foreach (['Flutter' => 'flutter', 'Dart' => 'dart', 'PHP' => 'php', 'SQLite' => 'sqlite', 'Tailwind CSS' => 'tailwind', 'MVC' => 'mvc', 'Gemini API' => 'gemini', 'QR Code' => 'qr code'] as $label => $needle) {
            if (strpos($text, $needle) !== false) $project['tags'][] = $label;
        }
    }
    $project['tags'] = array_slice($project['tags'], 0, 4);
    $project['cover'] = $isMobile && !empty($project['imagens']) ? $project['imagens'][0] : ($project['foto'] ?? '');
    $project['visual_class'] = $project['is_game'] ? 'visual-game' : ($isMobile && count($project['imagens'] ?? []) > 1 ? 'visual-phone' : ($isMobile ? 'visual-mobile' : 'visual-web'));
    $status = mb_strtolower(trim($project['status'] ?? ''), 'UTF-8');
    $project['status_key'] = in_array($status, ['concluido', 'concluído'], true) ? 'concluido' : 'em_desenvolvimento';
    $description = trim(str_replace(['\\r\\n', '\\n'], ' ', $project['descricao'] ?? ''));
    $project['summary'] = mb_strimwidth($description, 0, 215, '…', 'UTF-8');
    return $project;
}
function portfolio_projects(PDO $pdo) {
    $projects = $pdo->query('SELECT * FROM projetos ORDER BY id DESC')->fetchAll();
    $tech = $pdo->prepare('SELECT tecnologia FROM projeto_tecnologias WHERE projeto_id = ?');
    $images = $pdo->prepare('SELECT imagem FROM projeto_imagens WHERE projeto_id = ? ORDER BY id ASC');
    foreach ($projects as &$project) {
        $tech->execute([$project['id']]);
        $project['tecnologias'] = $tech->fetchAll(PDO::FETCH_COLUMN);
        $images->execute([$project['id']]);
        $project['imagens'] = $images->fetchAll(PDO::FETCH_COLUMN);
        $project = portfolio_present_project($project);
    }
    unset($project);
    return $projects;
}
