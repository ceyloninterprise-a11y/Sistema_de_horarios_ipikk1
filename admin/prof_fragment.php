<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/../admin/auth_check.php';
$res=$mysqli->query("SELECT * FROM professores ORDER BY nome");
while($p=$res->fetch_assoc()){
  $n=htmlspecialchars($p['nome'],ENT_QUOTES);
  echo "<tr id='l{$p['id']}'>
    <td class='text-start fw-semibold ps-3'>$n</td>
    <td><span class='badge bg-secondary'>{$p['carga_maxima']} aulas</span></td>
    <td>
      <button type='button' class='btn btn-warning btn-sm me-1'
        onclick='editar({$p['id']},\"$n\",{$p['carga_maxima']})'>✏️</button>
      <button type='button' class='btn btn-danger btn-sm'
        onclick='confirmar({$p['id']},\"$n\")'>🗑️</button>
    </td></tr>";
}
