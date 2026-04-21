<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/../admin/auth_check.php';
$dias=['Segunda'=>'Segunda-feira','Terca'=>'Terça-feira','Quarta'=>'Quarta-feira','Quinta'=>'Quinta-feira','Sexta'=>'Sexta-feira'];
$res=$mysqli->query("SELECT f.*,p.nome AS prof FROM folga_professor f JOIN professores p ON f.id_professor=p.id ORDER BY p.nome,f.dia_semana");
while($r=$res->fetch_assoc()){$n=htmlspecialchars($r['prof'],ENT_QUOTES);$dl=$dias[$r['dia_semana']]??$r['dia_semana'];
echo "<tr id='l{$r['id']}'><td class='text-start fw-semibold ps-3'>$n</td>
  <td><span class='day-badge'>$dl</span></td>
  <td><button type='button' class='btn btn-danger btn-sm' onclick='confirmar({$r['id']},\"$n\",\"$dl\")'>🗑️</button></td></tr>";}