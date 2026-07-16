<?php
include 'conexao.php';
try {
    $stmt = $pdo->query("PRAGMA table_info(perfil)");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $hasWhatsapp = false;
    foreach ($cols as $col) {
        if ($col['name'] === 'whatsapp') {
            $hasWhatsapp = true;
        }
    }
    if (!$hasWhatsapp) {
        $pdo->exec("ALTER TABLE perfil ADD COLUMN whatsapp TEXT DEFAULT ''");
        echo "whatsapp column added.\n";
    } else {
        echo "whatsapp column already exists.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
