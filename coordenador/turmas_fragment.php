<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';

$sql = "SELECT t.*, c.nome AS nome_curso
        FROM turmas t
        JOIN cursos c ON t.id_curso = c.id
        JOIN classes cl ON t.id_classe = cl.id_classe
        ORDER BY t.nome";

$res  = $mysqli->query($sql);
$rows = [];
while ($row = $res->fetch_assoc()) $rows[] = $row;

if (empty($rows)) {
    echo "<tr id='linha-vazia'><td colspan='5'>
      <div style='padding:40px 20px;color:#6c757d;text-align:center'>
        <div style='font-size:40px;margin-bottom:10px'>📋</div>
        <strong>Nenhuma turma cadastrada ainda</strong>
        <div style='font-size:13px;margin-top:4px'>Preencha o formulário acima para adicionar a primeira turma.</div>
      </div></td></tr>";
    return;
}

foreach ($rows as $row) {
    $turnoBadge = $row['turno'] === 'manha'
        ? "<span class='badge-manha'>Manhã</span>"
        : "<span class='badge-tarde'>Tarde</span>";
    $n   = htmlspecialchars($row['nome'],       ENT_QUOTES);
    $s   = htmlspecialchars($row['sala'],       ENT_QUOTES);
    $cur = htmlspecialchars($row['nome_curso'], ENT_QUOTES);
    echo "<tr id='linha_{$row['id']}'>
        <td><strong>{$n}</strong></td>
        <td>{$turnoBadge}</td>
        <td>{$s}</td>
        <td><small>{$cur}</small></td>
        <td>
          <button type='button' class='btn btn-warning btn-sm me-1'
            onclick='editarTurma({$row['id']},\"{$n}\",\"{$row['turno']}\",\"{$s}\",{$row['id_curso']},{$row['id_classe']})'>
            ✏️</button>
          <button type='button' class='btn btn-danger btn-sm'
            onclick='confirmarEliminar({$row['id']},\"{$n}\")'>
            🗑️</button>
        </td>
    </tr>";
}