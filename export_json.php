<?php
include 'conexao.php';

try {
    $data = [
        'perfil' => $pdo->query("SELECT * FROM perfil LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: [],
        'habilidades' => $pdo->query("SELECT * FROM habilidades ORDER BY ordem ASC")->fetchAll(PDO::FETCH_ASSOC),
        'experiencias' => $pdo->query("SELECT * FROM experiencias ORDER BY ordem ASC")->fetchAll(PDO::FETCH_ASSOC),
        'projetos' => []
    ];

    $projetos = $pdo->query("SELECT * FROM projetos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($projetos as $p) {
        $stmt = $pdo->prepare("SELECT tecnologia FROM projeto_tecnologias WHERE projeto_id = ?");
        $stmt->execute([$p['id']]);
        $p['tecnologias'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $imgStmt = $pdo->prepare("SELECT imagem FROM projeto_imagens WHERE projeto_id = ? ORDER BY id ASC");
        $imgStmt->execute([$p['id']]);
        $p['imagens'] = $imgStmt->fetchAll(PDO::FETCH_COLUMN);

        $data['projetos'][] = $p;
    }

    file_put_contents(__DIR__ . '/data.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    // Redirect back if called from browser
    if (isset($_GET['redirect'])) {
        header("Location: paineladm.php?exported=1");
        exit;
    }
    echo "data.json gerado com sucesso!";
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>
save();