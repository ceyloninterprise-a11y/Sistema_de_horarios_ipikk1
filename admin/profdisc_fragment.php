<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/../admin/auth_check.php';
$res=$mysqli->query("SELECT pd.*,p.nome AS prof,d.nome AS disc FROM professores_disciplinas pd JOIN professores p ON pd.id_professor=p.id JOIN disciplinas d ON pd.id_disciplina=d.id ORDER BY p.nome,d.nome");
while($r=$res->fetch_assoc()){$np=htmlspecialchars($r['prof'],ENT_QUOTES);$nd=htmlspecialchars($r['disc'],ENT_QUOTES);
echo "<tr id='l{$r['id']}'><td class='fw-semibold'>$np</td><td>$nd</td>
  <td class='text-center'><button type='button' class='btn btn-danger btn-sm' onclick='confirmar({$r['id']},\"$np\",\"$nd\")'>🗑️</button></td></tr>";}