<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/bdphp/conecta_bd.php';
require_once __DIR__ . '/funcoes/funcoes.php';

function respLivro(bool $ok, string $msg = '', $data = null): void {
    echo json_encode(['ok' => $ok, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

$acao = trim((string)($_REQUEST['acao'] ?? 'buscar'));

if ($acao === 'buscar') {
    $q = trim((string)($_GET['q'] ?? $_POST['q'] ?? ''));
    $like = '%' . $q . '%';

    $sql = "SELECT
                l.id AS livro_id,
                l.titulo,
                l.classificacaoIndicativa,
                GROUP_CONCAT(DISTINCT a.autor ORDER BY a.autor SEPARATOR ', ') AS autores,
                GROUP_CONCAT(DISTINCT CONCAT(ed.numeroEdicao, ' (', ed.isbn, ')') ORDER BY ed.numeroEdicao SEPARATOR ', ') AS edicoes
            FROM livro l
            LEFT JOIN autoria au ON au.livro_id = l.id
            LEFT JOIN autor a ON a.id = au.autor_id
            LEFT JOIN edicao ed ON ed.livro_id = l.id
            WHERE l.titulo LIKE ?
            GROUP BY l.id
            ORDER BY l.titulo";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $res = mysqli_stmt_get_result($stmt);
    $cards = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

    respLivro(true, '', $cards);
}

if ($acao === 'detalhes') {
    $livroId = filter_var($_GET['livro_id'] ?? $_POST['livro_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
    if (!$livroId) {
        respLivro(false, 'Livro inválido.');
    }

    $stmtLivro = $conexao->prepare(
        "SELECT
            l.id, l.titulo, l.sinopse, l.classificacaoIndicativa,
            c.nome AS genero_classificacao, c.codigoCDD,
            GROUP_CONCAT(DISTINCT a.autor ORDER BY a.autor SEPARATOR ', ') AS autores,
            GROUP_CONCAT(DISTINCT CONCAT('Ed. ', ed.numeroEdicao, ' - ', editora.nome, ' (', COALESCE(ed.anoPublicacao, 's/d'), ')') ORDER BY ed.numeroEdicao SEPARATOR ' | ') AS edicoes
         FROM livro l
         LEFT JOIN classificacao c ON c.id = l.classificacao_id
         LEFT JOIN autoria au ON au.livro_id = l.id
         LEFT JOIN autor a ON a.id = au.autor_id
         LEFT JOIN edicao ed ON ed.livro_id = l.id
         LEFT JOIN editora ON editora.id = ed.editora_id
         WHERE l.id = ?
         GROUP BY l.id"
    );
    $stmtLivro->bind_param('i', $livroId);
    $stmtLivro->execute();
    $livro = $stmtLivro->get_result()->fetch_assoc();

    if (!$livro) {
        respLivro(false, 'Livro não encontrado.');
    }

    $stmtEx = $conexao->prepare(
        "SELECT
            ex.id AS exemplar_id,
            ex.numeroPatrimono,
            ex.status AS status_cadastro,
            ed.numeroEdicao,
            es.identificacao AS estante,
            es.localizacao,
            CASE
                WHEN ex.status = 'descartado' THEN 'descartado'
                WHEN EXISTS (
                    SELECT 1 FROM emprestimo em
                    WHERE em.exemplar_id = ex.id AND em.dataEntrega IS NULL
                ) THEN 'emprestado'
                ELSE 'disponivel'
            END AS disponibilidade
         FROM exemplar ex
         JOIN edicao ed ON ed.id = ex.edicao_id
         LEFT JOIN estante es ON es.id = ex.estante_id
         WHERE ed.livro_id = ?
         ORDER BY ex.numeroPatrimono"
    );
    $stmtEx->bind_param('i', $livroId);
    $stmtEx->execute();
    $resEx = mysqli_stmt_get_result($stmtEx);
    $exemplares = $resEx ? $resEx->fetch_all(MYSQLI_ASSOC) : [];

    $curtidas = 0;
    if ($stmtCurt = $conexao->prepare("SELECT COUNT(*) AS total FROM curtida WHERE livro_id = ?")) {
        $stmtCurt->bind_param('i', $livroId);
        $stmtCurt->execute();
        $curtidas = (int)($stmtCurt->get_result()->fetch_assoc()['total'] ?? 0);
    }

    $comentarios = [];
    if ($stmtCom = $conexao->prepare(
        "SELECT cm.id, cm.texto, cm.dataComentario, p.nome AS autor_comentario
         FROM comentario cm
         LEFT JOIN pessoa p ON p.id = cm.pessoa_id
         WHERE cm.livro_id = ?
         ORDER BY cm.id DESC"
    )) {
        $stmtCom->bind_param('i', $livroId);
        $stmtCom->execute();
        $resCom = mysqli_stmt_get_result($stmtCom);
        $comentarios = $resCom ? $resCom->fetch_all(MYSQLI_ASSOC) : [];
    }

    respLivro(true, '', [
        'livro' => $livro,
        'exemplares' => $exemplares,
        'curtidas' => $curtidas,
        'comentarios' => $comentarios
    ]);
}

respLivro(false, 'Ação desconhecida.');
