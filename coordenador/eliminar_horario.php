<?php
include("../config.php");
require_once __DIR__ . '/auth_check.php';

$turma = $_POST['id_turma'];
$dia   = $_POST['dia_semana'];
$tempo = $_POST['tempo'];

$sql = "DELETE FROM horarios 
        WHERE id_turma=? AND dia_semana=? AND tempo=?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("isi", $turma, $dia, $tempo);

$stmt->execute();

echo "OK";

?>