<?php require_once __DIR__."/../config.php"; 
require_once __DIR__ . '/auth_check.php';?>
<div class="container-fluid py-3">
<h4 class="mb-3">🔗 Professor por Disciplina</h4>
<p class="text-muted" style="font-size:13px">Define quais disciplinas cada professor está habilitado a leccionar.</p>
<div class="card shadow-sm p-4 mb-4">
  <div class="row g-3 align-items-end">
    <div class="col-md-5">
      <label class="form-label fw-semibold">Professor</label>
      <select id="fProf" class="form-select">
        <option value="">Selecione o professor</option>
        <?php $res=$mysqli->query("SELECT id,nome FROM professores ORDER BY nome");
        while($p=$res->fetch_assoc())echo "<option value='{$p['id']}'>".htmlspecialchars($p['nome'])."</option>"; ?>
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
      <button type="button" class="btn btn-primary w-100" onclick="pdSalvar()">➕ Associar</button>
    </div>
  </div>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
  <h6 class="mb-0">Associações Cadastradas</h6>
  <input type="text" id="pesq" class="form-control form-control-sm" style="width:200px"
         placeholder="🔍 Pesquisar..." oninput="pdPesquisar()">
</div>
<div class="card shadow-sm"><div class="card-body p-0">
<table class="table table-hover mb-0">
<thead class="table-dark"><tr><th>Professor</th><th>Disciplina</th><th class="text-center">Ações</th></tr></thead>
<tbody id="tbody">
<?php $res=$mysqli->query("SELECT pd.*,p.nome AS prof,d.nome AS disc FROM professores_disciplinas pd JOIN professores p ON pd.id_professor=p.id JOIN disciplinas d ON pd.id_disciplina=d.id ORDER BY p.nome,d.nome");
while($r=$res->fetch_assoc()){$np=htmlspecialchars($r['prof'],ENT_QUOTES);$nd=htmlspecialchars($r['disc'],ENT_QUOTES);
echo "<tr id='l{$r['id']}'><td class='fw-semibold'>$np</td><td>$nd</td>
  <td class='text-center'><button type='button' class='btn btn-danger btn-sm'
    onclick='pdConfirmar({$r['id']},\"{$np}\",\"{$nd}\")'>🗑️</button></td></tr>";}?>
</tbody></table></div></div>
</div>