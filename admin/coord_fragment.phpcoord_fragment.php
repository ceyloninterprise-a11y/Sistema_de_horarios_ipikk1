<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/../admin/auth_check.php';
$res=$mysqli->query("SELECT * FROM coordenacoes ORDER BY nome");
while($c=$res->fetch_assoc()){$n=htmlspecialchars($c['nome'],ENT_QUOTES);
echo "<tr id='l{$c['id']}'><td class='text-start fw-semibold ps-3'>$n</td>
  <td>
    <button type='button' class='btn btn-warning btn-sm me-1' onclick='editar({$c['id']},\"$n\")'>✏️</button>
    <button type='button' class='btn btn-danger btn-sm' onclick='confirmar({$c['id']},\"$n\")'>🗑️</button>
  </td></tr>";}