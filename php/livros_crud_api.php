<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/bdphp/conecta_bd.php';
require_once __DIR__ . '/funcoes/funcoes.php';

function respLiv(bool $ok, string $msg = '', $data = null): void {
    echo json_encode(['ok' => $ok, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION['usuario_id'])) {
    http_response_code(401);
    respLiv(false, 'Faça login para continuar.');
}
if (!in_array($_SESSION['perfil'] ?? '', ['bibliotecario_admin', 'bibliotecario'], true)) {
    http_response_code(403);
    respLiv(false, 'Você não tem permissão para gerenciar livros.');
}

$acao = trim((string)($_REQUEST['acao'] ?? 'listar'));

if ($acao === 'opcoes') {
    $classificacoes = $conexao->query("SELECT id, nome FROM classificacao ORDER BY nome")->fetch_all(MYSQLI_ASSOC);
    $autores = $conexao->query("SELECT id, autor FROM autor ORDER BY autor")->fetch_all(MYSQLI_ASSOC);
    respLiv(true, '', [
        'classificacoes' => $classificacoes,
        'autores' => $autores
    ]);
}

if ($acao === 'listar') {
    $q = trim((string)($_GET['q'] ?? ''));
    $like = '%' . $q . '%';

    $stmt = $conexao->prepare(
        "SELECT l.id, l.titulo, l.sinopse, l.classificacaoIndicativa, l.classificacao_id,
                GROUP_CONCAT(DISTINCT a.autor ORDER BY a.autor SEPARATOR ', ') AS autores,
                GROUP_CONCAT(DISTINCT au.autor_id ORDER BY au.autor_id SEPARATOR ',') AS autor_ids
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
    $autorIds = $_POST['autor_ids'] ?? [];
    if (!is_array($autorIds)) {
        $autorIds = [(int)($_POST['autor_id'] ?? 0)];
    }

    if ($titulo === '') {
        respLiv(false, 'Informe o título do livro.');
    }

    $classParam = $classId > 0 ? $classId : null;
    $conexao->begin_transaction();
    $stmt = $conexao->prepare("INSERT INTO livro (titulo, sinopse, classificacaoIndicativa, classificacao_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('sssi', $titulo, $sinopse, $classIndic, $classParam);

    if (!$stmt->execute()) {
        $conexao->rollback();
        respLiv(false, 'Erro ao cadastrar livro.');
    }

    $novoId = (int)$conexao->insert_id;

    foreach ($autorIds as $autorId) {
        $autorId = (int)$autorId;
        if ($autorId <= 0) continue;
        $aut = $conexao->prepare("INSERT IGNORE INTO autoria (livro_id, autor_id) VALUES (?, ?)");
        $aut->bind_param('ii', $novoId, $autorId);
        if (!$aut->execute()) {
            $conexao->rollback();
            respLiv(false, 'Erro ao vincular autor ao livro.');
        }
    }
    $conexao->commit();

    respLiv(true, 'Livro cadastrado com sucesso.', ['id' => $novoId]);
}

if ($acao === 'editar') {
    $id = (int)($_POST['id'] ?? 0);
    $titulo = trim((string)($_POST['titulo'] ?? ''));
    $sinopse = trim((string)($_POST['sinopse'] ?? ''));
    $classIndic = trim((string)($_POST['classificacaoIndicativa'] ?? 'Livre'));
    $classId = (int)($_POST['classificacao_id'] ?? 0);
    $autorIds = $_POST['autor_ids'] ?? [];

    if ($id <= 0 || $titulo === '') {
        respLiv(false, 'Dados inválidos para editar o livro.');
    }

    $classParam = $classId > 0 ? $classId : null;
    $conexao->begin_transaction();
    $stmt = $conexao->prepare("UPDATE livro SET titulo = ?, sinopse = ?, classificacaoIndicativa = ?, classificacao_id = ? WHERE id = ?");
    $stmt->bind_param('sssii', $titulo, $sinopse, $classIndic, $classParam, $id);

    if (!$stmt->execute()) {
        $conexao->rollback();
        respLiv(false, 'Erro ao atualizar livro.');
    }

    if (isset($_POST['atualizar_autores']) && $_POST['atualizar_autores'] === '1') {
        if (!is_array($autorIds)) $autorIds = [];
        $del = $conexao->prepare("DELETE FROM autoria WHERE livro_id = ?");
        $del->bind_param('i', $id);
        if (!$del->execute()) {
            $conexao->rollback();
            respLiv(false, 'Erro ao atualizar os autores do livro.');
        }
        foreach ($autorIds as $autorId) {
            $autorId = (int)$autorId;
            if ($autorId <= 0) continue;
            $aut = $conexao->prepare("INSERT IGNORE INTO autoria (livro_id, autor_id) VALUES (?, ?)");
            $aut->bind_param('ii', $id, $autorId);
            if (!$aut->execute()) {
                $conexao->rollback();
                respLiv(false, 'Erro ao vincular autor ao livro.');
            }
        }
    }
    $conexao->commit();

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