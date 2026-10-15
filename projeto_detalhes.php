<?php
require_once __DIR__ . '/includes/portfolio-data.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$projetos = portfolio_projects($pdo);
$project = null;
foreach ($projetos as $candidate) {
    if ((int)$candidate['id'] === $id) { $project = $candidate; break; }
}
$perfil = $pdo->query('SELECT * FROM perfil LIMIT 1')->fetch() ?: [];
$nome = $perfil['nome'] ?? 'Fabio';
$pageTitle = $project ? trim($project['nome']) . ' | ' . $nome : 'Projeto não encontrado | ' . $nome;
$pageDescription = $project ? $project['summary'] : 'Explore os projetos web e mobile de ' . $nome . '.';
if (!$project) http_response_code(404);
require __DIR__ . '/includes/portfolio-header.php';
if ($project) {
    require __DIR__ . '/includes/portfolio-project-content.php';
} else {
?>
<main id="conteudo" class="detail-error wrap"><h1>Projeto não encontrado.</h1><p>Escolha outro trabalho para continuar explorando.</p><a class="button button-primary" href="index.php#projetos">Ver projetos ↗</a></main>
<?php
}
require __DIR__ . '/includes/portfolio-footer.php';
