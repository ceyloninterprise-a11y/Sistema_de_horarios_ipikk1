<?php
include("../config.php");
require_once __DIR__ . '/auth_check.php';

$turma  = $_POST['id_turma'];
$dia    = $_POST['dia_semana'];
$tempo  = $_POST['tempo'];
$disc   = $_POST['id_disciplina'];
$prof   = $_POST['id_professor'];

// ================================
// VALIDAR DISCIPLINA DA CLASSE
// ================================

$turma      = $_POST['id_turma'];
$disciplina = $_POST['id_disciplina'];

// 1️⃣ Buscar a classe da turma
$sqlClasse = "SELECT id_classe FROM turmas WHERE id = $turma";
$resClasse = $mysqli->query($sqlClasse);
$dadoClasse = $resClasse->fetch_assoc();

$idClasse = $dadoClasse['id_classe'];

// 2️⃣ Verificar se a disciplina pertence à classe
$sqlVerifica = "SELECT * FROM classe_disciplina
                WHERE id_classe = $idClasse
                AND id_disciplina = $disciplina";

$resVerifica = $mysqli->query($sqlVerifica);

if ($resVerifica->num_rows == 0) {
    echo "Esta disciplina não pertence à classe desta turma!";
    exit();
}
// =====================================
// 0️⃣ VERIFICAR SE PROFESSOR PODE LECIONAR A DISCIPLINA
// =====================================

$sqlVerificaDisc = "SELECT id FROM professores_disciplinas
                    WHERE id_professor = ?
                    AND id_disciplina = ?";

$stmt = $mysqli->prepare($sqlVerificaDisc);
$stmt->bind_param("ii", $prof, $disc);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    echo "Este professor não está habilitado para lecionar esta disciplina!";
    exit();
}

// =====================================
// 1️⃣ VERIFICAR CONFLITO DE PROFESSOR
// =====================================

$sqlConflito = "SELECT id FROM horarios 
                WHERE id_professor = ? 
                AND dia_semana = ? 
                AND tempo = ?";

$stmt = $mysqli->prepare($sqlConflito);
$stmt->bind_param("isi", $prof, $dia, $tempo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Professor já está em outra turma neste horário!";
    exit();
}

// =====================================
// 2️⃣ VERIFICAR DIA DE FOLGA
// =====================================

$sqlFolga = "SELECT id FROM folga_professor
             WHERE id_professor = ?
             AND dia_semana = ?";

$stmt = $mysqli->prepare($sqlFolga);
$stmt->bind_param("is", $prof, $dia);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Professor está de folga neste dia!";
    exit();
}

// =====================================
// 3️⃣ VERIFICAR LIMITE DE CARGA (25)
// =====================================

$sqlCarga = "SELECT COUNT(*) as total 
             FROM horarios
             WHERE id_professor = ?";

$stmt = $mysqli->prepare($sqlCarga);
$stmt->bind_param("i", $prof);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if ($result['total'] >= 24) {
    echo "Professor ultrapassou o limite de 24 tempos semanais!";
    exit();
}
// =====================================
// VERIFICAR CARGA SEMANAL DA DISCIPLINA
// =====================================

// Buscar carga semanal da disciplina
$sqlCargaDisc = "SELECT carga_semanal FROM disciplinas WHERE id = ?";
$stmt = $mysqli->prepare($sqlCargaDisc);
$stmt->bind_param("i", $disc);
$stmt->execute();
$resultCarga = $stmt->get_result()->fetch_assoc();

$cargaPermitida = $resultCarga['carga_semanal'];

// Contar quantas vezes a disciplina já aparece na turma
$sqlConta = "SELECT COUNT(*) as total
             FROM horarios
             WHERE id_turma = ?
             AND id_disciplina = ?";

$stmt = $mysqli->prepare($sqlConta);
$stmt->bind_param("ii", $turma, $disc);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

$totalAtual = $result['total'];

// Se estiver editando, precisamos ajustar
if (isset($_POST['modo']) && $_POST['modo'] == "alterar") {
    $totalAtual = $totalAtual - 1;
}

if ($totalAtual >= $cargaPermitida) {
    echo "Carga semanal da disciplina já atingida para esta turma!";
    exit();
}
// =====================================
// VERIFICAR DISCIPLINA DO CURSO OU GERAL
// =====================================

$sql = "
SELECT cd.id_disciplina 
FROM cursos_disciplinas cd
INNER JOIN turmas t ON cd.id_curso = t.id_curso
WHERE t.id = ?
AND cd.id_disciplina = ?

UNION

SELECT id_disciplina 
FROM cursos_disciplinas
WHERE id_curso = 9
AND id_disciplina = ?
";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("iii", $turma, $disc, $disc);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "Disciplina nao faz pate do plano curricular do curso em que na qual a turma pertence!";
    exit();
}
// =====================================
// 4️⃣ INSERIR OU ATUALIZAR
// =====================================

$sqlVerifica = "SELECT id FROM horarios
                WHERE id_turma = ?
                AND dia_semana = ?
                AND tempo = ?";

$stmt = $mysqli->prepare($sqlVerifica);
$stmt->bind_param("isi", $turma, $dia, $tempo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {

    $sqlUpdate = "UPDATE horarios
                  SET id_disciplina=?, id_professor=?
                  WHERE id_turma=? AND dia_semana=? AND tempo=?";

    $stmt2 = $mysqli->prepare($sqlUpdate);
    $stmt2->bind_param("iiisi", $disc, $prof, $turma, $dia, $tempo);
    $stmt2->execute();

    echo "ATUALIZADO";
} else {

    $sqlInsert = "INSERT INTO horarios
                  (id_turma, dia_semana, tempo, id_disciplina, id_professor)
                  VALUES (?, ?, ?, ?, ?)";

    $stmt2 = $mysqli->prepare($sqlInsert);
    $stmt2->bind_param("isiii", $turma, $dia, $tempo, $disc, $prof);
    $stmt2->execute();

    echo "SALVO";
}
