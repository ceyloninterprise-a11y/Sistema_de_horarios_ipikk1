<?php
include("../config.php");
require_once __DIR__ . '/auth_check.php';

$id_professor = $_GET['id_professor'];

$sql = "
SELECT 
h.dia_semana,
h.tempo,
d.nome as disciplina,
t.nome as turma,
t.sala
FROM horarios h
JOIN disciplinas d ON h.id_disciplina = d.id
JOIN turmas t ON h.id_turma = t.id
WHERE h.id_professor = ?
";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id_professor);
$stmt->execute();

$res = $stmt->get_result();

$dados = [];

while($row = $res->fetch_assoc()){
    $dados[] = $row;
}

echo json_encode($dados);