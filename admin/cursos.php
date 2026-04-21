<?php require_once __DIR__."/../config.php"; 
require_once __DIR__ . '/auth_check.php';?>
<div class="container-fluid py-3">
<h4 class="mb-3">🎓 Cursos</h4>
<div id="barre">
  <span>✏️ A editar — <strong id="barreNome"></strong></span>
  <button class="btn btn-sm btn-outline-secondary" onclick="cursoCancelar()">✖ Cancelar</button>
</div>
<div class="card shadow-sm p-4 mb-4">
  <input type="hidden" id="hId">
  <div class="row g-3 align-items-end">
    <div class="col-md-4">
      <label class="form-label fw-semibold">Nome do Curso</label>
      <input type="text" id="fNome" class="form-control" placeholder="Ex: Técnico de Informática">
    </div>
    <div class="col-md-2">
      <label class="form-label fw-semibold">Sigla</label>
      <input type="text" id="fSigla" class="form-control" placeholder="Ex: INF" maxlength="10">
    </div>
    <div class="col-md-3">
      <label class="form-label fw-semibold">Coordenação</label>
      <select id="fCoo" class="form-select">
        <option value="">Selecione</option>
        <?php $res=$mysqli->query("SELECT id,nome FROM coordenacoes ORDER BY nome");
        while($c=$res->fetch_assoc())echo "<option value='{$c['id']}'>".htmlspecialchars($c['nome'])."</option>"; ?>
      </select>
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-primary w-100" id="btnSalvar" onclick="cursoSalvar()">💾 Salvar</button>
    </div>
    <div class="col-md-1">
      <button type="button" class="btn btn-outline-secondary w-100" onclick="cursoCancelar()" title="Limpar">🗑</button>
    </div>
  </div>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
  <h6 class="mb-0">Cursos Cadastrados</h6>
  <input type="text" id="pesq" class="form-control form-control-sm" style="width:200px"
         placeholder="🔍 Pesquisar..." oninput="cursoPesquisar()">
</div>
<div class="card shadow-sm"><div class="card-body p-0">
<table class="table table-hover mb-0">
<thead class="table-dark"><tr><th>Nome</th><th>Sigla</th><th>Coordenação</th><th class="text-center">Ações</th></tr></thead>
<tbody id="tbody">
<?php $res=$mysqli->query("SELECT c.*,co.nome AS coord FROM cursos c JOIN coordenacoes co ON c.id_coordenacao=co.id ORDER BY c.nome");
while($c=$res->fetch_assoc()){$n=htmlspecialchars($c['nome'],ENT_QUOTES);$co=htmlspecialchars($c['coord'],ENT_QUOTES);
echo "<tr id='l{$c['id']}'><td class='fw-semibold'>$n</td><td><code>{$c['sigla']}</code></td><td>$co</td>
  <td class='text-center'>
    <button type='button' class='btn btn-warning btn-sm me-1'
      onclick='cursoEditar({$c['id']},\"{$n}\",\"{$c['sigla']}\",{$c['id_coordenacao']})'>✏️</button>
    <button type='button' class='btn btn-danger btn-sm'
      onclick='cursoConfirmar({$c['id']},\"{$n}\")'>🗑️</button>
  </td></tr>";}?>
</tbody></table></div></div>
</div>