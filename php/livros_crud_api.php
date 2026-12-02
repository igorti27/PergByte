<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/bdphp/conecta_bd.php';
require_once __DIR__ . '/funcoes/funcoes.php';

function respLiv(bool $ok, string $msg = '', $data = null): void {
    echo json_encode(['ok' => $ok, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

$acao = trim((string)($_REQUEST['acao'] ?? 'listar'));

if ($acao === 'listar') {
    $q = trim((string)($_GET['q'] ?? ''));
    $like = '%' . $q . '%';

    $stmt = $conexao->prepare(
        "SELECT l.id, l.titulo, l.sinopse, l.classificacaoIndicativa, l.classificacao_id,
                GROUP_CONCAT(DISTINCT a.autor ORDER BY a.autor SEPARATOR ', ') AS autores
         FROM livro l
         LEFT JOIN autoria au ON au.livro_id = l.id
         LEFT JOIN autor a ON a.id = au.autor_id
         WHERE l.titulo LIKE ?
         GROUP BY l.id
         ORDER BY l.titulo"
    );
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    respLiv(true, '', $rows);
}

if ($acao === 'criar') {
    $titulo = trim((string)($_POST['titulo'] ?? ''));
    $sinopse = trim((string)($_POST['sinopse'] ?? ''));
    $classIndic = trim((string)($_POST['classificacaoIndicativa'] ?? 'Livre'));
    $classId = (int)($_POST['classificacao_id'] ?? 0);
    $autorId = (int)($_POST['autor_id'] ?? 0);

    if ($titulo === '') {
        respLiv(false, 'Informe o título do livro.');
    }

    $classParam = $classId > 0 ? $classId : null;
    $stmt = $conexao->prepare("INSERT INTO livro (titulo, sinopse, classificacaoIndicativa, classificacao_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('sssi', $titulo, $sinopse, $classIndic, $classParam);

    if (!$stmt->execute()) {
        respLiv(false, 'Erro ao cadastrar livro.');
    }

    $novoId = (int)$conexao->insert_id;

    if ($autorId > 0) {
        $aut = $conexao->prepare("INSERT IGNORE INTO autoria (livro_id, autor_id) VALUES (?, ?)");
        $aut->bind_param('ii', $novoId, $autorId);
        $aut->execute();
    }

    respLiv(true, 'Livro cadastrado com sucesso.', ['id' => $novoId]);
}

if ($acao === 'editar') {
    $id = (int)($_POST['id'] ?? 0);
    $titulo = trim((string)($_POST['titulo'] ?? ''));
    $sinopse = trim((string)($_POST['sinopse'] ?? ''));
    $classIndic = trim((string)($_POST['classificacaoIndicativa'] ?? 'Livre'));
    $classId = (int)($_POST['classificacao_id'] ?? 0);

    if ($id <= 0 || $titulo === '') {
        respLiv(false, 'Dados inválidos para editar o livro.');
    }

    $classParam = $classId > 0 ? $classId : null;
    $stmt = $conexao->prepare("UPDATE livro SET titulo = ?, sinopse = ?, classificacaoIndicativa = ?, classificacao_id = ? WHERE id = ?");
    $stmt->bind_param('sssii', $titulo, $sinopse, $classIndic, $classParam, $id);

    if (!$stmt->execute()) {
        respLiv(false, 'Erro ao atualizar livro.');
    }

    respLiv(true, 'Livro atualizado com sucesso.');
}

if ($acao === 'excluir') {
    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
    if ($id <= 0) {
        respLiv(false, 'ID inválido.');
    }

    $stmt = $conexao->prepare("DELETE FROM livro WHERE id = ?");
    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        respLiv(false, 'Não foi possível excluir o livro (verifique edições vinculadas).');
    }

    respLiv(true, 'Livro excluído com sucesso.');
}

respLiv(false, 'Ação inválida.');
