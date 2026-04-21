<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';

header('Content-Type: application/json');

if (!isset($_POST['acao'])) {
    echo json_encode(["status" => "erro", "msg" => "Ação não informada"]);
    exit();
}

$acao = $_POST['acao'];

/* =====================
   GERAR NOME AUTOMÁTICO
===================== */
if ($acao === "gerar_nome") {

    $id_curso  = intval($_POST['id_curso']  ?? 0);
    $id_classe = intval($_POST['id_classe'] ?? 0);
    $turno     = trim($_POST['turno']       ?? '');
    $letra     = strtoupper(trim($_POST['letra'] ?? ''));

    if ($id_curso === 0 || $id_classe === 0 || $turno === "" || !preg_match('/^[A-Z]$/', $letra)) {
        echo json_encode(["status" => "erro", "nome" => "", "msg" => "Dados inválidos"]);
        exit();
    }

    $sql = $mysqli->prepare("SELECT sigla FROM cursos WHERE id=?");
    $sql->bind_param("i", $id_curso);
    $sql->execute();
    $curso = $sql->get_result()->fetch_assoc();

    $sql = $mysqli->prepare("SELECT nome_classe FROM classes WHERE id_classe=?");
    $sql->bind_param("i", $id_classe);
    $sql->execute();
    $classe = $sql->get_result()->fetch_assoc();

    if (!$curso || !$classe) {
        echo json_encode(["status" => "erro", "nome" => "", "msg" => "Curso ou classe não encontrado"]);
        exit();
    }

    $numero = preg_replace('/[^0-9]/', '', $classe['nome_classe']);
    $nome   = strtoupper($curso['sigla'] . $numero . $letra . substr($turno, 0, 1));

    echo json_encode(["status" => "ok", "nome" => $nome]);
    exit();
}

/* ─────────────────────────────
   FUNÇÕES AUXILIARES
───────────────────────────── */
function salaOcupada($mysqli, $sala, $turno, $excluirId = 0): bool {
    $sql = $mysqli->prepare("SELECT id FROM turmas WHERE sala=? AND turno=? AND id != ?");
    $sql->bind_param("ssi", $sala, $turno, $excluirId);
    $sql->execute();
    return $sql->get_result()->num_rows > 0;
}

function nomeExiste($mysqli, $nome, $excluirId = 0): bool {
    $sql = $mysqli->prepare("SELECT id FROM turmas WHERE nome=? AND id != ?");
    $sql->bind_param("si", $nome, $excluirId);
    $sql->execute();
    return $sql->get_result()->num_rows > 0;
}

/* =====================
   SALVAR TURMA
===================== */
if ($acao === "salvar") {

    $nome      = trim($_POST['nome']      ?? '');
    $turno     = trim($_POST['turno']     ?? '');
    $sala      = trim($_POST['sala']      ?? '');
    $id_curso  = intval($_POST['id_curso']  ?? 0);
    $id_classe = intval($_POST['id_classe'] ?? 0);

    /* 1. Validação básica primeiro */
    if (empty($nome) || empty($turno) || empty($sala) || $id_curso === 0 || $id_classe === 0) {
        echo json_encode(["status" => "erro", "msg" => "Preencha todos os campos"]);
        exit();
    }

    /* 2. Turno válido */
    if (!in_array($turno, ['manha', 'tarde'])) {
        echo json_encode(["status" => "erro", "msg" => "Turno inválido"]);
        exit();
    }

    /* 3. Nome duplicado */
    if (nomeExiste($mysqli, $nome)) {
        echo json_encode(["status" => "erro", "msg" => "Esta turma já está cadastrada!"]);
        exit();
    }

    /* 4. Sala ocupada no mesmo turno */
    if (salaOcupada($mysqli, $sala, $turno)) {
        echo json_encode(["status" => "erro", "msg" => "Esta sala já está ocupada neste turno!"]);
        exit();
    }

    $sql = $mysqli->prepare("INSERT INTO turmas(nome, turno, sala, id_curso, id_classe) VALUES(?,?,?,?,?)");
    if (!$sql) {
        echo json_encode(["status" => "erro", "msg" => "Erro interno"]);
        exit();
    }

    $sql->bind_param("sssii", $nome, $turno, $sala, $id_curso, $id_classe);

    if ($sql->execute()) {
        echo json_encode(["status" => "ok", "msg" => "Turma cadastrada com sucesso", "id" => $mysqli->insert_id]);
    } else {
        echo json_encode(["status" => "erro", "msg" => "Erro ao cadastrar"]);
    }

    exit();
}

/* =====================
   EDITAR TURMA
===================== */
if ($acao === "editar") {

    $id        = intval($_POST['id']        ?? 0);
    $nome      = trim($_POST['nome']        ?? '');
    $turno     = trim($_POST['turno']       ?? '');
    $sala      = trim($_POST['sala']        ?? '');
    $id_curso  = intval($_POST['id_curso']  ?? 0);
    $id_classe = intval($_POST['id_classe'] ?? 0);

    /* 1. Validação básica */
    if ($id === 0 || empty($nome) || empty($turno) || empty($sala) || $id_curso === 0 || $id_classe === 0) {
        echo json_encode(["status" => "erro", "msg" => "Preencha todos os campos"]);
        exit();
    }

    /* 2. Turno válido */
    if (!in_array($turno, ['manha', 'tarde'])) {
        echo json_encode(["status" => "erro", "msg" => "Turno inválido"]);
        exit();
    }

    /* 3. Nome duplicado (excluindo a própria turma) */
    if (nomeExiste($mysqli, $nome, $id)) {
        echo json_encode(["status" => "erro", "msg" => "Já existe uma turma com este nome!"]);
        exit();
    }

    /* 4. Sala ocupada (excluindo a própria turma) */
    if (salaOcupada($mysqli, $sala, $turno, $id)) {
        echo json_encode(["status" => "erro", "msg" => "Esta sala já está ocupada neste turno!"]);
        exit();
    }

    /* NOTA: htmlspecialchars NÃO se usa antes de gravar na BD.
       Dados são gravados em bruto — htmlspecialchars aplica-se só ao exibir em HTML. */
    $sql = $mysqli->prepare(
        "UPDATE turmas SET nome=?, turno=?, sala=?, id_curso=?, id_classe=? WHERE id=?"
    );
    $sql->bind_param("sssiii", $nome, $turno, $sala, $id_curso, $id_classe, $id);

    if ($sql->execute()) {
        echo json_encode(["status" => "ok", "msg" => "Turma actualizada com sucesso"]);
    } else {
        echo json_encode(["status" => "erro", "msg" => "Erro ao actualizar"]);
    }

    exit();
}

/* =====================
   ELIMINAR TURMA
===================== */
if ($acao === "eliminar") {

    $id = intval($_POST['id'] ?? 0);

    if ($id === 0) {
        echo json_encode(["status" => "erro", "msg" => "ID inválido"]);
        exit();
    }

    /* Verificar se há horários associados */
    $check = $mysqli->prepare("SELECT COUNT(*) as total FROM horarios WHERE id_turma=?");
    $check->bind_param("i", $id);
    $check->execute();
    $resultado = $check->get_result()->fetch_assoc();

    if ($resultado['total'] > 0) {
        echo json_encode([
            "status" => "erro",
            "msg"    => "Não é possível eliminar: existem {$resultado['total']} aula(s) no horário desta turma."
        ]);
        exit();
    }

    $sql = $mysqli->prepare("DELETE FROM turmas WHERE id=?");
    $sql->bind_param("i", $id);

    if ($sql->execute()) {
        echo json_encode(["status" => "ok", "msg" => "Turma eliminada"]);
    } else {
        echo json_encode(["status" => "erro", "msg" => "Erro ao eliminar"]);
    }

    exit();
}

echo json_encode(["status" => "erro", "msg" => "Ação inválida"]);
exit();