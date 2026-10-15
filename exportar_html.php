<?php
require_once __DIR__ . '/includes/portfolio-data.php';
$hasRedirect = isset($_GET['redirect']);
unset($_GET['redirect']);
ob_start();
include __DIR__ . '/export_json.php';
ob_end_clean();

// Both versions share templates, so future admin edits keep the same presentation.
$staticExport = true;
ob_start();
include __DIR__ . '/index.php';
$home = ob_get_clean();

$pageTitle = 'Projeto | ' . $nome;
$pageDescription = 'Conheça os projetos web e mobile de ' . $nome . '.';
ob_start();
require __DIR__ . '/includes/portfolio-header.php';
?>
<div id="static-project-content"></div>
<div id="project-not-found" class="detail-error wrap" hidden><h1>Projeto não encontrado.</h1><p>Escolha outro trabalho para continuar explorando.</p><a class="button button-primary" href="index.html#projetos">Ver projetos ↗</a></div>
<noscript><main id="conteudo" class="detail-error wrap"><h1>Detalhes do projeto</h1><p>Ative o JavaScript para abrir os detalhes ou volte à seleção de trabalhos.</p><a class="button button-primary" href="index.html#projetos">Ver projetos ↗</a></main></noscript>
<?php foreach ($projetos as $project): ?>
<template id="project-<?= (int)$project['id'] ?>"><?php require __DIR__ . '/includes/portfolio-project-content.php'; ?></template>
<?php endforeach; ?>
<script src="assets/js/project-static.js?v=3"></script>
<?php
require __DIR__ . '/includes/portfolio-footer.php';
$details = ob_get_clean();
$staticLinks = function ($html) {
    return str_replace(['projeto_detalhes.php', 'index.php'], ['projeto_detalhes.html', 'index.html'], $html);
};
if (!$home || file_put_contents(__DIR__ . '/index.html', $staticLinks($home)) === false || file_put_contents(__DIR__ . '/projeto_detalhes.html', $staticLinks($details)) === false) {
    http_response_code(500);
    exit('Erro: não foi possível exportar o portfólio.');
}
if ($hasRedirect) {
    header('Location: paineladm.php?exported=1');
    exit;
}
echo 'Sucesso: index.html e projeto_detalhes.html gerados!';
