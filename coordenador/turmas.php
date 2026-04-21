<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';

// Contadores por turno para o painel de estatísticas
$totalManha = $mysqli->query("SELECT COUNT(*) as t FROM turmas WHERE turno='manha'")->fetch_assoc()['t'];
$totalTarde = $mysqli->query("SELECT COUNT(*) as t FROM turmas WHERE turno='tarde'")->fetch_assoc()['t'];
$totalGeral = $totalManha + $totalTarde;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Turmas</title>
<!-- APENAS CSS — o painel já carrega Bootstrap JS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* ── TOAST ── */
#toast-container{position:fixed;top:18px;right:18px;z-index:99999;display:flex;flex-direction:column;gap:8px}
.toast-msg{min-width:270px;padding:13px 18px;border-radius:8px;font-size:13.5px;font-weight:500;color:#fff;
  box-shadow:0 4px 18px rgba(0,0,0,.22);opacity:0;transform:translateX(55px);
  transition:opacity .28s ease,transform .28s ease}
.toast-msg.show{opacity:1;transform:translateX(0)}
.toast-msg.sucesso{background:#198754}
.toast-msg.erro   {background:#dc3545}

/* ── MODAL CUSTOM ── */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:9000;
  align-items:center;justify-content:center}
.modal-overlay.aberto{display:flex}
.modal-box{background:#fff;border-radius:12px;padding:28px 32px;max-width:420px;width:90%;
  box-shadow:0 8px 32px rgba(0,0,0,.18)}
.modal-box h5{margin:0 0 16px;font-size:16px;font-weight:600}

/* ── (barra-edicao removida — substituída pelos botões no formulário) ── */

/* ── TABELA ── */
.badge-manha{background:#0d6efd;color:#fff;border-radius:20px;padding:3px 10px;font-size:12px}
.badge-tarde{background:#fd7e14;color:#fff;border-radius:20px;padding:3px 10px;font-size:12px}
.sort-btn{cursor:pointer;user-select:none}
.sort-btn:hover{text-decoration:underline}
#estado-vazio{display:none;text-align:center;padding:40px 20px;color:#6c757d}
#estado-vazio i{font-size:48px;display:block;margin-bottom:12px}

/* ── CARDS STAT ── */
.stat-card{
    border-radius:8px;
    padding:16px 20px;
    background:#fff;
    border:1px solid #e9ecef;
    box-shadow:0 1px 4px rgba(0,0,0,.06);
    display:flex;
    align-items:center;
    gap:14px;
}
.stat-card .stat-icon{
    width:42px;height:42px;border-radius:8px;
    display:flex;align-items:center;justify-content:center;
    font-size:18px;flex-shrink:0;
}
.stat-card .stat-num{font-size:24px;font-weight:700;color:#212529;line-height:1}
.stat-card .stat-label{font-size:12px;color:#6c757d;margin-top:2px}

/* ── BADGES TURNO ── */
.badge-manha{background:#e8f0fe;color:#1a56db;border-radius:6px;padding:3px 10px;font-size:12px;font-weight:600}
.badge-tarde{background:#fff3e0;color:#c05621;border-radius:6px;padding:3px 10px;font-size:12px;font-weight:600}

/* ── CABEÇALHO ORDENÁVEL ── */
.col-sortable{cursor:pointer;user-select:none;white-space:nowrap}
.col-sortable:hover{background:#374151}
.col-sortable .sort-icon{display:inline-block;margin-left:5px;opacity:.4;font-size:11px}
.col-sortable.ativo .sort-icon{opacity:1;color:#93c5fd}
</style>
</head>
<body class="bg-light">

<!-- TOAST -->
<div id="toast-container"></div>

<!-- MODAL LETRA -->
<div class="modal-overlay" id="overlayLetra">
  <div class="modal-box text-center">
    <h5>Escolher Letra da Turma</h5>
    <div class="d-flex justify-content-center gap-3 mt-2 mb-3 flex-wrap">
      <button class="btn btn-outline-primary btn-lg px-4" onclick="selecionarLetra('A')">A</button>
      <button class="btn btn-outline-primary btn-lg px-4" onclick="selecionarLetra('B')">B</button>
      <button class="btn btn-outline-primary btn-lg px-4" onclick="selecionarLetra('C')">C</button>
      <button class="btn btn-outline-primary btn-lg px-4" onclick="selecionarLetra('D')">D</button>
    </div>
    <button class="btn btn-secondary w-100" onclick="fecharOverlay('overlayLetra')">Fechar</button>
  </div>
</div>

<!-- MODAL CONFIRMAÇÃO ELIMINAR -->
<div class="modal-overlay" id="overlayEliminar">
  <div class="modal-box">
    <h5>⚠️ Confirmar eliminação</h5>
    <p id="textoEliminar" class="text-muted mb-3" style="font-size:14px"></p>
    <div class="d-flex gap-2">
      <button class="btn btn-danger flex-grow-1" id="btnConfirmarEliminar">Sim, eliminar</button>
      <button class="btn btn-secondary flex-grow-1" onclick="fecharOverlay('overlayEliminar')">Cancelar</button>
    </div>
  </div>
</div>

<div class="container mt-3">

<!-- CARDS ESTATÍSTICAS -->
<div class="row mb-4 g-3">
  <div class="col-4">
    <div class="stat-card">
      <div class="stat-icon" style="background:#f3f0ff">🏫</div>
      <div>
        <div class="stat-num"><?= $totalGeral ?></div>
        <div class="stat-label">Total de Turmas</div>
      </div>
    </div>
  </div>
  <div class="col-4">
    <div class="stat-card">
      <div class="stat-icon" style="background:#e8f0fe">🌅</div>
      <div>
        <div class="stat-num"><?= $totalManha ?></div>
        <div class="stat-label">Turmas Manhã</div>
      </div>
    </div>
  </div>
  <div class="col-4">
    <div class="stat-card">
      <div class="stat-icon" style="background:#fff3e0">🌆</div>
      <div>
        <div class="stat-num"><?= $totalTarde ?></div>
        <div class="stat-label">Turmas Tarde</div>
      </div>
    </div>
  </div>
</div>

<h4 class="mb-3">Cadastro de Turmas</h4>

<!-- FORMULÁRIO — sem <form> submit, usa botão onclick -->
<div class="card p-4 shadow-sm mb-4">
  <input type="hidden" id="id_turma" value="">

  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label fw-semibold">Curso</label>
      <select id="curso" class="form-select">
        <option value="">Selecione o curso</option>
        <?php
        $res = $mysqli->query("SELECT id, nome FROM cursos ORDER BY nome");
        while ($c = $res->fetch_assoc())
          echo "<option value='{$c['id']}'>" . htmlspecialchars($c['nome']) . "</option>";
        ?>
      </select>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label fw-semibold">Classe</label>
      <select id="classe" class="form-select">
        <option value="">Selecione a classe</option>
        <?php
        $res = $mysqli->query("SELECT id_classe, nome_classe FROM classes ORDER BY nome_classe");
        while ($cl = $res->fetch_assoc())
          echo "<option value='{$cl['id_classe']}'>" . htmlspecialchars($cl['nome_classe']) . "</option>";
        ?>
      </select>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label fw-semibold">Turno</label>
      <select id="turno" class="form-select">
        <option value="">Selecione o turno</option>
        <option value="manha">Manhã</option>
        <option value="tarde">Tarde</option>
      </select>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label fw-semibold">Turma (letra)</label>
      <input type="text" id="turma_letra" class="form-control" readonly
             onclick="abrirOverlay('overlayLetra')"
             placeholder="Clique para escolher" style="cursor:pointer;background:#f8f9fa">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label fw-semibold">Nome da Turma <small class="text-muted">(gerado)</small></label>
      <input type="text" id="nome_turma" class="form-control bg-light" readonly
             placeholder="Será gerado automaticamente">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label fw-semibold">Sala</label>
      <input type="text" id="sala" class="form-control" placeholder="Ex: 5, Lab-1, B3">
    </div>
  </div>

  <!-- BOTÕES — type="button" para NUNCA disparar form submit -->
  <div class="d-flex gap-2 mt-1">
    <button type="button" class="btn btn-primary flex-grow-1" id="btnSalvar"
            onclick="salvarTurma()">
      💾 Salvar Turma
    </button>
    <!-- Limpar: visível só no modo inserção -->
    <button type="button" class="btn btn-outline-secondary px-4" id="btnLimpar"
            onclick="limparFormulario()" title="Limpar todos os campos">
      🗑 Limpar
    </button>
    <!-- Cancelar: visível só no modo edição -->
    <button type="button" class="btn btn-outline-danger px-4" id="btnCancelar"
            onclick="cancelarEdicao()" style="display:none" title="Cancelar edição">
      ✖ Cancelar
    </button>
  </div>
</div>

<!-- TABELA -->
<div class="d-flex align-items-center justify-content-between mb-2">
  <h5 class="mb-0">Turmas cadastradas</h5>
  <input type="text" id="pesquisa" class="form-control form-control-sm w-auto"
         placeholder="🔍 Pesquisar..." oninput="filtrarTabela()" style="min-width:200px">
</div>

<table class="table table-bordered table-hover text-center shadow-sm">
  <thead class="table-dark">
    <tr>
      <th class="col-sortable" id="th-0" onclick="ordenarPor(0)">
        Nome <span class="sort-icon" id="si-0">⇅</span>
      </th>
      <th class="col-sortable" id="th-1" onclick="ordenarPor(1)">
        Turno <span class="sort-icon" id="si-1">⇅</span>
      </th>
      <th>Sala</th>
      <th>Curso</th>
      <th>Ações</th>
    </tr>
  </thead>
  <tbody id="tabelaTurmas">
  <?php
  $sql = "SELECT t.*, c.nome AS nome_curso
          FROM turmas t
          JOIN cursos c ON t.id_curso = c.id
          JOIN classes cl ON t.id_classe = cl.id_classe
          ORDER BY t.nome";
  $res = $mysqli->query($sql);
  $linhas = [];
  while ($row = $res->fetch_assoc()) $linhas[] = $row;

  if (empty($linhas)) {
      echo "<tr id='linha-vazia'><td colspan='5'>
        <div style='padding:40px 20px;color:#6c757d;text-align:center'>
          <div style='font-size:40px;margin-bottom:10px'>📋</div>
          <strong>Nenhuma turma cadastrada ainda</strong>
          <div style='font-size:13px;margin-top:4px'>Preencha o formulário acima para adicionar a primeira turma.</div>
        </div></td></tr>";
  } else {
      foreach ($linhas as $row) {
          $turnoLabel = $row['turno'] === 'manha' ? 'Manhã' : 'Tarde';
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
  }
  ?>
  </tbody>
</table>

</div><!-- /container -->

<script>
/* ═══════════════════════════════════════
   TOAST
═══════════════════════════════════════ */
function toast(msg, tipo) {
    var c = document.getElementById('toast-container');
    var t = document.createElement('div');
    t.className = 'toast-msg ' + tipo;
    t.textContent = msg;
    c.appendChild(t);
    setTimeout(function(){ t.classList.add('show'); }, 10);
    setTimeout(function(){
        t.classList.remove('show');
        setTimeout(function(){ t.remove(); }, 300);
    }, 3500);
}

/* ═══════════════════════════════════════
   MODAIS CUSTOM
═══════════════════════════════════════ */
function abrirOverlay(id) { document.getElementById(id).classList.add('aberto'); }
function fecharOverlay(id){ document.getElementById(id).classList.remove('aberto'); }

// Fechar ao clicar fora
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('aberto');
    }
});

/* ═══════════════════════════════════════
   LETRA DA TURMA
═══════════════════════════════════════ */
function selecionarLetra(l) {
    document.getElementById('turma_letra').value = l;
    fecharOverlay('overlayLetra');
    gerarNome();
}

/* ═══════════════════════════════════════
   GERAR NOME AUTOMÁTICO
═══════════════════════════════════════ */
function gerarNome() {
    var curso   = document.getElementById('curso').value;
    var classe  = document.getElementById('classe').value;
    var turno   = document.getElementById('turno').value;
    var letra   = document.getElementById('turma_letra').value;
    if (!curso || !classe || !turno || !letra) return;

    var fd = new FormData();
    fd.append('acao','gerar_nome');
    fd.append('id_curso', curso);
    fd.append('id_classe', classe);
    fd.append('turno', turno);
    fd.append('letra', letra);

    fetch('turma_ajax.php', {method:'POST', body:fd})
        .then(function(r){ return r.json(); })
        .then(function(d){ if(d.status==='ok') document.getElementById('nome_turma').value = d.nome; });
}

document.getElementById('curso').addEventListener('change', gerarNome);
document.getElementById('classe').addEventListener('change', gerarNome);
document.getElementById('turno').addEventListener('change', gerarNome);

/* ═══════════════════════════════════════
   SALVAR / EDITAR
   BOTÃO COM onclick — NÃO usa form submit
═══════════════════════════════════════ */
function salvarTurma() {
    var id     = document.getElementById('id_turma').value;
    var nome   = document.getElementById('nome_turma').value.trim();
    var turno  = document.getElementById('turno').value;
    var sala   = document.getElementById('sala').value.trim();
    var curso  = document.getElementById('curso').value;
    var classe = document.getElementById('classe').value;

    if (!nome || !turno || !sala || !curso || !classe) {
        toast('❌ Preencha todos os campos', 'erro'); return;
    }

    var btn = document.getElementById('btnSalvar');
    btn.disabled = true;
    btn.textContent = '⏳ A processar...';

    var fd = new FormData();
    fd.append('acao', id ? 'editar' : 'salvar');
    fd.append('id', id);
    fd.append('nome', nome);
    fd.append('turno', turno);
    fd.append('sala', sala);
    fd.append('id_curso', curso);
    fd.append('id_classe', classe);

    fetch('turma_ajax.php', {method:'POST', body:fd})
        .then(function(r){ return r.json(); })
        .then(function(d) {
            btn.disabled = false;
            btn.textContent = id ? '✏️ Actualizar Turma' : '💾 Salvar Turma';

            if (d.status === 'ok') {
                toast('✅ ' + d.msg, 'sucesso');
                var turnoLabel = turno === 'manha' ? 'Manhã' : 'Tarde';
                var turnoBadge = turno === 'manha'
                    ? "<span class='badge-manha'>Manhã</span>"
                    : "<span class='badge-tarde'>Tarde</span>";

                if (id) {
                    var linha = document.getElementById('linha_' + id);
                    if (linha) {
                        linha.cells[0].innerHTML  = '<strong>' + nome + '</strong>';
                        linha.cells[1].innerHTML  = turnoBadge;
                        linha.cells[2].textContent = sala;
                        // atualizar onclick dos botões com novos dados
                        linha.cells[4].innerHTML =
                            "<button type='button' class='btn btn-warning btn-sm me-1' onclick='editarTurma(" + id + ",\"" + nome + "\",\"" + turno + "\",\"" + sala + "\"," + curso + "," + classe + ")'>✏️</button>" +
                            "<button type='button' class='btn btn-danger btn-sm' onclick='confirmarEliminar(" + id + ",\"" + nome + "\")'>🗑️</button>";
                    }
                    cancelarEdicao();
                } else {
                    recarregarTbody();
                    cancelarEdicao();
                }
            } else {
                toast('❌ ' + d.msg, 'erro');
            }
        })
        .catch(function(){
            btn.disabled = false;
            btn.textContent = id ? '✏️ Actualizar Turma' : '💾 Salvar Turma';
            toast('❌ Erro de ligação ao servidor', 'erro');
        });
}

/* ═══════════════════════════════════════
   RECARREGAR TBODY SEM RELOAD
═══════════════════════════════════════ */
function recarregarTbody() {
    fetch('turmas_fragment.php')
        .then(function(r){ return r.text(); })
        .then(function(html){ document.getElementById('tabelaTurmas').innerHTML = html; });
}

/* ═══════════════════════════════════════
   CANCELAR EDIÇÃO
═══════════════════════════════════════ */
function cancelarEdicao() {
    limparFormulario();
    document.getElementById('btnSalvar').textContent = '💾 Salvar Turma';
    document.getElementById('btnCancelar').style.display = 'none';
    document.getElementById('btnLimpar').style.display   = 'inline-block';
}

/* ═══════════════════════════════════════
   LIMPAR FORMULÁRIO (modo inserção)
═══════════════════════════════════════ */
function limparFormulario() {
    document.getElementById('id_turma').value    = '';
    document.getElementById('curso').value       = '';
    document.getElementById('classe').value      = '';
    document.getElementById('turno').value       = '';
    document.getElementById('turma_letra').value = '';
    document.getElementById('nome_turma').value  = '';
    document.getElementById('sala').value        = '';
}

/* ═══════════════════════════════════════
   EDITAR
═══════════════════════════════════════ */
function editarTurma(id, nome, turno, sala, id_curso, id_classe) {
    document.getElementById('id_turma').value    = id;
    document.getElementById('curso').value       = id_curso;
    document.getElementById('classe').value      = id_classe;
    document.getElementById('turno').value       = turno;
    document.getElementById('nome_turma').value  = nome;
    document.getElementById('sala').value        = sala;

    var letra = nome.replace(/[^A-Z]/g,'').slice(-2,-1);
    document.getElementById('turma_letra').value = letra;

    document.getElementById('btnSalvar').textContent        = '✏️ Actualizar Turma';
    document.getElementById('btnCancelar').style.display    = 'inline-block';
    document.getElementById('btnLimpar').style.display      = 'none';

    window.scrollTo({top:0, behavior:'smooth'});
}

/* ═══════════════════════════════════════
   ELIMINAR — modal de confirmação custom
═══════════════════════════════════════ */
var _eliminarId = null;

function confirmarEliminar(id, nome) {
    _eliminarId = id;
    document.getElementById('textoEliminar').textContent =
        'Vai eliminar a turma "' + nome + '". Esta acção não pode ser revertida.';
    abrirOverlay('overlayEliminar');
}

document.getElementById('btnConfirmarEliminar').addEventListener('click', function(){
    if (!_eliminarId) return;
    fecharOverlay('overlayEliminar');

    var fd = new FormData();
    fd.append('acao', 'eliminar');
    fd.append('id', _eliminarId);

    var linha = document.getElementById('linha_' + _eliminarId);
    if (linha) linha.style.opacity = '0.4';

    fetch('turma_ajax.php', {method:'POST', body:fd})
        .then(function(r){ return r.json(); })
        .then(function(d) {
            if (d.status === 'ok') {
                if (linha) {
                    linha.style.transition = 'opacity .3s';
                    linha.style.opacity = '0';
                    setTimeout(function(){ linha.remove(); }, 300);
                }
                toast('✅ Turma eliminada com sucesso', 'sucesso');
            } else {
                if (linha) linha.style.opacity = '1';
                toast('❌ ' + d.msg, 'erro');
            }
        });
    _eliminarId = null;
});

/* ═══════════════════════════════════════
   PESQUISA
═══════════════════════════════════════ */
function filtrarTabela() {
    var termo = document.getElementById('pesquisa').value.toLowerCase();
    document.querySelectorAll('#tabelaTurmas tr').forEach(function(tr){
        tr.style.display = tr.textContent.toLowerCase().includes(termo) ? '' : 'none';
    });
}

/* ═══════════════════════════════════════
   ORDENAÇÃO COM INDICADOR VISUAL
═══════════════════════════════════════ */
var _sortCol = -1;   // coluna actualmente ordenada (-1 = nenhuma)
var _sortAsc = true; // direcção

function ordenarPor(col) {
    // se clicar na mesma coluna, inverte direcção; senão começa ascendente
    if (_sortCol === col) {
        _sortAsc = !_sortAsc;
    } else {
        _sortCol = col;
        _sortAsc = true;
    }

    // ordenar as linhas
    var tbody  = document.getElementById('tabelaTurmas');
    var linhas = Array.from(tbody.querySelectorAll('tr'));
    linhas.sort(function(a, b) {
        var ta = a.cells[col] ? a.cells[col].textContent.trim() : '';
        var tb = b.cells[col] ? b.cells[col].textContent.trim() : '';
        return _sortAsc ? ta.localeCompare(tb, 'pt') : tb.localeCompare(ta, 'pt');
    });
    linhas.forEach(function(tr){ tbody.appendChild(tr); });

    // actualizar indicadores visuais nos cabeçalhos
    [0, 1].forEach(function(i) {
        var th = document.getElementById('th-' + i);
        var si = document.getElementById('si-' + i);
        th.classList.remove('ativo');
        si.textContent = '⇅';
    });
    var thActivo = document.getElementById('th-' + col);
    var siActivo = document.getElementById('si-' + col);
    thActivo.classList.add('ativo');
    siActivo.textContent = _sortAsc ? '▲' : '▼';
}
</script>
</body>
</html>