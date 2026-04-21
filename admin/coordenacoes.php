<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/auth_check.php' ;?>

<div class="container-fluid py-3">
<h4 class="mb-3">🏢 Coordenações</h4>
<div id="barre">
  <span>✏️ A editar — <strong id="barreNome"></strong></span>
  <button class="btn btn-sm btn-outline-secondary" onclick="coordCancelar()">✖ Cancelar</button>
</div>
<div class="card shadow-sm p-4 mb-4">
  <input type="hidden" id="hId">
  <div class="row g-3 align-items-end">
    <div class="col-md-7">
      <label class="form-label fw-semibold">Nome da Coordenação</label>
      <input type="text" id="fNome" class="form-control" placeholder="Ex: Informática">
    </div>
    <div class="col-md-3">
      <button type="button" class="btn btn-primary w-100" id="btnSalvar" onclick="coordSalvar()">💾 Salvar</button>
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-outline-secondary w-100" onclick="coordCancelar()">🗑 Limpar</button>
    </div>
  </div>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
  <h6 class="mb-0">Coordenações Cadastradas</h6>
  <input type="text" id="pesq" class="form-control form-control-sm" style="width:200px"
         placeholder="🔍 Pesquisar..." oninput="coordPesquisar()">
</div>
<div class="card shadow-sm"><div class="card-body p-0">
<table class="table table-hover text-center mb-0">
<thead class="table-dark"><tr><th class="text-start ps-3">Nome</th><th>Ações</th></tr></thead>
<tbody id="tbody">
<?php $res=$mysqli->query("SELECT * FROM coordenacoes ORDER BY nome");
while($c=$res->fetch_assoc()){$n=htmlspecialchars($c['nome'],ENT_QUOTES);
echo "<tr id='l{$c['id']}'><td class='text-start fw-semibold ps-3'>$n</td>
  <td>
    <button type='button' class='btn btn-warning btn-sm me-1'
      onclick='coordEditar({$c['id']},\"{$n}\")'>✏️</button>
    <button type='button' class='btn btn-danger btn-sm'
      onclick='coordConfirmar({$c['id']},\"{$n}\")'>🗑️</button>
  </td></tr>";}?>
</tbody></table></div></div>
</div>