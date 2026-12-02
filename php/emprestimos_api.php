<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/bdphp/conecta_bd.php';
require_once __DIR__ . '/funcoes/funcoes.php';

function respEmp(bool $ok, string $msg = '', $data = null): void {
    echo json_encode(['ok' => $ok, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

$acao = trim((string)($_REQUEST['acao'] ?? 'listar'));

if ($acao === 'listar') {
    $filtro = trim((string)($_GET['status'] ?? 'todos'));

    $sql = "SELECT
                em.id,
                em.exemplar_id,
                em.leitor_id,
                em.dataEmprestimo,
                em.dataPrevistaDevolucao,
                em.dataEntrega,
                ex.numeroPatrimono,
                l.titulo AS livro_titulo,
                p.nome AS leitor_nome,
                CASE
                    WHEN em.dataEntrega IS NOT NULL AND DATE(em.dataEntrega) > DATE(em.dataPrevistaDevolucao) THEN 'entregue_com_atraso'
                    WHEN em.dataEntrega IS NOT NULL AND DATE(em.dataEntrega) <= DATE(em.dataPrevistaDevolucao) THEN 'entregue_no_prazo'
                    WHEN em.dataEntrega IS NULL AND CURDATE() > DATE(em.dataPrevistaDevolucao) THEN 'atrasado'
                    ELSE 'em_andamento'
                END AS status_emprestimo,
                CASE
                    WHEN em.dataEntrega IS NOT NULL AND DATE(em.dataEntrega) > DATE(em.dataPrevistaDevolucao) THEN 'amarelo'
                    WHEN em.dataEntrega IS NOT NULL AND DATE(em.dataEntrega) <= DATE(em.dataPrevistaDevolucao) THEN 'verde'
                    WHEN em.dataEntrega IS NULL AND CURDATE() > DATE(em.dataPrevistaDevolucao) THEN 'vermelho'
                    ELSE 'neutro'
                END AS cor_indicador
            FROM emprestimo em
            JOIN exemplar ex ON ex.id = em.exemplar_id
            JOIN edicao ed ON ed.id = ex.edicao_id
            JOIN livro l ON l.id = ed.livro_id
            JOIN leitor le ON le.id = em.leitor_id
            JOIN pessoa p ON p.id = le.pessoa_id
            ORDER BY em.id DESC";

    $res = $conexao->query($sql);
    $lista = [];

    if ($res) {
        while ($row = $res->fetch_assoc()) {
            if ($filtro !== 'todos' && $filtro !== '' && $row['status_emprestimo'] !== $filtro) {
                continue;
            }
            $lista[] = $row;
        }
    }

    respEmp(true, '', $lista);
}

if ($acao === 'criar') {
    $exemplarId = (int)($_POST['exemplar_id'] ?? 0);
    $leitorId = (int)($_POST['leitor_id'] ?? 0);
    $dataEmprestimo = trim((string)($_POST['dataEmprestimo'] ?? date('Y-m-d')));
    $dataPrevista = trim((string)($_POST['dataPrevistaDevolucao'] ?? ''));

    if ($exemplarId <= 0 || $leitorId <= 0 || $dataPrevista === '') {
        respEmp(false, 'Preencha exemplar, leitor e data prevista de devolução.');
    }

    $chkEx = $conexao->prepare("SELECT status FROM exemplar WHERE id = ? LIMIT 1");
    $chkEx->bind_param('i', $exemplarId);
    $chkEx->execute();
    $ex = $chkEx->get_result()->fetch_assoc();
    if (!$ex || $ex['status'] === 'descartado') {
        respEmp(false, 'Exemplar indisponível ou descartado.');
    }

    $chkEmp = $conexao->prepare("SELECT id FROM emprestimo WHERE exemplar_id = ? AND dataEntrega IS NULL LIMIT 1");
    $chkEmp->bind_param('i', $exemplarId);
    $chkEmp->execute();
    if ($chkEmp->get_result()->num_rows > 0) {
        respEmp(false, 'Este exemplar já possui empréstimo ativo.');
    }

    $stmt = $conexao->prepare("INSERT INTO emprestimo (exemplar_id, leitor_id, dataEmprestimo, dataPrevistaDevolucao) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('iiss', $exemplarId, $leitorId, $dataEmprestimo, $dataPrevista);

    if (!$stmt->execute()) {
        respEmp(false, 'Erro ao registrar empréstimo.');
    }

    respEmp(true, 'Empréstimo registrado com sucesso.', ['id' => $conexao->insert_id]);
}

if ($acao === 'devolver') {
    $id = (int)($_POST['id'] ?? 0);
    $dataEntrega = trim((string)($_POST['dataEntrega'] ?? date('Y-m-d')));

    if ($id <= 0) {
        respEmp(false, 'Empréstimo inválido.');
    }

    $stmt = $conexao->prepare("UPDATE emprestimo SET dataEntrega = ? WHERE id = ?");
    $stmt->bind_param('si', $dataEntrega, $id);

    if (!$stmt->execute()) {
        respEmp(false, 'Erro ao registrar devolução.');
    }

    respEmp(true, 'Devolução registrada com sucesso.');
}

if ($acao === 'editar') {
    $id = (int)($_POST['id'] ?? 0);
    $dataPrevista = trim((string)($_POST['dataPrevistaDevolucao'] ?? ''));
    $dataEntregaRaw = trim((string)($_POST['dataEntrega'] ?? ''));
    $dataEntrega = $dataEntregaRaw === '' ? null : $dataEntregaRaw;

    if ($id <= 0 || $dataPrevista === '') {
        respEmp(false, 'Dados inválidos para atualização.');
    }

    $stmt = $conexao->prepare("UPDATE emprestimo SET dataPrevistaDevolucao = ?, dataEntrega = ? WHERE id = ?");
    $stmt->bind_param('ssi', $dataPrevista, $dataEntrega, $id);

    if (!$stmt->execute()) {
        respEmp(false, 'Erro ao atualizar empréstimo.');
    }

    respEmp(true, 'Empréstimo atualizado com sucesso.');
}

if ($acao === 'excluir') {
    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
    if ($id <= 0) {
        respEmp(false, 'ID inválido.');
    }

    $stmt = $conexao->prepare("DELETE FROM emprestimo WHERE id = ?");
    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        respEmp(false, 'Não foi possível excluir o empréstimo.');
    }

    respEmp(true, 'Empréstimo excluído com sucesso.');
}

respEmp(false, 'Ação inválida.');
