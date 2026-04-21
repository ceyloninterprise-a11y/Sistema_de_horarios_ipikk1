<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/../admin/auth_check.php';
$res=$mysqli->query("SELECT cd.*,c.nome AS curso,d.nome AS disc FROM cursos_disciplinas cd JOIN cursos c ON cd.id_curso=c.id JOIN disciplinas d ON cd.id_disciplina=d.id ORDER BY c.nome,d.nome");
while($r=$res->fetch_assoc()){$nc=htmlspecialchars($r['curso'],ENT_QUOTES);$nd=htmlspecialchars($r['disc'],ENT_QUOTES);
echo "<tr id='l{$r['id']}'><td class='fw-semibold'>$nc</td><td>$nd</td>
  <td class='text-center'><button type='button' class='btn btn-danger btn-sm' onclick='confirmar({$r['id']},\"$nc\",\"$nd\")'>🗑️</button></td></tr>";}