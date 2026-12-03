<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/bdphp/conecta_bd.php';
require_once __DIR__ . '/funcoes/funcoes.php';

function respEd(bool $ok, string $msg = '', $data = null): void {
    echo json_encode(['ok' => $ok, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION['usuario_id'])) {
    http_response_code(401);
    respEd(false, 'Faça login para continuar.');
}
if (!in_array($_SESSION['perfil'] ?? '', ['bibliotecario_admin', 'bibliotecario'], true)) {
    http_response_code(403);
    respEd(false, 'Você não tem permissão para gerenciar edições.');
}

$acao = trim((string)($_REQUEST['acao'] ?? 'listar'));

if ($acao === 'opcoes') {
    $livros = $conexao->query("SELECT id, titulo FROM livro ORDER BY titulo")->fetch_all(MYSQLI_ASSOC);
    $editoras = $conexao->query("SELECT id, nome FROM editora ORDER BY nome")->fetch_all(MYSQLI_ASSOC);
    respEd(true, '', [
        'livros' => $livros,
        'editoras' => $editoras
    ]);
}

if ($acao === 'listar') {
    $livroId = (int)($_GET['livro_id'] ?? 0);

    if ($livroId > 0) {
        $stmt = $conexao->prepare(
            "SELECT ed.id, ed.livro_id, ed.editora_id, ed.numeroEdicao, ed.isbn, ed.anoPublicacao,
                    l.titulo AS livro_titulo, e.nome AS editora_nome
             FROM edicao ed
             JOIN livro l ON l.id = ed.livro_id
             LEFT JOIN editora e ON e.id = ed.editora_id
             WHERE ed.livro_id = ?
             ORDER BY ed.numeroEdicao"
        );
        $stmt->bind_param('i', $livroId);
    } else {
        $stmt = $conexao->prepare(
            "SELECT ed.id, ed.livro_id, ed.editora_id, ed.numeroEdicao, ed.isbn, ed.anoPublicacao,
                    l.titulo AS livro_titulo, e.nome AS editora_nome
             FROM edicao ed
             JOIN livro l ON l.id = ed.livro_id
             LEFT JOIN editora e ON e.id = ed.editora_id
             ORDER BY l.titulo, ed.numeroEdicao"
        );
    }

    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    respEd(true, '', $rows);
}

if ($acao === 'criar') {
    $livroId = (int)($_POST['livro_id'] ?? 0);
    $editoraId = (int)($_POST['editora_id'] ?? 0);
    $numeroEdicao = trim((string)($_POST['numeroEdicao'] ?? ''));
    $isbn = trim((string)($_POST['isbn'] ?? ''));
    $anoPublicacao = (int)($_POST['anoPublicacao'] ?? 0);

    if ($livroId <= 0 || $numeroEdicao === '') {
        respEd(false, 'Informe o livro e o número da edição.');
    }

    $edParam = $editoraId > 0 ? $editoraId : null;
    $anoParam = $anoPublicacao > 0 ? $anoPublicacao : null;

    $stmt = $conexao->prepare("INSERT INTO edicao (livro_id, editora_id, numeroEdicao, isbn, anoPublicacao) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('iissi', $livroId, $edParam, $numeroEdicao, $isbn, $anoParam);

    if (!$stmt->execute()) {
        respEd(false, 'Erro ao cadastrar edição.');
    }

    respEd(true, 'Edição cadastrada com sucesso.', ['id' => $conexao->insert_id]);
}

if ($acao === 'editar') {
    $id = (int)($_POST['id'] ?? 0);
    $livroId = (int)($_POST['livro_id'] ?? 0);
    $editoraId = (int)($_POST['editora_id'] ?? 0);
    $numeroEdicao = trim((string)($_POST['numeroEdicao'] ?? ''));
    $isbn = trim((string)($_POST['isbn'] ?? ''));
    $anoPublicacao = (int)($_POST['anoPublicacao'] ?? 0);

    if ($id <= 0 || $numeroEdicao === '') {
        respEd(false, 'Dados inválidos para editar a edição.');
    }

    $atual = $conexao->query("SELECT livro_id, editora_id FROM edicao WHERE id = " . $id)->fetch_assoc();
    if (!$atual) {
        respEd(false, 'Edição não encontrada.');
    }
    $livroId = $livroId > 0 ? $livroId : (int)$atual['livro_id'];
    $edParam = $editoraId > 0 ? $editoraId : ($atual['editora_id'] !== null ? (int)$atual['editora_id'] : null);
    $anoParam = $anoPublicacao > 0 ? $anoPublicacao : null;

    $stmt = $conexao->prepare("UPDATE edicao SET livro_id = ?, editora_id = ?, numeroEdicao = ?, isbn = ?, anoPublicacao = ? WHERE id = ?");
    $stmt->bind_param('iissii', $livroId, $edParam, $numeroEdicao, $isbn, $anoParam, $id);

    if (!$stmt->execute()) {
        respEd(false, 'Erro ao atualizar edição.');
    }

    respEd(true, 'Edição atualizada com sucesso.');
}

if ($acao === 'excluir') {
    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
    if ($id <= 0) {
        respEd(false, 'ID inválido.');
    }

    $stmt = $conexao->prepare("DELETE FROM edicao WHERE id = ?");
    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        respEd(false, 'Não foi possível excluir a edição (verifique exemplares vinculados).');
    }

    respEd(true, 'Edição excluída com sucesso.');
}

respEd(false, 'Ação inválida.');