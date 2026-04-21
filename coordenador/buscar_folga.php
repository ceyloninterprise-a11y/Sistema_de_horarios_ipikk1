<?php
include("../config.php");
require_once __DIR__ . '/auth_check.php';

$id = $_GET['id_professor'];

$sql = "SELECT dia_semana FROM folga_professor WHERE id_professor = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$res = $stmt->get_result();

$dias = [];

while($row = $res->fetch_assoc()){
    $dias[] = $row['dia_semana'];
}

echo json_encode($dias);