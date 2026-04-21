<?php require_once __DIR__."/../config.php"; 
require_once __DIR__ . '/auth_check.php';?>
<div class="container-fluid py-3">
<h4 class="mb-3">📖 Disciplinas por Curso</h4>
<p class="text-muted" style="font-size:13px">Define o plano curricular de cada curso.</p>
<div class="card shadow-sm p-4 mb-4">
  <div class="row g-3 align-items-end">
    <div class="col-md-5">
      <label class="form-label fw-semibold">Curso</label>
      <select id="fCurso" class="form-select">
        <option value="">Selecione o curso</option>
        <?php $res=$mysqli->query("SELECT id,nome FROM cursos ORDER BY nome");
        while($c=$res->fetch_assoc())echo "<option value='{$c['id']}'>".htmlspecialchars($c['nome'])."</option>"; ?>
      </select>
    </div>
    <div class="col-md-5">
      <label class="form-label fw-semibold">Disciplina</label>
      <select id="fDisc" class="form-select">
        <option value="">Selecione a disciplina</option>
        <?php $res=$mysqli->query("SELECT id,nome FROM disciplinas ORDER BY nome");
        while($d=$res->fetch_assoc())echo "<option value='{$d['id']}'>".htmlspecialchars($d['nome'])."</option>"; ?>
      </select>
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-primary w-100" onclick="cdSalvar()">➕ Associar</button>
    </div>
  </div>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
  <h6 class="mb-0">Plano Curricular</h6>
  <input type="text" id="pesq" class="form-control form-control-sm" style="width:200px"
         placeholder="🔍 Pesquisar..." oninput="cdPesquisar()">
</div>
<div class="card shadow-sm"><div class="card-body p-0">
<table class="table table-hover mb-0">
<thead class="table-dark"><tr><th>Curso</th><th>Disciplina</th><th class="text-center">Ações</th></tr></thead>
<tbody id="tbody">
<?php $res=$mysqli->query("SELECT cd.*,c.nome AS curso,d.nome AS disc FROM cursos_disciplinas cd JOIN cursos c ON cd.id_curso=c.id JOIN disciplinas d ON cd.id_disciplina=d.id ORDER BY c.nome,d.nome");
while($r=$res->fetch_assoc()){$nc=htmlspecialchars($r['curso'],ENT_QUOTES);$nd=htmlspecialchars($r['disc'],ENT_QUOTES);
echo "<tr id='l{$r['id']}'><td class='fw-semibold'>$nc</td><td>$nd</td>
  <td class='text-center'><button type='button' class='btn btn-danger btn-sm'
    onclick='cdConfirmar({$r['id']},\"{$nc}\",\"{$nd}\")'>🗑️</button></td></tr>";}?>
</tbody></table></div></div>
</div>