<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';

if (!isset($_GET['id_professor'])) die("Professor não informado");
$id_prof = intval($_GET['id_professor']);

// Dados do professor
$stmt = $mysqli->prepare("SELECT id, nome FROM professores WHERE id = ?");
$stmt->bind_param("i", $id_prof);
$stmt->execute();
$P = $stmt->get_result()->fetch_assoc();
if (!$P) die("Professor não encontrado");

// Horário do professor
$stmt2 = $mysqli->prepare("
    SELECT h.dia_semana, h.tempo, d.nome AS disciplina, t.nome AS turma, t.sala, t.turno
    FROM horarios h
    JOIN disciplinas d ON h.id_disciplina = d.id
    JOIN turmas      t ON h.id_turma      = t.id
    WHERE h.id_professor = ?
    ORDER BY h.dia_semana, h.tempo
");
$stmt2->bind_param("i", $id_prof);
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

$ano     = date('Y');
$hoje    = date('d/m/Y');
$nomeArq = 'Horario_Prof_'.preg_replace('/[^A-Za-z0-9_-]/','_',$P['nome']).'_'.$ano;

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
.hdr{background:#001a4d;color:#fff}
.hdr-inner{display:table;width:100%;padding:14px 18px}
.hdr-left{display:table-cell;vertical-align:middle;width:60%}
.hdr-right{display:table-cell;vertical-align:middle;text-align:right}
.hdr-row{display:table;margin-bottom:4px}
.hdr-logo{display:table-cell;vertical-align:middle;
  background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
  border-radius:6px;padding:3px 7px;font-size:8px;font-weight:bold;
  color:#f0c800;letter-spacing:1px;width:50px;text-align:center}
.hdr-inst{display:table-cell;vertical-align:middle;padding-left:10px}
.hdr-inst-nome{font-size:13px;font-weight:bold;letter-spacing:.3px;margin-bottom:1px}
.hdr-inst-sub{font-size:8px;opacity:.6;text-transform:uppercase;letter-spacing:1px}
.hdr-doc-titulo{font-size:11px;font-weight:bold;color:#f0c800;margin-bottom:2px}
.hdr-doc-sub{font-size:8px;opacity:.65}
.hdr-bar{background:#f0c800;height:3px}

/* ── FAIXA PROFESSOR ── */
.prof-bar{background:#003087;color:#fff;padding:10px 18px;display:table;width:100%}
.prof-avatar{
  display:table-cell;vertical-align:middle;width:36px;
  background:rgba(255,255,255,.15);border-radius:50%;
  text-align:center;font-size:15px;padding:4px;border:1px solid rgba(255,255,255,.25)
}
.prof-info{display:table-cell;vertical-align:middle;padding-left:12px;width:55%}
.prof-nome{font-size:13px;font-weight:bold;margin-bottom:2px}
.prof-sub{font-size:8px;opacity:.65;text-transform:uppercase;letter-spacing:.5px}
.prof-stats{display:table-cell;vertical-align:middle;text-align:right}
.prof-stat-num{font-size:18px;font-weight:bold;color:#f0c800;display:block}
.prof-stat-lbl{font-size:7.5px;opacity:.7;text-transform:uppercase;letter-spacing:.5px}
.prof-date{font-size:8px;opacity:.6;margin-top:3px}

/* ── TABELA ── */
.tbl-wrap{padding:14px 18px}

table{border-collapse:collapse;width:100%}

thead th{
  background:#001a4d;color:#fff;padding:7px 4px;
  text-align:center;font-size:9px;font-weight:bold;
  border:1px solid #001a4d;letter-spacing:.3px
}
thead th:first-child{width:82px;text-align:left;padding-left:8px}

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

/* Aula */
td.com-aula{
  background:#fff;
  border-left:2.5px solid #003087 !important;
}
.disc{font-weight:bold;color:#001a4d;font-size:9px;display:block;line-height:1.3}
.turm{color:#6b7280;font-size:8px;display:block;margin-top:1px}

/* Zebra suave */
tbody tr:nth-child(even):not(.row-intervalo) td:not(:first-child){background:#fafbfd}

/* ── RESUMO POR DIA ── */
.resumo{padding:0 18px 12px;display:table;width:100%}
.resumo-inner{display:table;width:100%;border-collapse:separate;border-spacing:4px 0}
.resumo-cell{display:table-cell;text-align:center;background:#f3f6fc;
  border:1px solid #e5e9f2;border-radius:4px;padding:5px 3px}
.resumo-num{font-size:13px;font-weight:bold;color:#003087;display:block}
.resumo-dia{font-size:7.5px;color:#6b7280;text-transform:uppercase;letter-spacing:.5px}

/* ── ASSINATURAS ── */
.assin{padding:6px 18px 12px}
.assin-table{width:100%;border-collapse:separate;border-spacing:10px 0}
.assin-col{text-align:center;padding:0}
.assin-linha{border-top:1px solid #1a1a2e;margin-top:22px;margin-bottom:4px}
.assin-cargo{font-size:7.5px;color:#6b7280;font-weight:bold;text-transform:uppercase;letter-spacing:.5px}

/* ── RODAPÉ ── */
.ftr{display:table;width:100%;padding:7px 18px;border-top:1px solid #e5e9f2;background:#f8fafc}
.ftr-l{display:table-cell;font-size:7.5px;color:#9ca3af}
.ftr-r{display:table-cell;text-align:right;font-size:7.5px;color:#9ca3af}
.stamp{display:inline-block;border:1px solid #003087;color:#003087;
  border-radius:4px;padding:1px 6px;font-size:7px;font-weight:bold;letter-spacing:.5px}
</style>
</head>
<body>

<!-- CABEÇALHO -->
<div class="hdr">
  <div class="hdr-inner">
    <div class="hdr-left">
      <div class="hdr-row">
        <div class="hdr-logo">IPIKK</div>
        <div class="hdr-inst">
          <div class="hdr-inst-nome">Instituto Politécnico Industrial do Kilamba Kiaxi</div>
          <div class="hdr-inst-sub">Luanda · República de Angola</div>
        </div>
      </div>
    </div>
    <div class="hdr-right">
      <div class="hdr-doc-titulo">Horário Individual do Professor</div>
      <div class="hdr-doc-sub">Ano Lectivo <?= $ano ?></div>
    </div>
  </div>
  <div class="hdr-bar"></div>
</div>

<!-- FAIXA PROFESSOR -->
<div class="prof-bar">
  <div class="prof-avatar">👨‍🏫</div>
  <div class="prof-info">
    <div class="prof-nome"><?= htmlspecialchars($P['nome']) ?></div>
    <div class="prof-sub">Professor(a) · IPIKK</div>
  </div>
  <div class="prof-stats">
    <span class="prof-stat-num"><?= $totalAulas ?></span>
    <span class="prof-stat-lbl">Aulas / Semana</span>
    <div class="prof-date">Emitido em <?= $hoje ?></div>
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
          <span class="turm"><?= htmlspecialchars($a['turma']) ?></span>
        </td>
        <?php else: ?><td></td><?php endif; ?>
      <?php endforeach; ?>
    </tr>
    <?php endif; ?>
  <?php endforeach; ?>
  </tbody>
</table>
</div>

<!-- RESUMO POR DIA -->
<?php
$contagemDia = [];
foreach ($diasLabel as $i => $dl) {
    $d = $dias[$i];
    $contagemDia[$dl] = isset($grade[$d]) ? count($grade[$d]) : 0;
}
?>
<div class="resumo">
  <table style="border:none;width:100%"><tr>
  <?php foreach ($contagemDia as $dia => $n): ?>
    <td style="text-align:center;padding:4px 4px;background:#f3f6fc;border:1px solid #e5e9f2;border-radius:4px">
      <span style="font-size:13px;font-weight:bold;color:#003087;display:block"><?= $n ?></span>
      <span style="font-size:7.5px;color:#6b7280;text-transform:uppercase;letter-spacing:.5px"><?= substr($dia,0,3) ?></span>
    </td>
    <td style="width:4px"></td>
  <?php endforeach; ?>
    <td style="text-align:center;padding:4px 4px;background:#003087;border-radius:4px">
      <span style="font-size:13px;font-weight:bold;color:#f0c800;display:block"><?= $totalAulas ?></span>
      <span style="font-size:7.5px;color:rgba(255,255,255,.7);text-transform:uppercase;letter-spacing:.5px">Total</span>
    </td>
  </tr></table>
</div>

<!-- ASSINATURAS -->
<div class="assin">
  <table class="assin-table"><tr>
    <td class="assin-col">
      <div class="assin-linha"></div>
      <div class="assin-cargo">Professor(a)</div>
    </td>
    <td class="assin-col">
      <div class="assin-linha"></div>
      <div class="assin-cargo">Coordenador(a) de Turno</div>
    </td>
    <td class="assin-col">
      <div class="assin-linha"></div>
      <div class="assin-cargo">Director(a) Pedagógico(a)</div>
    </td>
  </tr></table>
</div>

<!-- RODAPÉ -->
<div class="ftr">
  <div class="ftr-l">IPIKK — Instituto Politécnico Industrial do Kilamba Kiaxi &nbsp;|&nbsp; Luanda, Angola</div>
  <div class="ftr-r">
    <span class="stamp">DOCUMENTO OFICIAL</span>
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
