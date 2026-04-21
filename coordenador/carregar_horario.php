<?php
include("../config.php");
require_once __DIR__ . '/auth_check.php';


$turma = $_GET['id_turma'];

$sql = "SELECT h.*, d.nome as disciplina, p.nome as professor
        FROM horarios h
        JOIN disciplinas d ON h.id_disciplina = d.id
        JOIN professores p ON h.id_professor = p.id
        WHERE id_turma = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $turma);
$stmt->execute();
$result = $stmt->get_result();

$aulas = [];

while($row = $result->fetch_assoc()){
    $aulas[] = $row;
}

echo json_encode($aulas);
