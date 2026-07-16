<?php
// Exporta também os dados do banco para o arquivo data.json (usado na página de detalhes estática)
ob_start();
$hasRedirect = isset($_GET['redirect']);
if ($hasRedirect) {
    unset($_GET['redirect']);
}
include __DIR__ . '/export_json.php';
if ($hasRedirect) {
    $_GET['redirect'] = '1';
}
ob_end_clean();

ob_start();

// Simula acesso ao index.php
$_SERVER['REQUEST_URI'] = '/';
include __DIR__ . '/index.php';

$html = ob_get_clean();

if ($html) {
    file_put_contents(__DIR__ . '/index.html', $html);
    
    if (isset($_GET['redirect'])) {
        header("Location: paineladm.php?exported=1");
        exit;
    }
    
    echo "Sucesso: Arquivo index.html gerado!";
} else {
    echo "Erro: Não foi possível gerar o HTML.";
}
?>
