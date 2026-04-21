<?php
/**
 * auth_check.php
 * Incluir no topo de TODOS os ficheiros da pasta admin/
 * que devolvem dados sensíveis.
 * 
 * Uso:  require_once __DIR__ . '/auth_check.php';
 *  ou:  require_once __DIR__ . '/../admin/auth_check.php';  (nos fragments)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'ADMIN') {
    // Se for pedido AJAX, devolver JSON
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