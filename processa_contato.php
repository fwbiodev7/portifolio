<?php
header('Content-Type: application/json');

// Permitir apenas POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método inválido.']);
    exit;
}

// Incluir conexão SQLite
require_once 'conexao.php';

// Pegar e higienizar os dados do post
$nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING) ?: '';
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?: '';
$mensagem = filter_input(INPUT_POST, 'mensagem', FILTER_SANITIZE_STRING) ?: '';

// Validação básica
if (empty($nome) || empty($email) || empty($mensagem)) {
    echo json_encode(['success' => false, 'message' => 'Todos os campos são obrigatórios.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'E-mail inválido.']);
    exit;
}

try {
    // Inserir no banco de dados SQLite
    $stmt = $pdo->prepare("INSERT INTO mensagens (nome, email, mensagem) VALUES (:nome, :email, :mensagem)");
    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email,
        ':mensagem' => $mensagem
    ]);

    // OPCIONAL: Adicione aqui o código para enviar um e-mail com a função mail() do PHP
    // mail("seuemail@dominio.com", "Nova Mensagem do Portfólio", "De: $nome\nE-mail: $email\n\n$mensagem");

    echo json_encode(['success' => true, 'message' => 'Sua mensagem foi enviada e registrada com sucesso!']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar a mensagem no banco de dados.']);
}
