<?php require_once __DIR__."/../config.php"; 
require_once __DIR__ . '/auth_check.php';?>
<div class="container-fluid py-3">
<h4 class="mb-3">📚 Disciplinas</h4>
<div id="barre">
  <span>✏️ A editar — <strong id="barreNome"></strong></span>
  <button class="btn btn-sm btn-outline-secondary" onclick="discCancelar()">✖ Cancelar</button>
</div>
<div class="card shadow-sm p-4 mb-4">
  <input type="hidden" id="hId">
  <div class="row g-3 align-items-end">
    <div class="col-md-5">
      <label class="form-label fw-semibold">Nome da disciplina</label>
      <input type="text" id="fNome" class="form-control" placeholder="Ex: Matemática">
    </div>
    <div class="col-md-3">
      <label class="form-label fw-semibold">Carga semanal <small class="text-muted">(tempos)</small></label>
      <input type="number" id="fCarga" class="form-control" value="6" min="1" max="20">
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-primary w-100" id="btnSalvar" onclick="discSalvar()">💾 Salvar</button>
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-outline-secondary w-100" onclick="discCancelar()">🗑 Limpar</button>
    </div>
  </div>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
  <h6 class="mb-0">Disciplinas Cadastradas</h6>
  <input type="text" id="pesq" class="form-control form-control-sm" style="width:200px"
         placeholder="🔍 Pesquisar..." oninput="discPesquisar()">
</div>
<div class="card shadow-sm"><div class="card-body p-0">
<table class="table table-hover text-center mb-0">
<thead class="table-dark"><tr><th>Nome</th><th>Carga Semanal</th><th>Ações</th></tr></thead>
<tbody id="tbody">
<?php
$res=$mysqli->query("SELECT * FROM disciplinas ORDER BY nome");
while($d=$res->fetch_assoc()){$n=htmlspecialchars($d['nome'],ENT_QUOTES);
echo "<tr id='l{$d['id']}'>
  <td class='text-start fw-semibold ps-3'>$n</td>
  <td><span class='badge bg-info text-dark'>{$d['carga_semanal']} tempos</span></td>
  <td>
    <button type='button' class='btn btn-warning btn-sm me-1'
      onclick='discEditar({$d['id']},\"{$n}\",{$d['carga_semanal']})'>✏️</button>
    <button type='button' class='btn btn-danger btn-sm'
      onclick='discConfirmar({$d['id']},\"{$n}\")'>🗑️</button>
  </td></tr>";}
?>
</tbody></table></div></div>
</div>