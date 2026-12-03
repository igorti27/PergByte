<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/bdphp/conecta_bd.php';
require_once __DIR__ . '/funcoes/funcoes.php';


function respAuth(bool $ok, string $msg, $data = null): void {
    echo json_encode(['ok' => $ok, 'msg' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
    exit;
}

function senhaValidaRN002(string $senha): bool {
    $len = mb_strlen($senha, 'UTF-8');
    if ($len < 6 || $len > 10) {
        return false;
    }
    if (!preg_match('/[A-Z]/', $senha)) {
        return false;
    }
    if (!preg_match('/[a-z]/', $senha)) {
        return false;
    }
    if (!preg_match('/[0-9]/', $senha)) {
        return false;
    }
    if (!preg_match('/[^a-zA-Z0-9]/', $senha)) {
        return false;
    }
    return true;
}

$acao = trim((string)($_POST['acao'] ?? 'login'));

if ($acao === 'login') {
    $email = trim((string)($_POST['email'] ?? ''));
    $senha = (string)($_POST['senha'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
        respAuth(false, 'E-mail ou senha inválidos.');
    }

    $stmt = $conexao->prepare(
        "SELECT p.id AS pessoa_id, p.nome, p.email, p.senha,
                CASE
                    WHEN b.id IS NOT NULL AND b.admin = 1 THEN 'bibliotecario_admin'
                    WHEN b.id IS NOT NULL THEN 'bibliotecario'
                    WHEN l.id IS NOT NULL THEN 'leitor'
                    ELSE 'usuario'
                END AS perfil,
                l.id AS leitor_id,
                b.id AS bibliotecario_id
         FROM pessoa p
         LEFT JOIN leitor l ON l.pessoa_id = p.id
         LEFT JOIN bibliotecario b ON b.pessoa_id = p.id AND b.dataEgresso IS NULL
         WHERE p.email = ?
         LIMIT 1"
    );
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        respAuth(false, 'E-mail ou senha incorretos.');
    }

    $hashBanco = (string)$user['senha'];
    $autenticado = password_verify($senha, $hashBanco) || hash_equals($hashBanco, $senha);

    if (!$autenticado) {
        respAuth(false, 'E-mail ou senha incorretos.');
    }

    if (!password_verify($senha, $hashBanco)) {
        $novoHash = password_hash($senha, PASSWORD_DEFAULT);
        $upd = $conexao->prepare("UPDATE pessoa SET senha = ? WHERE id = ?");
        $upd->bind_param('si', $novoHash, $user['pessoa_id']);
        $upd->execute();
    }

    $_SESSION['usuario_id'] = (int)$user['pessoa_id'];
    $_SESSION['nome'] = $user['nome'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['perfil'] = $user['perfil'];
    $_SESSION['leitor_id'] = $user['leitor_id'] ? (int)$user['leitor_id'] : null;
    $_SESSION['bibliotecario_id'] = $user['bibliotecario_id'] ? (int)$user['bibliotecario_id'] : null;

    respAuth(true, 'Login realizado com sucesso.', [
        'redirect' => $_SESSION['perfil'] === 'leitor'
            ? 'pages/pesquisarlivros.php'
            : 'pages/livros.php',
        'perfil' => $_SESSION['perfil']
    ]);
}

if ($acao === 'recuperar_senha') {
    $email = trim((string)($_POST['email'] ?? ''));
    $novaSenha = (string)($_POST['nova_senha'] ?? '');
    $confirmarSenha = (string)($_POST['confirmar_senha'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        respAuth(false, 'Informe um e-mail válido.');
    }

    if ($novaSenha === '' || $confirmarSenha === '' || $novaSenha !== $confirmarSenha) {
        respAuth(false, 'A nova senha e a confirmação devem ser iguais.');
    }

    if (!senhaValidaRN002($novaSenha)) {
        respAuth(false, 'A senha deve ter de 6 a 10 caracteres, com 1 letra maiúscula, 1 minúscula, 1 número e 1 caractere especial.');
    }

    $check = $conexao->prepare("SELECT id FROM pessoa WHERE email = ? LIMIT 1");
    $check->bind_param('s', $email);
    $check->execute();
    $pessoa = $check->get_result()->fetch_assoc();

    if (!$pessoa) {
        respAuth(false, 'E-mail não encontrado no sistema.');
    }

    $hash = password_hash($novaSenha, PASSWORD_DEFAULT);
    $upd = $conexao->prepare("UPDATE pessoa SET senha = ? WHERE id = ?");
    $upd->bind_param('si', $hash, $pessoa['id']);
    $upd->execute();

    respAuth(true, 'Senha alterada com sucesso.');
}
respAuth(false, 'Ação inválida.');