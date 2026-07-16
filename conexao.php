<?php
// Configurações do Banco de Dados SQLite
if (!defined('DB_FILE')) {
    define('DB_FILE', __DIR__ . '/database.db');
}

try {
    // Conexão com SQLite
    $pdo = new PDO("sqlite:" . DB_FILE);
    
    // Ativa erros com exceções
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Padrão para fetch retornar array associativo
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Ativa chaves estrangeiras no SQLite (opcional, mas recomendado)
    $pdo->exec("PRAGMA foreign_keys = ON;");
    
} catch (PDOException $e) {
    die("Erro na conexão com SQLite: " . $e->getMessage());
}
?>