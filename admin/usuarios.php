<?php require_once __DIR__."/../config.php";
require_once __DIR__ . '/auth_check.php'; ?>
<div class="container-fluid py-3">
<h4 class="mb-3">👤 Utilizadores</h4>
<div id="barre">
  <span>✏️ A editar — <strong id="barreNome"></strong></span>
  <button class="btn btn-sm btn-outline-secondary" onclick="userCancelar()">✖ Cancelar</button>
</div>
<div class="card shadow-sm p-4 mb-4">
  <input type="hidden" id="hId">
  <div class="row g-3">
    <div class="col-md-3">
      <label class="form-label fw-semibold">Nome</label>
      <input type="text" id="fNome" class="form-control" placeholder="Nome completo">
    </div>
    <div class="col-md-3">
      <label class="form-label fw-semibold">Email</label>
      <input type="email" id="fEmail" class="form-control" placeholder="email@ipikk.ao">
    </div>
    <div class="col-md-2">
      <label class="form-label fw-semibold">
        Senha <small id="lblSenha" class="text-muted">(obrigatória)</small>
      </label>
      <input type="password" id="fSenha" class="form-control" placeholder="Mín. 6 caracteres">
    </div>
    <div class="col-md-2">
      <label class="form-label fw-semibold">Perfil</label>
      <select id="fPerfil" class="form-select">
        <option value="coordenador">Coordenador</option>
        <option value="admin">Administrador</option>
      </select>
    </div>
    <div class="col-md-1 d-flex align-items-end">
      <button type="button" class="btn btn-primary w-100" id="btnSalvar" onclick="userSalvar()">💾</button>
    </div>
    <div class="col-md-1 d-flex align-items-end">
      <button type="button" class="btn btn-outline-secondary w-100" onclick="userCancelar()" title="Limpar">🗑</button>
    </div>
  </div>
  <div id="aviso-senha" class="mt-2 text-muted" style="display:none;font-size:12px">
    ℹ️ Deixe a senha em branco para não alterar
  </div>
</div>
<div class="d-flex justify-content-between align-items-center mb-2">
  <h6 class="mb-0">Utilizadores Cadastrados</h6>
  <input type="text" id="pesq" class="form-control form-control-sm" style="width:200px"
         placeholder="🔍 Pesquisar..." oninput="userPesquisar()">
</div>
<div class="card shadow-sm"><div class="card-body p-0">
<table class="table table-hover mb-0">
<thead class="table-dark"><tr><th>Nome</th><th>Email</th><th class="text-center">Perfil</th><th class="text-center">Ações</th></tr></thead>
<tbody id="tbody">
<?php $res=$mysqli->query("SELECT * FROM usuarios ORDER BY nome");
while($u=$res->fetch_assoc()){
  $n=htmlspecialchars($u['nome'],ENT_QUOTES);$e=htmlspecialchars($u['email'],ENT_QUOTES);
  $badge=$u['perfil']==='admin'?"<span class='badge-admin'>Admin</span>":"<span class='badge-coord'>Coordenador</span>";
  echo "<tr id='l{$u['id']}'><td class='fw-semibold'>$n</td><td class='text-muted'>$e</td>
    <td class='text-center'>$badge</td>
    <td class='text-center'>
      <button type='button' class='btn btn-warning btn-sm me-1'
        onclick='userEditar({$u['id']},\"{$n}\",\"{$e}\",\"{$u['perfil']}\")'>✏️</button>
      <button type='button' class='btn btn-danger btn-sm'
        onclick='userConfirmar({$u['id']},\"{$n}\")'>🗑️</button>
    </td></tr>";}?>
</tbody></table></div></div>
</div>