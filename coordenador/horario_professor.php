<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';
?>
<style>
:root{--azul:#001a4d;--azul-mid:#003087;--azul-light:#e8f0fe}

.grade-wrap{overflow-x:auto}
.grade-wrap table{table-layout:fixed;width:100%;min-width:700px}
.grade-wrap th{font-size:11.5px;letter-spacing:.4px}
.grade-wrap td{width:120px;height:58px;vertical-align:middle;text-align:center;font-size:12px}

/* Coluna hora */
.td-hora{
  background:#f8fafc;font-weight:700;font-size:11px;
  color:var(--azul-mid);white-space:nowrap;text-align:left;
  padding-left:10px !important;
  border-right:2px solid #dee2e6 !important;
}

/* Intervalo */
.cel-intervalo{
  background:#f1f5f9 !important;
  color:#94a3b8;font-size:9px;font-weight:700;
  text-transform:uppercase;letter-spacing:1.5px;
  height:22px !important;padding:2px 4px;
}

/* Célula vazia */
.cel-vazio{background:#fff}

/* Célula com aula — SEM fundo colorido */
.cel-aula{
  background:#fff !important;
  border-left:3px solid var(--azul-mid) !important;
  cursor:default;
}
.cel-aula:hover{background:#f5f8ff !important}

.aula-nome{font-weight:700;font-size:11.5px;color:var(--azul);display:block;line-height:1.3}
.aula-turma{font-size:10px;color:#6c757d;display:block;margin-top:1px}

/* Estado vazio */
#estadoVazio{
  border:2px dashed #dee2e6;background:#fafbfc;
  border-radius:12px;padding:48px 20px;text-align:center;color:#9ca3af
}
#estadoVazio .icon{font-size:40px;margin-bottom:12px;display:block}

/* Legenda */
.legenda{display:flex;align-items:center;gap:16px;font-size:12px;color:#6c757d}
.leg-item{display:flex;align-items:center;gap:6px}
.leg-box{width:14px;height:14px;border-radius:3px;flex-shrink:0}
</style>

<div class="container-fluid py-3">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
      <i class="fa-solid fa-chalkboard-user me-2 text-primary"></i>Horário do Professor
    </h4>
    <button class="btn btn-danger px-3" id="btnExportarPdf" style="display:none" onclick="exportarPdfProf()">
      <i class="fa-solid fa-file-pdf me-2"></i>Exportar PDF
    </button>
  </div>

  <!-- SELETOR -->
  <div class="card shadow-sm p-4 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-5">
        <label class="form-label fw-semibold">Selecionar Professor</label>
        <select id="selProf" class="form-select">
          <option value="">— Selecione um professor —</option>
          <?php
          $res = $mysqli->query("SELECT id, nome FROM professores ORDER BY nome");
          while ($p = $res->fetch_assoc()):
          ?>
          <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-4">
        <div id="infoProf" style="display:none" class="d-flex align-items-center gap-2">
          <span class="badge bg-primary" id="badgeAulas"></span>
          <span class="text-muted" style="font-size:13px" id="textoInfo"></span>
        </div>
      </div>
    </div>
  </div>

  <!-- ESTADO VAZIO -->
  <div id="estadoVazio">
    <span class="icon">👆</span>
    <strong style="font-size:15px">Selecione um professor</strong>
    <p style="font-size:13px;margin-top:6px;margin-bottom:0">para visualizar o horário semanal</p>
  </div>

  <!-- GRADE -->
  <div id="gradeWrap" style="display:none">
    <div class="card shadow-sm mb-3">
      <div class="card-header bg-white border-bottom d-flex align-items-center gap-3 py-3">
        <span class="fw-bold text-dark" id="tituloProf" style="font-size:14px"></span>
      </div>
      <div class="card-body p-0 grade-wrap">
        <table class="table table-bordered mb-0">
          <thead class="table-dark">
            <tr>
              <th style="width:120px;text-align:left;padding-left:12px">Hora</th>
              <th>Segunda</th><th>Terça</th><th>Quarta</th><th>Quinta</th><th>Sexta</th>
            </tr>
          </thead>
          <tbody id="gradeBody"></tbody>
        </table>
      </div>
    </div>

    <!-- Legenda -->
    <div class="legenda ps-1 mb-2">
      <div class="leg-item">
        <div class="leg-box" style="background:#fff;border:2px solid #003087;border-left-width:4px"></div>
        <span>Aula atribuída</span>
      </div>
      <div class="leg-item">
        <div class="leg-box" style="background:#f1f5f9;border:1px solid #e2e8f0"></div>
        <span>Intervalo</span>
      </div>
      <div class="leg-item">
        <div class="leg-box" style="background:#fff;border:1px solid #e2e8f0"></div>
        <span>Livre</span>
      </div>
    </div>
  </div>

</div>

<script>
(function(){

var tempos = [
  {label:'07:00 – 07:50', num:1},
  {label:'07:55 – 08:45', num:2},
  {label:'08:50 – 09:40', num:3},
  {label:'INTERVALO',     num:null},
  {label:'10:00 – 10:50', num:5},
  {label:'10:55 – 11:45', num:6},
  {label:'11:50 – 12:40', num:7},
  {label:'INTERVALO',     num:null},
  {label:'13:00 – 13:50', num:9},
  {label:'13:55 – 14:45', num:10},
  {label:'14:50 – 15:40', num:11},
  {label:'INTERVALO',     num:null},
  {label:'16:00 – 16:50', num:13},
  {label:'16:55 – 17:45', num:14}
];

var dias = ['Segunda','Terca','Quarta','Quinta','Sexta'];

function gerarGrade() {
  var tbody = document.getElementById('gradeBody');
  tbody.innerHTML = '';
  tempos.forEach(function(t) {
    var tr = document.createElement('tr');
    // Célula hora
    var tdH = document.createElement('td');
    tdH.className = t.num === null ? 'cel-intervalo td-hora' : 'td-hora';
    tdH.textContent = t.label;
    tr.appendChild(tdH);
    // Dias
    dias.forEach(function(dia) {
      var td = document.createElement('td');
      if (t.num === null) {
        td.className = 'cel-intervalo';
        td.textContent = '—';
      } else {
        td.className = 'cel-vazio';
        td.dataset.dia   = dia;
        td.dataset.tempo = t.num;
      }
      tr.appendChild(td);
    });
    tbody.appendChild(tr);
  });
}

function preencherGrade(dados) {
  document.querySelectorAll('.cel-vazio,.cel-aula').forEach(function(td){
    td.className = 'cel-vazio';
    td.innerHTML = '';
    td.title = '';
  });
  dados.forEach(function(aula) {
    var cells = document.querySelectorAll('td[data-dia="'+aula.dia_semana+'"][data-tempo="'+aula.tempo+'"]');
    cells.forEach(function(td){
      td.className = 'cel-aula';
      td.innerHTML = '<span class="aula-nome">'+aula.disciplina+'</span>'
                   + '<span class="aula-turma">🏫 '+aula.turma+'</span>';
      td.title = 'Turma: '+aula.turma+' | Sala: '+aula.sala;
    });
  });
}

var sel = document.getElementById('selProf');
if (sel) {
  gerarGrade();

  sel.addEventListener('change', function(){
    var id   = this.value;
    var nome = this.options[this.selectedIndex].text;
    var gradeWrap  = document.getElementById('gradeWrap');
    var estadoVazio= document.getElementById('estadoVazio');
    var btnPdf     = document.getElementById('btnExportarPdf');
    var infoProf   = document.getElementById('infoProf');

    if (!id) {
      gradeWrap.style.display   = 'none';
      estadoVazio.style.display = 'block';
      btnPdf.style.display      = 'none';
      infoProf.style.display    = 'none';
      return;
    }

    // Guardar id para exportar
    sel.dataset.profId = id;

    document.getElementById('tituloProf').textContent = 'Horário de ' + nome;
    gradeWrap.style.display   = 'block';
    estadoVazio.style.display = 'none';
    btnPdf.style.display      = 'inline-block';

    fetch('carregar_horario_professor.php?id_professor='+id)
      .then(function(r){ return r.json(); })
      .then(function(dados){
        preencherGrade(dados);
        var n = dados.length;
        document.getElementById('badgeAulas').textContent  = n + ' aula'+(n!==1?'s':'');
        document.getElementById('textoInfo').textContent   = 'esta semana';
        infoProf.style.display = 'flex';
      })
      .catch(function(){
        document.getElementById('badgeAulas').textContent = 'Erro';
        infoProf.style.display = 'flex';
      });
  });
}

// Expor função de exportar globalmente
window.exportarPdfProf = function(){
  var id = document.getElementById('selProf').dataset.profId;
  if (!id) { alert('Selecione um professor!'); return; }
  window.open('../coordenador/exportar_pdf_professor.php?id_professor='+id, '_blank');
};

})();
</script>
