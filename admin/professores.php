<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/auth_check.php'; ?>
<div class="container-fluid py-3">
<h4 class="mb-3">👨‍🏫 Professores</h4>
<div id="barre">
  <span>✏️ A editar — <strong id="barreNome"></strong></span>
  <button class="btn btn-sm btn-outline-secondary" onclick="profCancelar()">✖ Cancelar</button>
</div>
<div class="card shadow-sm p-4 mb-4">
  <input type="hidden" id="hId">
  <div class="row g-3 align-items-end">
    <div class="col-md-5">
      <label class="form-label fw-semibold">Nome completo</label>
      <input type="text" id="fNome" class="form-control" placeholder="Ex: Manuel Físico">
    </div>
    <div class="col-md-3">
      <label class="form-label fw-semibold">Carga máx. semanal</label>
      <input type="number" id="fCarga" class="form-control" value="25" min="1" max="50">
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-primary w-100" id="btnSalvar" onclick="profSalvar()">💾 Salvar</button>
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-outline-secondary w-100" onclick="profLimpar()">🗑 Limpar</button>
    </div>
  </div>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
  <h6 class="mb-0">Lista de Professores</h6>
  <input type="text" id="pesq" class="form-control form-control-sm" style="width:200px"
         placeholder="🔍 Pesquisar..." oninput="profPesquisar()">
</div>
<div class="card shadow-sm"><div class="card-body p-0">
<table class="table table-hover text-center mb-0">
<thead class="table-dark"><tr><th>Nome</th><th>Carga máx.</th><th>Ações</th></tr></thead>
<tbody id="tbody">
<?php
$res = $mysqli->query("SELECT * FROM professores ORDER BY nome");
while($p=$res->fetch_assoc()){
  $n=htmlspecialchars($p['nome'],ENT_QUOTES);
  echo "<tr id='l{$p['id']}'>
    <td class='text-start fw-semibold ps-3'>$n</td>
    <td><span class='badge bg-secondary'>{$p['carga_maxima']} aulas</span></td>
    <td>
      <button type='button' class='btn btn-warning btn-sm me-1'
        onclick='profEditar({$p['id']},\"{$n}\",{$p['carga_maxima']})'>✏️</button>
      <button type='button' class='btn btn-danger btn-sm'
        onclick='profConfirmar({$p['id']},\"{$n}\")'>🗑️</button>
    </td></tr>";
}
?>
</tbody></table></div></div>
</div>