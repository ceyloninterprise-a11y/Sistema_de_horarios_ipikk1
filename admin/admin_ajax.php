<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';
header('Content-Type: application/json');

if ($_SESSION['tipo'] !== 'ADMIN') {
    echo json_encode(["status"=>"erro","msg"=>"Não autorizado"]); exit();
}
if (!isset($_POST['modulo'], $_POST['acao'])) {
    echo json_encode(["status"=>"erro","msg"=>"Dados incompletos"]); exit();
}

$modulo = $_POST['modulo'];
$acao   = $_POST['acao'];

/* ══════════════════════════════════════════
   HELPER: verificar duplicado
══════════════════════════════════════════ */
function existe($mysqli, $tabela, $campo, $valor, $excluirId = 0): bool {
    $sql = $mysqli->prepare("SELECT id FROM `$tabela` WHERE `$campo`=? AND id != ?");
    $sql->bind_param("si", $valor, $excluirId);
    $sql->execute();
    return $sql->get_result()->num_rows > 0;
}

/* ══════════════════════════════════════════
   MÓDULO: PROFESSORES
══════════════════════════════════════════ */
if ($modulo === 'professores') {

    if ($acao === 'salvar') {
        $nome  = trim($_POST['nome'] ?? '');
        $carga = intval($_POST['carga_maxima'] ?? 25);
        if (empty($nome)) { echo json_encode(["status"=>"erro","msg"=>"Nome obrigatório"]); exit(); }
        if (existe($mysqli,'professores','nome',$nome)) {
            echo json_encode(["status"=>"erro","msg"=>"Professor já existe"]); exit();
        }
        $sql = $mysqli->prepare("INSERT INTO professores(nome,carga_maxima) VALUES(?,?)");
        $sql->bind_param("si",$nome,$carga);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Professor cadastrado","id"=>$mysqli->insert_id])
            : json_encode(["status"=>"erro","msg"=>"Erro ao cadastrar"]);
        exit();
    }

    if ($acao === 'editar') {
        $id    = intval($_POST['id'] ?? 0);
        $nome  = trim($_POST['nome'] ?? '');
        $carga = intval($_POST['carga_maxima'] ?? 25);
        if ($id === 0 || empty($nome)) { echo json_encode(["status"=>"erro","msg"=>"Dados inválidos"]); exit(); }
        if (existe($mysqli,'professores','nome',$nome,$id)) {
            echo json_encode(["status"=>"erro","msg"=>"Já existe outro professor com este nome"]); exit();
        }
        $sql = $mysqli->prepare("UPDATE professores SET nome=?,carga_maxima=? WHERE id=?");
        $sql->bind_param("sii",$nome,$carga,$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Actualizado com sucesso"])
            : json_encode(["status"=>"erro","msg"=>"Erro ao actualizar"]);
        exit();
    }

    if ($acao === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        $chk = $mysqli->prepare("SELECT COUNT(*) as t FROM horarios WHERE id_professor=?");
        $chk->bind_param("i",$id); $chk->execute();
        $t = $chk->get_result()->fetch_assoc()['t'];
        if ($t > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Não é possível eliminar: professor tem $t aula(s) no horário"]); exit();
        }
        $sql = $mysqli->prepare("DELETE FROM professores WHERE id=?");
        $sql->bind_param("i",$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Eliminado"])
            : json_encode(["status"=>"erro","msg"=>"Erro ao eliminar"]);
        exit();
    }
}

/* ══════════════════════════════════════════
   MÓDULO: DISCIPLINAS
══════════════════════════════════════════ */
if ($modulo === 'disciplinas') {

    if ($acao === 'salvar') {
        $nome  = trim($_POST['nome'] ?? '');
        $carga = intval($_POST['carga_semanal'] ?? 6);
        if (empty($nome)) { echo json_encode(["status"=>"erro","msg"=>"Nome obrigatório"]); exit(); }
        if (existe($mysqli,'disciplinas','nome',$nome)) {
            echo json_encode(["status"=>"erro","msg"=>"Disciplina já existe"]); exit();
        }
        $sql = $mysqli->prepare("INSERT INTO disciplinas(nome,carga_semanal) VALUES(?,?)");
        $sql->bind_param("si",$nome,$carga);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Disciplina cadastrada","id"=>$mysqli->insert_id])
            : json_encode(["status"=>"erro","msg"=>"Erro ao cadastrar"]);
        exit();
    }

    if ($acao === 'editar') {
        $id    = intval($_POST['id'] ?? 0);
        $nome  = trim($_POST['nome'] ?? '');
        $carga = intval($_POST['carga_semanal'] ?? 6);
        if (existe($mysqli,'disciplinas','nome',$nome,$id)) {
            echo json_encode(["status"=>"erro","msg"=>"Já existe outra disciplina com este nome"]); exit();
        }
        $sql = $mysqli->prepare("UPDATE disciplinas SET nome=?,carga_semanal=? WHERE id=?");
        $sql->bind_param("sii",$nome,$carga,$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Actualizado"])
            : json_encode(["status"=>"erro","msg"=>"Erro ao actualizar"]);
        exit();
    }

    if ($acao === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        $chk = $mysqli->prepare("SELECT COUNT(*) as t FROM horarios WHERE id_disciplina=?");
        $chk->bind_param("i",$id); $chk->execute();
        $t = $chk->get_result()->fetch_assoc()['t'];
        if ($t > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Não é possível eliminar: disciplina tem $t aula(s) no horário"]); exit();
        }
        $sql = $mysqli->prepare("DELETE FROM disciplinas WHERE id=?");
        $sql->bind_param("i",$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok"])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }
}

/* ══════════════════════════════════════════
   MÓDULO: CURSOS
══════════════════════════════════════════ */
if ($modulo === 'cursos') {

    if ($acao === 'salvar') {
        $nome   = trim($_POST['nome'] ?? '');
        $sigla  = strtoupper(trim($_POST['sigla'] ?? ''));
        $id_coo = intval($_POST['id_coordenacao'] ?? 0);
        if (empty($nome) || empty($sigla) || $id_coo === 0) {
            echo json_encode(["status"=>"erro","msg"=>"Preencha todos os campos"]); exit();
        }
        if (existe($mysqli,'cursos','nome',$nome)) {
            echo json_encode(["status"=>"erro","msg"=>"Curso já existe"]); exit();
        }
        $sql = $mysqli->prepare("INSERT INTO cursos(nome,sigla,id_coordenacao) VALUES(?,?,?)");
        $sql->bind_param("ssi",$nome,$sigla,$id_coo);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Curso cadastrado","id"=>$mysqli->insert_id])
            : json_encode(["status"=>"erro","msg"=>"Erro ao cadastrar"]);
        exit();
    }

    if ($acao === 'editar') {
        $id     = intval($_POST['id'] ?? 0);
        $nome   = trim($_POST['nome'] ?? '');
        $sigla  = strtoupper(trim($_POST['sigla'] ?? ''));
        $id_coo = intval($_POST['id_coordenacao'] ?? 0);
        if ($id === 0 || empty($nome) || empty($sigla) || $id_coo === 0) {
            echo json_encode(["status"=>"erro","msg"=>"Dados inválidos"]); exit();
        }
        if (existe($mysqli,'cursos','nome',$nome,$id)) {
            echo json_encode(["status"=>"erro","msg"=>"Já existe outro curso com este nome"]); exit();
        }
        $sql = $mysqli->prepare("UPDATE cursos SET nome=?,sigla=?,id_coordenacao=? WHERE id=?");
        $sql->bind_param("ssii",$nome,$sigla,$id_coo,$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Actualizado"])
            : json_encode(["status"=>"erro","msg"=>"Erro ao actualizar"]);
        exit();
    }

    if ($acao === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        $chk = $mysqli->prepare("SELECT COUNT(*) as t FROM turmas WHERE id_curso=?");
        $chk->bind_param("i",$id); $chk->execute();
        $t = $chk->get_result()->fetch_assoc()['t'];
        if ($t > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Não é possível eliminar: curso tem $t turma(s)"]); exit();
        }
        $sql = $mysqli->prepare("DELETE FROM cursos WHERE id=?");
        $sql->bind_param("i",$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok"])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }
}

/* ══════════════════════════════════════════
   MÓDULO: COORDENAÇÕES
══════════════════════════════════════════ */
if ($modulo === 'coordenacoes') {

    if ($acao === 'salvar') {
        $nome = trim($_POST['nome'] ?? '');
        $id_u = intval($_SESSION['id_usuario']);
        if (empty($nome)) { echo json_encode(["status"=>"erro","msg"=>"Nome obrigatório"]); exit(); }
        if (existe($mysqli,'coordenacoes','nome',$nome)) {
            echo json_encode(["status"=>"erro","msg"=>"Coordenação já existe"]); exit();
        }
        $sql = $mysqli->prepare("INSERT INTO coordenacoes(nome,id_usuario) VALUES(?,?)");
        $sql->bind_param("si",$nome,$id_u);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Coordenação cadastrada","id"=>$mysqli->insert_id])
            : json_encode(["status"=>"erro","msg"=>"Erro ao cadastrar"]);
        exit();
    }

    if ($acao === 'editar') {
        $id   = intval($_POST['id'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        if ($id === 0 || empty($nome)) { echo json_encode(["status"=>"erro","msg"=>"Dados inválidos"]); exit(); }
        if (existe($mysqli,'coordenacoes','nome',$nome,$id)) {
            echo json_encode(["status"=>"erro","msg"=>"Já existe outra coordenação com este nome"]); exit();
        }
        $sql = $mysqli->prepare("UPDATE coordenacoes SET nome=? WHERE id=?");
        $sql->bind_param("si",$nome,$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Actualizado"])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }

    if ($acao === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        $chk = $mysqli->prepare("SELECT COUNT(*) as t FROM cursos WHERE id_coordenacao=?");
        $chk->bind_param("i",$id); $chk->execute();
        $t = $chk->get_result()->fetch_assoc()['t'];
        if ($t > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Não é possível eliminar: coordenação tem $t curso(s)"]); exit();
        }
        $sql = $mysqli->prepare("DELETE FROM coordenacoes WHERE id=?");
        $sql->bind_param("i",$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok"])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }
}

/* ══════════════════════════════════════════
   MÓDULO: USUÁRIOS
══════════════════════════════════════════ */
if ($modulo === 'usuarios') {

    if ($acao === 'salvar') {
        $nome  = trim($_POST['nome']  ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = trim($_POST['senha'] ?? '');
        $perfil = $_POST['perfil'] ?? 'coordenador';

        if (empty($nome) || empty($email) || empty($senha)) {
            echo json_encode(["status"=>"erro","msg"=>"Preencha todos os campos"]); exit();
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["status"=>"erro","msg"=>"Email inválido"]); exit();
        }
        // Verificar email único
        $chkEmail = $mysqli->prepare("SELECT id FROM usuarios WHERE email=?");
        $chkEmail->bind_param("s",$email); $chkEmail->execute();
        if ($chkEmail->get_result()->num_rows > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Este email já está em uso"]); exit();
        }

        $hashSenha = password_hash($senha, PASSWORD_BCRYPT);
        $sql = $mysqli->prepare("INSERT INTO usuarios(nome,email,senha,perfil) VALUES(?,?,?,?)");
        $sql->bind_param("ssss",$nome,$email,$hashSenha,$perfil);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Utilizador criado","id"=>$mysqli->insert_id])
            : json_encode(["status"=>"erro","msg"=>"Erro ao criar"]);
        exit();
    }

    if ($acao === 'editar') {
        $id     = intval($_POST['id']    ?? 0);
        $nome   = trim($_POST['nome']   ?? '');
        $email  = trim($_POST['email']  ?? '');
        $perfil = $_POST['perfil']      ?? 'coordenador';
        $novaSenha = trim($_POST['nova_senha'] ?? '');

        if ($id === 0 || empty($nome) || empty($email)) {
            echo json_encode(["status"=>"erro","msg"=>"Dados inválidos"]); exit();
        }
        // Email único (excluindo o próprio)
        $chkEmail = $mysqli->prepare("SELECT id FROM usuarios WHERE email=? AND id!=?");
        $chkEmail->bind_param("si",$email,$id); $chkEmail->execute();
        if ($chkEmail->get_result()->num_rows > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Email já está em uso"]); exit();
        }

        if (!empty($novaSenha)) {
            $hash = password_hash($novaSenha, PASSWORD_BCRYPT);
            $sql = $mysqli->prepare("UPDATE usuarios SET nome=?,email=?,perfil=?,senha=? WHERE id=?");
            $sql->bind_param("ssssi",$nome,$email,$perfil,$hash,$id);
        } else {
            $sql = $mysqli->prepare("UPDATE usuarios SET nome=?,email=?,perfil=? WHERE id=?");
            $sql->bind_param("sssi",$nome,$email,$perfil,$id);
        }
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Actualizado"])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }

    if ($acao === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        // Não eliminar o último admin
        $chk = $mysqli->prepare("SELECT perfil FROM usuarios WHERE id=?");
        $chk->bind_param("i",$id); $chk->execute();
        $u = $chk->get_result()->fetch_assoc();
        if ($u['perfil'] === 'admin') {
            $cnt = $mysqli->query("SELECT COUNT(*) as t FROM usuarios WHERE perfil='admin'")->fetch_assoc()['t'];
            if ($cnt <= 1) {
                echo json_encode(["status"=>"erro","msg"=>"Não é possível eliminar o último administrador"]); exit();
            }
        }
        $sql = $mysqli->prepare("DELETE FROM usuarios WHERE id=?");
        $sql->bind_param("i",$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok"])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }
}

/* ══════════════════════════════════════════
   MÓDULO: FOLGAS
══════════════════════════════════════════ */
if ($modulo === 'folgas') {

    if ($acao === 'salvar') {
        $id_prof = intval($_POST['id_professor'] ?? 0);
        $dia     = trim($_POST['dia_semana']     ?? '');
        $diasValidos = ['Segunda','Terca','Quarta','Quinta','Sexta'];

        if ($id_prof === 0 || !in_array($dia, $diasValidos)) {
            echo json_encode(["status"=>"erro","msg"=>"Seleccione professor e dia"]); exit();
        }
        // Verificar duplicado
        $chk = $mysqli->prepare("SELECT id FROM folga_professor WHERE id_professor=? AND dia_semana=?");
        $chk->bind_param("is",$id_prof,$dia); $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Este professor já tem folga registada neste dia"]); exit();
        }
        $sql = $mysqli->prepare("INSERT INTO folga_professor(id_professor,dia_semana) VALUES(?,?)");
        $sql->bind_param("is",$id_prof,$dia);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Folga registada","id"=>$mysqli->insert_id])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }

    if ($acao === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        $sql = $mysqli->prepare("DELETE FROM folga_professor WHERE id=?");
        $sql->bind_param("i",$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok"])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }
}

/* ══════════════════════════════════════════
   MÓDULO: PROFESSOR-DISCIPLINA
══════════════════════════════════════════ */
if ($modulo === 'prof_disc') {

    if ($acao === 'salvar') {
        $id_prof = intval($_POST['id_professor']  ?? 0);
        $id_disc = intval($_POST['id_disciplina'] ?? 0);
        if ($id_prof === 0 || $id_disc === 0) {
            echo json_encode(["status"=>"erro","msg"=>"Seleccione professor e disciplina"]); exit();
        }
        $chk = $mysqli->prepare("SELECT id FROM professores_disciplinas WHERE id_professor=? AND id_disciplina=?");
        $chk->bind_param("ii",$id_prof,$id_disc); $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Associação já existe"]); exit();
        }
        $sql = $mysqli->prepare("INSERT INTO professores_disciplinas(id_professor,id_disciplina) VALUES(?,?)");
        $sql->bind_param("ii",$id_prof,$id_disc);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Associação criada","id"=>$mysqli->insert_id])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }

    if ($acao === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        $sql = $mysqli->prepare("DELETE FROM professores_disciplinas WHERE id=?");
        $sql->bind_param("i",$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok"])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }
}

/* ══════════════════════════════════════════
   MÓDULO: CURSO-DISCIPLINA
══════════════════════════════════════════ */
if ($modulo === 'curso_disc') {

    if ($acao === 'salvar') {
        $id_curso = intval($_POST['id_curso']       ?? 0);
        $id_disc  = intval($_POST['id_disciplina']  ?? 0);
        if ($id_curso === 0 || $id_disc === 0) {
            echo json_encode(["status"=>"erro","msg"=>"Seleccione curso e disciplina"]); exit();
        }
        $chk = $mysqli->prepare("SELECT id FROM cursos_disciplinas WHERE id_curso=? AND id_disciplina=?");
        $chk->bind_param("ii",$id_curso,$id_disc); $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Associação já existe"]); exit();
        }
        $sql = $mysqli->prepare("INSERT INTO cursos_disciplinas(id_curso,id_disciplina) VALUES(?,?)");
        $sql->bind_param("ii",$id_curso,$id_disc);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Associação criada","id"=>$mysqli->insert_id])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }

    if ($acao === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        $sql = $mysqli->prepare("DELETE FROM cursos_disciplinas WHERE id=?");
        $sql->bind_param("i",$id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok"])
            : json_encode(["status"=>"erro","msg"=>"Erro"]);
        exit();
    }
}

/* ══════════════════════════════════════════
   MÓDULO: classe_disc  (classe_disciplina)
══════════════════════════════════════════ */
if ($modulo === 'classe_disc') {

    if ($acao === 'salvar') {
        $id_classe = intval($_POST['id_classe']     ?? 0);
        $id_disc   = intval($_POST['id_disciplina'] ?? 0);

        if ($id_classe === 0 || $id_disc === 0) {
            echo json_encode(["status"=>"erro","msg"=>"Selecione a classe e a disciplina"]); exit();
        }

        // verificar duplicado
        $chk = $mysqli->prepare("SELECT id FROM classe_disciplina WHERE id_classe=? AND id_disciplina=?");
        $chk->bind_param("ii", $id_classe, $id_disc);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            echo json_encode(["status"=>"erro","msg"=>"Esta disciplina já está associada a esta classe"]); exit();
        }

        $ins = $mysqli->prepare("INSERT INTO classe_disciplina(id_classe, id_disciplina) VALUES(?,?)");
        $ins->bind_param("ii", $id_classe, $id_disc);
        if (!$ins->execute()) {
            echo json_encode(["status"=>"erro","msg"=>"Erro ao guardar"]); exit();
        }
        $novoId = $mysqli->insert_id;

        // buscar nomes para devolver ao frontend
        $row = $mysqli->query("
            SELECT cl.nome_classe, d.nome AS nome_disc
            FROM classes cl, disciplinas d
            WHERE cl.id_classe = $id_classe AND d.id = $id_disc
        ")->fetch_assoc();

        echo json_encode([
            "status"     => "ok",
            "msg"        => "Associação criada com sucesso",
            "id"         => $novoId,
            "nome_classe"=> $row['nome_classe'],
            "nome_disc"  => $row['nome_disc']
        ]);
        exit();
    }

    if ($acao === 'eliminar') {
        $id = intval($_POST['id'] ?? 0);
        $sql = $mysqli->prepare("DELETE FROM classe_disciplina WHERE id=?");
        $sql->bind_param("i", $id);
        echo $sql->execute()
            ? json_encode(["status"=>"ok","msg"=>"Associação removida"])
            : json_encode(["status"=>"erro","msg"=>"Erro ao remover"]);
        exit();
    }
}

echo json_encode(["status"=>"erro","msg"=>"Acção inválida"]);