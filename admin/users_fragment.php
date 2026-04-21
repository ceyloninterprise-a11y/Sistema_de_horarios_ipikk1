<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/../admin/auth_check.php';
$res=$mysqli->query("SELECT * FROM usuarios ORDER BY nome");
while($u=$res->fetch_assoc()){
  $n=htmlspecialchars($u['nome'],ENT_QUOTES);$e=htmlspecialchars($u['email'],ENT_QUOTES);
  $badge=$u['perfil']==='admin'?"<span class='badge-admin'>Admin</span>":"<span class='badge-coord'>Coordenador</span>";
  echo "<tr id='l{$u['id']}'><td class='fw-semibold'>$n</td><td class='text-muted'>$e</td>
    <td class='text-center'>$badge</td>
    <td class='text-center'>
      <button type='button' class='btn btn-warning btn-sm me-1' onclick='editar({$u['id']},\"$n\",\"$e\",\"{$u['perfil']}\")'>✏️</button>
      <button type='button' class='btn btn-danger btn-sm' onclick='confirmar({$u['id']},\"$n\")'>🗑️</button>
    </td></tr>";}