<?php
session_start();
include("config.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php"); exit;
}

$nome  = trim($_POST['nome']  ?? '');
$senha = trim($_POST['senha'] ?? '');

if (empty($nome) || empty($senha)) {
    $_SESSION['login_erro'] = 'Preencha o nome e a senha.';
    header("Location: login.php"); exit;
}

$stmt = $mysqli->prepare("SELECT * FROM usuarios WHERE nome = ?");
$stmt->bind_param("s", $nome);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if (!$usuario) {
    $_SESSION['login_erro'] = 'Utilizador não encontrado.';
    header("Location: login.php"); exit;
}

/* Suporta senhas antigas (texto puro) e novas (password_hash) */
$senhaValida = password_verify($senha, $usuario['senha']) || $usuario['senha'] === $senha;

if (!$senhaValida) {
    $_SESSION['login_erro'] = 'Senha incorrecta.';
    header("Location: login.php"); exit;
}

$_SESSION['id_usuario'] = $usuario['id'];
$_SESSION['nome_usuario'] = $usuario['nome'];

if ($usuario['perfil'] === 'admin') {
    $_SESSION['tipo'] = 'ADMIN';
    header("Location: admin/painel_admin.php");
} else {
    $_SESSION['tipo'] = 'COORDENADOR';
    header("Location: coordenador/painel_coordenador.php");
}
exit;