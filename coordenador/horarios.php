<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Gestão de Horários</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
:root{
  --azul:#001a4d;
  --azul-mid:#003087;
  --azul-light:#e8f0fe;
}

/* ── GRADE ── */
.grade-container{overflow-x:auto}
.grade-container table{table-layout:fixed;width:100%;min-width:600px}
.grade-container th{font-size:12px;letter-spacing:.5px}
.grade-container td{width:120px;height:58px;vertical-align:middle;font-size:12px}

.td-tempo{
  background:#f8fafc;
  font-weight:700;
  font-size:11.5px;
  color:var(--azul-mid);
  white-space:nowrap;
  border-right:2px solid #dee2e6 !important;
}

.intervalo{
  background:#f1f5f9 !important;
  color:#94a3b8;
  font-size:10px;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:1.5px;
  height:26px !important;
}

/* Célula vazia */
.celula{
  cursor:pointer;
  transition:background .15s, box-shadow .15s;
  background:#fff;
}
.celula:hover{background:#f0f4ff !important}

/* Célula com aula — SEM fundo colorido */
.celula-preenchida{
  background:#fff !important;
  border-left:3px solid var(--azul-mid) !important;
  box-shadow:inset 2px 0 0 var(--azul-mid);
}
.celula-preenchida:hover{background:#f5f8ff !important}

.aula-disc{
  font-weight:700;
  font-size:11.5px;
  color:var(--azul);
  display:block;
  line-height:1.3;
}
.aula-prof{
  font-size:10.5px;
  color:#6c757d;
}

/* ── MODAL ── */
#modal-aula{
  border-radius:14px;
  border:none;
  box-shadow:0 20px 60px rgba(0,0,0,.18);
}
#modal-aula h5{
  font-size:15px;font-weight:700;color:var(--azul);
  border-bottom:1px solid #f0f0f0;padding-bottom:12px;margin-bottom:14px;
}
</style>
</head>
<body class="bg-light">

<div class="container-fluid mt-4">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">
      <i class="fa-solid fa-calendar-days me-2 text-primary"></i>Gestão de Horários
    </h3>
    <button class="btn btn-danger px-4" onclick="exportarPDF()">
      <i class="fa-solid fa-file-pdf me-2"></i>Exportar PDF
    </button>
  </div>

  <!-- FILTRO TURMA -->
  <div class="card shadow-sm p-3 mb-4">
    <label class="form-label fw-semibold mb-1">Selecionar Turma</label>
    <select class="form-select" id="turma" style="max-width:320px">
      <option value="">— Selecionar —</option>
      <?php
      $res = $mysqli->query("SELECT id, nome FROM turmas ORDER BY nome");
      while ($c = $res->fetch_assoc()):
      ?>
      <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>

  <!-- GRADE -->
  <div class="card shadow-sm p-0 grade-container">
    <table class="table table-bordered text-center align-middle mb-0">
      <thead class="table-dark">
        <tr>
          <th style="width:110px">Hora</th>
          <th>Seg</th><th>Ter</th><th>Qua</th><th>Qui</th><th>Sex</th>
        </tr>
      </thead>
      <tbody id="grade-horarios-body"></tbody>
    </table>
  </div>

</div>

<!-- MODAL -->
<div id="modal-aula" class="card shadow p-3" style="
  display:none;position:fixed;top:28%;left:50%;
  transform:translate(-50%,-28%);z-index:1050;width:320px;
">
  <h5><i class="fa-solid fa-pen-to-square me-2"></i>Atribuir Aula</h5>
  <input type="hidden" id="dia">
  <input type="hidden" id="tempo">
  <label class="form-label small fw-semibold">Disciplina</label>
  <select id="disciplina" class="form-select form-select-sm mb-2"></select>
  <label class="form-label small fw-semibold">Professor</label>
  <select id="professor" class="form-select form-select-sm mb-3"></select>
  <div class="d-flex gap-2">
    <button id="salvarAula"   class="btn btn-success btn-sm flex-grow-1"><i class="fa-solid fa-floppy-disk"></i> Salvar</button>
    <button id="alterarAula"  class="btn btn-warning btn-sm flex-grow-1"><i class="fa-solid fa-pen"></i> Alterar</button>
    <button id="eliminarAula" class="btn btn-danger  btn-sm flex-grow-1"><i class="fa-solid fa-trash"></i> Eliminar</button>
    <button id="fecharModal"  class="btn btn-secondary btn-sm px-3"><i class="fa-solid fa-xmark"></i></button>
  </div>
</div>

<script src="js/horarios.js"></script>
<script>
function exportarPDF(){
  var turma = $("#turma").val();
  if(!turma){ alert("Selecione uma turma antes de exportar!"); return; }
  window.open("exportar_pdf.php?id_turma=" + turma, "_blank");
}
</script>
</body>
</html>
