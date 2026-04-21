<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';

header('Content-Type: application/json');

if(!isset($_POST['acao'])){
    echo json_encode(["status"=>"erro","msg"=>"Ação não informada"]);
    exit();
}

$acao = $_POST['acao'];

/* =====================
   SALVAR
===================== */
if($acao=="salvar"){

    $nome = trim($_POST['nome']);
    $id_usuario = $_SESSION['id_usuario'];

    if($nome==""){
        echo json_encode(["status"=>"erro","msg"=>"Nome inválido"]);
        exit();
    }

    // evitar duplicado
    $check = $mysqli->prepare("SELECT id FROM coordenacoes WHERE nome=?");
    $check->bind_param("s",$nome);
    $check->execute();
    $res = $check->get_result();

    if($res->num_rows > 0){
        echo json_encode(["status"=>"erro","msg"=>"Coordenação já existe"]);
        exit();
    }

    $sql = $mysqli->prepare("INSERT INTO coordenacoes(nome,id_usuario) VALUES(?,?)");
    $sql->bind_param("si",$nome,$id_usuario);

    if($sql->execute()){
        echo json_encode(["status"=>"ok","msg"=>"Salvo com sucesso"]);
    }else{
        echo json_encode(["status"=>"erro","msg"=>$sql->error]);
    }

    exit();
}

/* =====================
   EDITAR
===================== */
if($acao=="editar"){

    $id = intval($_POST['id']);
    $nome = trim($_POST['nome']);

    $sql = $mysqli->prepare("UPDATE coordenacoes SET nome=? WHERE id=?");
    $sql->bind_param("si",$nome,$id);

    if($sql->execute()){
        echo json_encode(["status"=>"ok","msg"=>"Atualizado"]);
    }else{
        echo json_encode(["status"=>"erro","msg"=>$sql->error]);
    }

    exit();
}

/* =====================
   ELIMINAR
===================== */
if($acao=="eliminar"){

    $id = intval($_POST['id']);

    $sql = $mysqli->prepare("DELETE FROM coordenacoes WHERE id=?");
    $sql->bind_param("i",$id);

    if($sql->execute()){
        echo json_encode(["status"=>"ok"]);
    }else{
        echo json_encode(["status"=>"erro","msg"=>$sql->error]);
    }

    exit();
}
?>