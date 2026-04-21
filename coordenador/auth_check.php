<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'COORDENADOR') {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) ||
        str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json');
        http_response_code(403);
        echo json_encode(['status' => 'erro', 'msg' => 'Não autorizado']);
    } else {
        header('Location: ../login.php');
    }
    exit;
}