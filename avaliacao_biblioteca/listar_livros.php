<?php

declare(strict_types=1);

require_once 'config/conexao.php';
require_once 'class/Livro.php';
require_once 'helpers.php';

$sql = 'SELECT codigo, titulo, autor, ano_publicacao, quantidade_disponivel
        FROM livros
        ORDER BY titulo ASC';

$stmt = $pdo->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblioteca Claro</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">
</head>
<body class="bg-black">
    <div class="container py-5">
        <div class="text-center mb-4">
            <h1 class="display-5 fw-bold">Biblioteca Claro</h1>
            <p class="text-muted">Lista de todos os livros disponíveis na nossa biblioteca</p>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Código</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Ano de Publicação</th>
                            <th>Quantidade Disponível</th>
                            <th>Situação</th>
                            <th>Resumo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $stmt->fetch()): ?>
                        <?php
                            $livro = new Livro(
                                $row['titulo'],
                                $row['autor'],
                                (int) $row['ano_publicacao'],
                                (int) $row['quantidade_disponivel'],
                                (int) $row['codigo']
                            );
                            $disponivel = $livro->getQuantidadeDisponivel() > 0;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $livro->getCodigo()) ?></td>
                            <td><?= htmlspecialchars($livro->getTitulo()) ?></td>
                            <td><?= htmlspecialchars($livro->getAutor()) ?></td>
                            <td><?= htmlspecialchars((string) $livro->getAnoPublicacao()) ?></td>
                            <td><?= htmlspecialchars((string) $livro->getQuantidadeDisponivel()) ?></td>
                            <td>
                                <span class="badge <?= $disponivel ? 'text-bg-success' : 'text-bg-danger' ?>">
                                    <?= htmlspecialchars(statusDisponibilidade($livro->getQuantidadeDisponivel())) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($livro->getResumo()) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZuJf1aGm6Ka40K1afkfdHxcZQjJ8R5g/qKR"
        crossorigin="anonymous"></script>
</body>
</html>
