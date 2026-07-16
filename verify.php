<?php
include 'conexao.php';

try {
    echo "--- SQLite Connection Test ---\n";
    if ($pdo) {
        echo "[SUCCESS] Connected to SQLite database.\n";
    }

    $perfil = $pdo->query("SELECT * FROM perfil LIMIT 1")->fetch();
    if ($perfil) {
        echo "[SUCCESS] Profile data retrieved: " . $perfil['nome'] . "\n";
    } else {
        echo "[WARNING] No profile data found. Run init_db.php first.\n";
    }

    $projetos = $pdo->query("SELECT COUNT(*) FROM projetos")->fetchColumn();
    echo "[INFO] Number of projects in DB: $projetos\n";

    echo "--- End of Test ---\n";
} catch (Exception $e) {
    echo "[ERROR] Verification failed: " . $e->getMessage() . "\n";
}
?>
