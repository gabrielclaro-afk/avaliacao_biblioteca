<?php

declare(strict_types=1);

try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=biblioteca;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Erro na conexao com o banco de dados: ' . $e->getMessage());
}


?>
