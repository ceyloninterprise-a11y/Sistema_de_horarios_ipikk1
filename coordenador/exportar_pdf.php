<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';

if (!isset($_GET['id_turma'])) die("Turma não informada");
$id_turma = intval($_GET['id_turma']);

$stmt = $mysqli->prepare("
    SELECT t.nome AS turma, cl.nome_classe AS classe, cu.nome AS curso, t.turno, t.sala
    FROM turmas t
    JOIN classes cl ON t.id_classe = cl.id_classe
    JOIN cursos cu  ON t.id_curso  = cu.id
    WHERE t.id = ?
");
$stmt->bind_param("i", $id_turma);
$stmt->execute();
$T = $stmt->get_result()->fetch_assoc();
if (!$T) die("Turma não encontrada");

$stmt2 = $mysqli->prepare("
    SELECT h.dia_semana, h.tempo, d.nome AS disciplina, p.nome AS professor
    FROM horarios h
    JOIN disciplinas d ON h.id_disciplina = d.id
    JOIN professores  p ON h.id_professor  = p.id
    WHERE h.id_turma = ?
");
$stmt2->bind_param("i", $id_turma);
$stmt2->execute();
$res2 = $stmt2->get_result();

$grade = [];
while ($r = $res2->fetch_assoc())
    $grade[$r['dia_semana']][$r['tempo']] = $r;

$totalAulas = array_sum(array_map('count', $grade));

$dias      = ["Segunda","Terca","Quarta","Quinta","Sexta"];
$diasLabel = ["Segunda","Terça","Quarta","Quinta","Sexta"];

$tempos = [
  1=>"07:00 – 07:50", 2=>"07:55 – 08:45", 3=>"08:50 – 09:40",
  4=>"INTERVALO",
  5=>"10:00 – 10:50", 6=>"10:55 – 11:45", 7=>"11:50 – 12:40",
  8=>"INTERVALO",
  9=>"13:00 – 13:50",10=>"13:55 – 14:45",11=>"14:50 – 15:40",
  12=>"INTERVALO",
  13=>"16:00 – 16:50",14=>"16:55 – 17:45"
];

$turnoLabel = $T['turno']==='manha' ? 'Manhã' : 'Tarde';
$ano        = date('Y');
$hoje       = date('d/m/Y');
$nomeArq    = 'Horario_'.preg_replace('/[^A-Za-z0-9_-]/','_',$T['turma']).'_'.$ano;

ob_start();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:DejaVu Sans,Arial,sans-serif;font-size:10px;color:#1a1a2e;background:#fff}

/* ── CABEÇALHO ── */
.hdr{background:#001a4d;color:#fff;padding:0}
.hdr-inner{display:table;width:100%;padding:14px 18px}
.hdr-left{display:table-cell;vertical-align:middle;width:60%}
.hdr-right{display:table-cell;vertical-align:middle;text-align:right}
.hdr-logo-row{display:table;margin-bottom:4px}
.hdr-logo-box{display:table-cell;vertical-align:middle;
  background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
  border-radius:6px;padding:4px 8px;margin-right:10px;font-size:8px;
  font-weight:bold;color:#f0c800;letter-spacing:1px;width:52px;text-align:center}
.hdr-inst{display:table-cell;vertical-align:middle}
.hdr-inst-nome{font-size:13px;font-weight:bold;letter-spacing:.3px;margin-bottom:1px}
.hdr-inst-sub{font-size:8px;opacity:.6;text-transform:uppercase;letter-spacing:1px}
.hdr-doc-titulo{font-size:11px;font-weight:bold;color:#f0c800;margin-bottom:2px}
.hdr-doc-sub{font-size:8px;opacity:.65}
.hdr-bar{background:#f0c800;height:3px}

/* ── FAIXA INFO ── */
.info-bar{background:#003087;color:#fff;padding:8px 18px;display:table;width:100%}
.info-cell{display:table-cell;padding-right:18px;vertical-align:middle}
.info-lbl{font-size:7.5px;text-transform:uppercase;letter-spacing:.8px;opacity:.6;display:block;margin-bottom:1px}
.info-val{font-size:10px;font-weight:bold}
.info-badge{background:rgba(255,255,255,.15);border-radius:10px;padding:1px 7px;font-size:9px}

/* ── TABELA ── */
.tbl-wrap{padding:14px 18px}

table{border-collapse:collapse;width:100%}

thead th{
  background:#001a4d;color:#fff;padding:7px 5px;
  text-align:center;font-size:9px;font-weight:bold;
  border:1px solid #001a4d;letter-spacing:.3px
}
thead th:first-child{width:80px;text-align:left;padding-left:8px}

tbody td{
  border:1px solid #dde3ed;padding:5px 4px;
  text-align:center;font-size:9px;
  vertical-align:middle;height:34px
}
tbody td:first-child{
  background:#f3f6fc;font-weight:bold;font-size:8.5px;
  color:#003087;text-align:left;padding-left:8px;
  white-space:nowrap;border-right:2px solid #c5d0e8
}

/* Intervalo */
tr.row-intervalo td{
  background:#f8f9fb;color:#94a3b8;font-size:8px;
  font-weight:bold;text-transform:uppercase;letter-spacing:1.2px;
  height:18px;padding:2px 4px;border-color:#eaecf0
}
tr.row-intervalo td:first-child{
  color:#b0bac9;background:#f4f6fa;border-right:2px solid #c5d0e8
}

/* Célula com aula */
td.com-aula{
  background:#fff;
  border-left:2.5px solid #003087 !important;
}
.disc{font-weight:bold;color:#001a4d;font-size:9px;display:block;line-height:1.3}
.prof{color:#6b7280;font-size:8px;display:block;margin-top:1px}

/* Alternância suave de linhas */
tbody tr:nth-child(even):not(.row-intervalo) td:not(:first-child){background:#fafbfd}

/* ── ESTATÍSTICAS ── */
.stats{padding:0 18px 14px;display:table;width:100%}
.stat-box{
  display:table-cell;width:33%;text-align:center;
  border:1px solid #e5e9f2;border-radius:6px;
  padding:8px 5px;margin:0 4px;background:#f8fafc
}
.stat-num{font-size:16px;font-weight:bold;color:#003087;display:block}
.stat-lbl{font-size:8px;color:#6b7280;text-transform:uppercase;letter-spacing:.5px}

/* ── ASSINATURAS ── */
.assin{padding:8px 18px 14px;display:table;width:100%}
.assin-col{display:table-cell;text-align:center;padding:0 12px}
.assin-linha{border-top:1px solid #1a1a2e;margin-top:24px;margin-bottom:4px}
.assin-cargo{font-size:8px;color:#6b7280;font-weight:bold;text-transform:uppercase;letter-spacing:.5px}

/* ── RODAPÉ ── */
.ftr{display:table;width:100%;padding:8px 18px;border-top:1px solid #e5e9f2;background:#f8fafc}
.ftr-l{display:table-cell;font-size:7.5px;color:#9ca3af}
.ftr-r{display:table-cell;text-align:right;font-size:7.5px;color:#9ca3af}
.ftr-stamp{
  display:inline-block;border:1px solid #003087;color:#003087;
  border-radius:4px;padding:1px 6px;font-size:7px;font-weight:bold;
  letter-spacing:.5px
}
</style>
</head>
<body>

<!-- CABEÇALHO -->
<div class="hdr">
  <div class="hdr-inner">
    <div class="hdr-left">
      <div class="hdr-logo-row">
        <div class="hdr-logo-box">IPIKK</div>
        <div class="hdr-inst" style="padding-left:10px">
          <div class="hdr-inst-nome">Instituto Politécnico Industrial do Kilamba Kiaxi</div>
          <div class="hdr-inst-sub">Luanda · República de Angola</div>
        </div>
      </div>
    </div>
    <div class="hdr-right">
      <div class="hdr-doc-titulo">Horário Escolar Oficial</div>
      <div class="hdr-doc-sub">Ano Lectivo <?= $ano ?></div>
    </div>
  </div>
  <div class="hdr-bar"></div>
</div>

<!-- FAIXA INFO -->
<div class="info-bar">
  <div class="info-cell">
    <span class="info-lbl">Turma</span>
    <span class="info-val"><?= htmlspecialchars($T['turma']) ?></span>
  </div>
  <div class="info-cell">
    <span class="info-lbl">Curso</span>
    <span class="info-val"><?= htmlspecialchars($T['curso']) ?></span>
  </div>
  <div class="info-cell">
    <span class="info-lbl">Classe</span>
    <span class="info-val"><?= htmlspecialchars($T['classe']) ?></span>
  </div>
  <div class="info-cell">
    <span class="info-lbl">Turno</span>
    <span class="info-val info-badge"><?= $turnoLabel ?></span>
  </div>
  <?php if (!empty($T['sala'])): ?>
  <div class="info-cell">
    <span class="info-lbl">Sala</span>
    <span class="info-val"><?= htmlspecialchars($T['sala']) ?></span>
  </div>
  <?php endif; ?>
  <div class="info-cell" style="text-align:right;float:right">
    <span class="info-lbl">Emitido em</span>
    <span class="info-val"><?= $hoje ?></span>
  </div>
</div>

<!-- TABELA -->
<div class="tbl-wrap">
<table>
  <thead>
    <tr>
      <th style="text-align:left;padding-left:8px">Hora / Dia</th>
      <?php foreach ($diasLabel as $dl): ?><th><?= $dl ?></th><?php endforeach; ?>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($tempos as $idx => $hora): ?>
    <?php if ($hora === 'INTERVALO'): ?>
    <tr class="row-intervalo">
      <td>Intervalo</td>
      <?php for ($i=0;$i<5;$i++): ?><td></td><?php endfor; ?>
    </tr>
    <?php else: ?>
    <tr>
      <td><?= $hora ?></td>
      <?php foreach ($dias as $dia): ?>
        <?php $a = $grade[$dia][$idx] ?? null; ?>
        <?php if ($a): ?>
        <td class="com-aula">
          <span class="disc"><?= htmlspecialchars($a['disciplina']) ?></span>
          <span class="prof"><?= htmlspecialchars($a['professor']) ?></span>
        </td>
        <?php else: ?><td></td><?php endif; ?>
      <?php endforeach; ?>
    </tr>
    <?php endif; ?>
  <?php endforeach; ?>
  </tbody>
</table>
</div>

<!-- ESTATÍSTICAS -->
<div class="stats">
  <table style="border:none;width:100%"><tr>
    <td style="width:33%;text-align:center;padding:6px 8px;background:#f3f6fc;border:1px solid #e5e9f2;border-radius:4px">
      <span class="stat-num"><?= $totalAulas ?></span>
      <span class="stat-lbl">Aulas / Semana</span>
    </td>
    <td style="width:5px"></td>
    <td style="width:33%;text-align:center;padding:6px 8px;background:#f3f6fc;border:1px solid #e5e9f2;border-radius:4px">
      <span class="stat-num"><?= $totalAulas * 50 ?> min</span>
      <span class="stat-lbl">Carga Horária</span>
    </td>
    <td style="width:5px"></td>
    <td style="width:33%;text-align:center;padding:6px 8px;background:#f3f6fc;border:1px solid #e5e9f2;border-radius:4px">
      <span class="stat-num"><?= $turnoLabel ?></span>
      <span class="stat-lbl">Turno</span>
    </td>
  </tr></table>
</div>

<!-- ASSINATURAS -->
<div class="assin">
  <table style="border:none;width:100%"><tr>
    <td style="text-align:center;padding:0 10px">
      <div class="assin-linha"></div>
      <div class="assin-cargo">Director(a) Pedagógico(a)</div>
    </td>
    <td style="text-align:center;padding:0 10px">
      <div class="assin-linha"></div>
      <div class="assin-cargo">Coordenador(a) de Turno</div>
    </td>
    <td style="text-align:center;padding:0 10px">
      <div class="assin-linha"></div>
      <div class="assin-cargo">Secretaria Académica</div>
    </td>
  </tr></table>
</div>

<!-- RODAPÉ -->
<div class="ftr">
  <div class="ftr-l">IPIKK — Instituto Politécnico Industrial do Kilamba Kiaxi &nbsp;|&nbsp; Luanda, Angola</div>
  <div class="ftr-r">
    <span class="ftr-stamp">DOCUMENTO OFICIAL</span>
    &nbsp; Gerado em <?= date('d/m/Y H:i') ?>
  </div>
</div>

</body>
</html>
<?php
$html = ob_get_clean();

$autoload = __DIR__ . '/../dompdf/autoload.inc.php';

if (!file_exists($autoload)) {
    header("Content-Type: text/html; charset=UTF-8");
    echo $html;
    echo '<script>setTimeout(function(){window.print();},400);</script>';
    exit;
}

require_once $autoload;
use Dompdf\Dompdf;
use Dompdf\Options;

$opt = new Options();
$opt->set('defaultFont', 'DejaVu Sans');
$opt->set('isHtml5ParserEnabled', true);
$opt->set('isRemoteEnabled', false);

$pdf = new Dompdf($opt);
$pdf->loadHtml($html, 'UTF-8');
$pdf->setPaper('A4', 'landscape');
$pdf->render();
$pdf->stream($nomeArq . '.pdf', ['Attachment' => false]);
