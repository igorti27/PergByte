<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$opcoesLeitor = [
    ['id' => 'livros', 'label' => 'Livros', 'url' => '../pages/pesquisalivros.php'],
    ['id' => 'agendamentos', 'label' => 'Solicitar Agendamento', 'url' => '../pages/agendamentos.php'],
    ['id' => 'meus_emprestimos', 'label' => 'Meus Empréstimos', 'url' => '../pages/meus_emprestimos.php'],
    ['id' => 'renovar', 'label' => 'Renovar Empréstimo', 'url' => '../pages/meus_emprestimos.php?acao=renovar']
];

echo json_encode([
    'ok' => true,
    'perfil' => $_SESSION['perfil'] ?? 'leitor',
    'opcoes' => $opcoesLeitor
], JSON_UNESCAPED_UNICODE);
