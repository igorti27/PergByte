<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/bdphp/conecta_bd.php';
require_once __DIR__ . '/funcoes/funcoes.php';

function respEx(bool $ok, string $msg = '', $data = null): void {
    echo json_encode(['ok' => $ok, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION['usuario_id'])) {
    http_response_code(401);
    respEx(false, 'Faça login para continuar.');
}
if (!in_array($_SESSION['perfil'] ?? '', ['bibliotecario_admin', 'bibliotecario'], true)) {
    http_response_code(403);
    respEx(false, 'Você não tem permissão para gerenciar exemplares.');
}

$acao = trim((string)($_REQUEST['acao'] ?? 'listar'));

if ($acao === 'opcoes') {
    $edicoes = $conexao->query(
        "SELECT ed.id, CONCAT(l.titulo, ' - edição ', ed.numeroEdicao) AS descricao
         FROM edicao ed JOIN livro l ON l.id = ed.livro_id
         ORDER BY l.titulo, ed.numeroEdicao"
    )->fetch_all(MYSQLI_ASSOC);
    $estantes = $conexao->query("SELECT id, identificacao, localizacao FROM estante ORDER BY identificacao")->fetch_all(MYSQLI_ASSOC);
    respEx(true, '', [
        'edicoes' => $edicoes,
        'estantes' => $estantes
    ]);
}

if ($acao === 'listar') {
    $sql = "SELECT ex.id, ex.edicao_id, ex.estante_id, ex.numeroPatrimono, ex.status,
                   ed.numeroEdicao, l.titulo AS livro_titulo,
                   es.identificacao AS estante, es.localizacao
            FROM exemplar ex
            JOIN edicao ed ON ed.id = ex.edicao_id
            JOIN livro l ON l.id = ed.livro_id
            LEFT JOIN estante es ON es.id = ex.estante_id
            ORDER BY ex.numeroPatrimono";

    $res = $conexao->query($sql);
    $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    respEx(true, '', $rows);
}

if ($acao === 'criar') {
    $edicaoId = (int)($_POST['edicao_id'] ?? 0);
    $estanteId = (int)($_POST['estante_id'] ?? 0);
    $numeroPatrimono = trim((string)($_POST['numeroPatrimono'] ?? ''));
    $status = trim((string)($_POST['status'] ?? 'ativo'));

    if ($edicaoId <= 0 || $numeroPatrimono === '') {
        respEx(false, 'Informe a edição e o número de patrimônio.');
    }

    $estParam = $estanteId > 0 ? $estanteId : null;
    $stmt = $conexao->prepare("INSERT INTO exemplar (edicao_id, estante_id, numeroPatrimono, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('iiss', $edicaoId, $estParam, $numeroPatrimono, $status);

    if (!$stmt->execute()) {
        respEx(false, 'Erro ao cadastrar exemplar.');
    }

    respEx(true, 'Exemplar cadastrado com sucesso.', ['id' => $conexao->insert_id]);
}

if ($acao === 'editar') {
    $id = (int)($_POST['id'] ?? 0);
    $edicaoId = (int)($_POST['edicao_id'] ?? 0);
    $estanteId = (int)($_POST['estante_id'] ?? 0);
    $numeroPatrimono = trim((string)($_POST['numeroPatrimono'] ?? ''));
    $status = trim((string)($_POST['status'] ?? 'ativo'));

    if ($id <= 0 || $numeroPatrimono === '') {
        respEx(false, 'Dados inválidos para editar o exemplar.');
    }

    $atual = $conexao->query("SELECT edicao_id, estante_id FROM exemplar WHERE id = " . $id)->fetch_assoc();
    if (!$atual) {
        respEx(false, 'Exemplar não encontrado.');
    }
    $edicaoId = $edicaoId > 0 ? $edicaoId : (int)$atual['edicao_id'];
    $estParam = $estanteId > 0 ? $estanteId : ($atual['estante_id'] !== null ? (int)$atual['estante_id'] : null);
    $stmt = $conexao->prepare("UPDATE exemplar SET edicao_id = ?, estante_id = ?, numeroPatrimono = ?, status = ? WHERE id = ?");
    $stmt->bind_param('iissi', $edicaoId, $estParam, $numeroPatrimono, $status, $id);

    if (!$stmt->execute()) {
        respEx(false, 'Erro ao atualizar exemplar.');
    }

    respEx(true, 'Exemplar atualizado com sucesso.');
}

if ($acao === 'excluir') {
    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
    if ($id <= 0) {
        respEx(false, 'ID inválido.');
    }

    $stmt = $conexao->prepare("DELETE FROM exemplar WHERE id = ?");
    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        respEx(false, 'Não foi possível excluir o exemplar (verifique empréstimos vinculados).');
    }

    respEx(true, 'Exemplar excluído com sucesso.');
}

respEx(false, 'Ação inválida.');