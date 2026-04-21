<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/../admin/auth_check.php';
$res=$mysqli->query("SELECT * FROM disciplinas ORDER BY nome");
while($d=$res->fetch_assoc()){$n=htmlspecialchars($d['nome'],ENT_QUOTES);
echo "<tr id='l{$d['id']}'><td class='text-start fw-semibold ps-3'>$n</td>
  <td><span class='badge bg-info text-dark'>{$d['carga_semanal']} tempos</span></td>
  <td>
    <button type='button' class='btn btn-warning btn-sm me-1' onclick='editar({$d['id']},\"$n\",{$d['carga_semanal']})'>✏️</button>
    <button type='button' class='btn btn-danger btn-sm' onclick='confirmar({$d['id']},\"$n\")'>🗑️</button>
  </td></tr>";}