<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/auth_check.php'; ?>
<div class="container-fluid py-3">
<h4 class="mb-3">🏖️ Folgas dos Professores</h4>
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
    <div class="col-md-4">
      <label class="form-label fw-semibold">Dia da Folga</label>
      <select id="fDia" class="form-select">
        <option value="">Selecione o dia</option>
        <option value="Segunda">Segunda-feira</option>
        <option value="Terca">Terça-feira</option>
        <option value="Quarta">Quarta-feira</option>
        <option value="Quinta">Quinta-feira</option>
        <option value="Sexta">Sexta-feira</option>
      </select>
    </div>
    <div class="col-md-2">
      <button type="button" class="btn btn-primary w-100" onclick="folgaSalvar()">➕ Registar</button>
    </div>
    <div class="col-md-1">
      <button type="button" class="btn btn-outline-secondary w-100" onclick="folgaLimpar()" title="Limpar">🗑</button>
    </div>
  </div>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
  <h6 class="mb-0">Folgas Registadas</h6>
  <input type="text" id="pesq" class="form-control form-control-sm" style="width:200px"
         placeholder="🔍 Pesquisar..." oninput="folgaPesquisar()">
</div>
<div class="card shadow-sm"><div class="card-body p-0">
<table class="table table-hover text-center mb-0">
<thead class="table-dark"><tr><th class="text-start ps-3">Professor</th><th>Dia de Folga</th><th>Ações</th></tr></thead>
<tbody id="tbody">
<?php
$diasLabel=['Segunda'=>'Segunda-feira','Terca'=>'Terça-feira','Quarta'=>'Quarta-feira','Quinta'=>'Quinta-feira','Sexta'=>'Sexta-feira'];
$res=$mysqli->query("SELECT f.*,p.nome AS prof FROM folga_professor f JOIN professores p ON f.id_professor=p.id ORDER BY p.nome,f.dia_semana");
while($r=$res->fetch_assoc()){$n=htmlspecialchars($r['prof'],ENT_QUOTES);$dl=$diasLabel[$r['dia_semana']]??$r['dia_semana'];
echo "<tr id='l{$r['id']}'><td class='text-start fw-semibold ps-3'>$n</td>
  <td><span class='day-badge'>$dl</span></td>
  <td><button type='button' class='btn btn-danger btn-sm'
    onclick='folgaConfirmar({$r['id']},\"{$n}\",\"{$dl}\")'>🗑️</button></td></tr>";}?>
</tbody></table></div></div>
</div>