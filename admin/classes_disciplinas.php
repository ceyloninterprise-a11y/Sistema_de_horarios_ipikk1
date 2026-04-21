<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';
?>
<div class="container-fluid py-3">

<h4 class="mb-1 fw-bold">
  <i class="fas fa-graduation-cap me-2 text-primary"></i>Disciplinas por Classe
</h4>
<p class="text-muted mb-4" style="font-size:13px">
  Define quais disciplinas são leccionadas em cada classe (10ª, 11ª, 12ª).
  Esta relação é usada para filtrar disciplinas disponíveis ao construir horários.
</p>

<!-- FORMULÁRIO -->
<div class="card shadow-sm p-4 mb-4">
  <div class="row g-3 align-items-end">

    <div class="col-md-5">
      <label class="form-label fw-semibold">Classe</label>
      <select id="fClasse" class="form-select">
        <option value="">— Selecione a classe —</option>
        <?php
        $res = $mysqli->query("SELECT id_classe, nome_classe FROM classes ORDER BY nome_classe");
        while ($c = $res->fetch_assoc()):
        ?>
        <option value="<?= $c['id_classe'] ?>"><?= htmlspecialchars($c['nome_classe']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="col-md-5">
      <label class="form-label fw-semibold">Disciplina</label>
      <select id="fDisc" class="form-select">
        <option value="">— Selecione a disciplina —</option>
        <?php
        $res = $mysqli->query("SELECT id, nome FROM disciplinas ORDER BY nome");
        while ($d = $res->fetch_assoc()):
        ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nome']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="col-md-2">
      <button type="button" class="btn btn-primary w-100" onclick="cdSalvar()">
        <i class="fas fa-plus me-1"></i>Associar
      </button>
    </div>

  </div>
</div>

<!-- FILTRO RÁPIDO POR CLASSE -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <div class="d-flex align-items-center gap-2">
    <span class="fw-semibold" style="font-size:14px">Associações Cadastradas</span>
    <span class="badge bg-secondary" id="totalBadge">—</span>
  </div>
  <div class="d-flex gap-2 flex-wrap align-items-center">
    <div id="filtroClasse" class="d-flex gap-1 flex-wrap">
      <button class="btn btn-sm btn-outline-primary filtro-btn active" data-filtro="">Todas</button>
      <?php
      $res = $mysqli->query("SELECT id_classe, nome_classe FROM classes ORDER BY nome_classe");
      while ($c = $res->fetch_assoc()):
      ?>
      <button class="btn btn-sm btn-outline-secondary filtro-btn" data-filtro="<?= $c['id_classe'] ?>">
        <?= htmlspecialchars($c['nome_classe']) ?>
      </button>
      <?php endwhile; ?>
    </div>
    <input type="text" id="pesq" class="form-control form-control-sm" style="width:190px"
           placeholder="🔍 Pesquisar..." oninput="cdPesquisar()">
  </div>
</div>

<!-- TABELA -->
<div class="card shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover mb-0">
      <thead class="table-dark">
        <tr>
          <th style="width:38%">Classe</th>
          <th style="width:48%">Disciplina</th>
          <th class="text-center" style="width:14%">Acção</th>
        </tr>
      </thead>
      <tbody id="tbody">
        <?php
        $sql = "SELECT cd.id, cd.id_classe, cl.nome_classe, d.nome AS disc
                FROM classe_disciplina cd
                JOIN classes cl ON cd.id_classe = cl.id_classe
                JOIN disciplinas d ON cd.id_disciplina = d.id
                ORDER BY cl.nome_classe, d.nome";
        $res = $mysqli->query($sql);
        $total = 0;
        while ($r = $res->fetch_assoc()):
          $total++;
          $nc = htmlspecialchars($r['nome_classe'], ENT_QUOTES);
          $nd = htmlspecialchars($r['disc'], ENT_QUOTES);
        ?>
        <tr id="l<?= $r['id'] ?>" data-classe="<?= $r['id_classe'] ?>">
          <td>
            <span class="badge-classe"><?= $nc ?></span>
          </td>
          <td class="fw-semibold"><?= $nd ?></td>
          <td class="text-center">
            <button type="button" class="btn btn-danger btn-sm"
              onclick="cdConfirmar(<?= $r['id'] ?>,'<?= $nc ?>','<?= $nd ?>')">
              <i class="fas fa-trash-alt"></i>
            </button>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <div id="estadoVazio" style="display:none;padding:40px 20px;text-align:center;color:#9ca3af">
      <i class="fas fa-link" style="font-size:36px;display:block;margin-bottom:10px;opacity:.4"></i>
      <strong>Nenhuma associação encontrada</strong>
      <p style="font-size:13px;margin-top:4px">Use o formulário acima para associar disciplinas às classes.</p>
    </div>
  </div>
</div>

</div><!-- /container -->

<!-- MODAL CONFIRMAR ELIMINAÇÃO -->
<div class="modal-overlay" id="mElim">
  <div class="modal-box">
    <h5>⚠️ Confirmar remoção</h5>
    <p id="mElimTxt" class="text-muted mb-3" style="font-size:14px"></p>
    <div class="d-flex gap-2">
      <button class="btn btn-danger flex-grow-1" id="mElimBtn">Sim, remover</button>
      <button class="btn btn-secondary flex-grow-1" onclick="fecharModal('mElim')">Cancelar</button>
    </div>
  </div>
</div>

<style>
.badge-classe {
  display: inline-block;
  background: #e8f0fe; color: #003087;
  border-radius: 6px; padding: 3px 10px;
  font-size: 12px; font-weight: 700;
  letter-spacing: .3px;
}
.filtro-btn.active { background: #003087 !important; color: #fff !important; border-color: #003087 !important; }
</style>

<script>
// ── TOAST (reutiliza do painel) ──────────────────────────────
function toast(msg, tipo) {
  if (window.adminToast) { adminToast(msg, tipo); return; }
  alert(msg);
}

// ── BADGE TOTAL ──────────────────────────────────────────────
function atualizarTotal() {
  var visiveis = document.querySelectorAll('#tbody tr:not([style*="display: none"])').length;
  document.getElementById('totalBadge').textContent = visiveis;
  document.getElementById('estadoVazio').style.display = visiveis === 0 ? 'block' : 'none';
}
atualizarTotal();

// ── PESQUISA ─────────────────────────────────────────────────
var filtroAtivo = '';

function cdPesquisar() {
  var termo = document.getElementById('pesq').value.toLowerCase();
  document.querySelectorAll('#tbody tr').forEach(function(tr) {
    var textoOk = tr.textContent.toLowerCase().includes(termo);
    var classeOk = filtroAtivo === '' || tr.dataset.classe === filtroAtivo;
    tr.style.display = (textoOk && classeOk) ? '' : 'none';
  });
  atualizarTotal();
}

// ── FILTRO POR CLASSE ────────────────────────────────────────
document.getElementById('filtroClasse').addEventListener('click', function(e) {
  var btn = e.target.closest('.filtro-btn');
  if (!btn) return;
  document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  filtroAtivo = btn.dataset.filtro;
  cdPesquisar();
});

// ── SALVAR ───────────────────────────────────────────────────
function cdSalvar() {
  var idClasse = document.getElementById('fClasse').value;
  var idDisc   = document.getElementById('fDisc').value;

  if (!idClasse || !idDisc) {
    toast('⚠️ Selecione a classe e a disciplina.', 'erro'); return;
  }

  var fd = new FormData();
  fd.append('modulo', 'classe_disc');
  fd.append('acao',   'salvar');
  fd.append('id_classe',     idClasse);
  fd.append('id_disciplina', idDisc);

  fetch('admin_ajax.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      if (d.status === 'ok') {
        toast('✅ ' + d.msg, 'sucesso');
        // inserir linha na tabela sem reload
        var tbody = document.getElementById('tbody');
        var tr = document.createElement('tr');
        tr.id = 'l' + d.id;
        tr.dataset.classe = idClasse;
        tr.innerHTML =
          '<td><span class="badge-classe">' + d.nome_classe + '</span></td>' +
          '<td class="fw-semibold">' + d.nome_disc + '</td>' +
          '<td class="text-center">' +
            '<button type="button" class="btn btn-danger btn-sm" ' +
              'onclick="cdConfirmar(' + d.id + ',\'' + d.nome_classe + '\',\'' + d.nome_disc + '\')">' +
              '<i class="fas fa-trash-alt"></i></button></td>';
        tbody.appendChild(tr);
        document.getElementById('fClasse').value = '';
        document.getElementById('fDisc').value   = '';
        atualizarTotal();
      } else {
        toast('❌ ' + d.msg, 'erro');
      }
    })
    .catch(() => toast('❌ Erro de ligação ao servidor.', 'erro'));
}

// ── CONFIRMAR ELIMINAÇÃO ─────────────────────────────────────
var _elimId = null;
function cdConfirmar(id, classe, disc) {
  _elimId = id;
  document.getElementById('mElimTxt').textContent =
    'Vai remover "' + disc + '" da classe "' + classe + '". Esta acção não pode ser desfeita.';
  document.getElementById('mElim').classList.add('aberto');
}

document.getElementById('mElimBtn').addEventListener('click', function() {
  if (!_elimId) return;
  document.getElementById('mElim').classList.remove('aberto');

  var fd = new FormData();
  fd.append('modulo', 'classe_disc');
  fd.append('acao',   'eliminar');
  fd.append('id',     _elimId);

  var linha = document.getElementById('l' + _elimId);
  if (linha) linha.style.opacity = '0.4';

  fetch('admin_ajax.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      if (d.status === 'ok') {
        if (linha) { linha.style.transition='opacity .3s'; linha.style.opacity='0'; setTimeout(()=>linha.remove(),300); }
        toast('✅ Associação removida.', 'sucesso');
        setTimeout(atualizarTotal, 320);
      } else {
        if (linha) linha.style.opacity = '1';
        toast('❌ ' + d.msg, 'erro');
      }
    });
  _elimId = null;
});
</script>
