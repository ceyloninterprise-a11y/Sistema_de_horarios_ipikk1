<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php';

$totalTurmas       = $mysqli->query("SELECT COUNT(*) as t FROM turmas")->fetch_assoc()['t'];
$totalProf         = $mysqli->query("SELECT COUNT(*) as t FROM professores")->fetch_assoc()['t'];
$totalAulas        = $mysqli->query("SELECT COUNT(*) as t FROM horarios")->fetch_assoc()['t'];
$totalDisciplinas  = $mysqli->query("SELECT COUNT(*) as t FROM disciplinas")->fetch_assoc()['t'];
$totalCursos       = $mysqli->query("SELECT COUNT(*) as t FROM cursos")->fetch_assoc()['t'];
$totalCoordenacoes = $mysqli->query("SELECT COUNT(*) as t FROM coordenacoes")->fetch_assoc()['t'];

$manhaTurmas = $mysqli->query("SELECT COUNT(*) as t FROM turmas WHERE turno='manha'")->fetch_assoc()['t'];
$tardeTurmas = $mysqli->query("SELECT COUNT(*) as t FROM turmas WHERE turno='tarde'")->fetch_assoc()['t'];

$resCarga = $mysqli->query("
    SELECT p.nome, p.carga_maxima, COUNT(h.id) as total_aulas
    FROM professores p
    LEFT JOIN horarios h ON p.id = h.id_professor
    GROUP BY p.id, p.nome, p.carga_maxima
    ORDER BY total_aulas DESC
");
$professoresCarga = [];
while ($r = $resCarga->fetch_assoc()) $professoresCarga[] = $r;

$resDisc = $mysqli->query("
    SELECT d.nome, COUNT(h.id) as total
    FROM disciplinas d
    LEFT JOIN horarios h ON d.id = h.id_disciplina
    GROUP BY d.id, d.nome ORDER BY total DESC LIMIT 6
");
$labelsDisc = []; $dadosDisc = [];
while ($r = $resDisc->fetch_assoc()) { $labelsDisc[] = $r['nome']; $dadosDisc[] = (int)$r['total']; }

$resCursoTurma = $mysqli->query("
    SELECT c.nome, COUNT(t.id) as total
    FROM cursos c
    LEFT JOIN turmas t ON c.id = t.id_curso
    GROUP BY c.id, c.nome HAVING COUNT(t.id) > 0 ORDER BY total DESC
");
$labelsCurso = []; $dadosCurso = [];
while ($r = $resCursoTurma->fetch_assoc()) { $labelsCurso[] = $r['nome']; $dadosCurso[] = (int)$r['total']; }

$resTurma = $mysqli->query("
    SELECT t.nome, t.turno, c.nome AS curso,
           COUNT(h.id) as aulas,
           COUNT(DISTINCT h.id_professor) as num_profs,
           COUNT(DISTINCT h.id_disciplina) as num_discs
    FROM turmas t JOIN cursos c ON t.id_curso = c.id
    LEFT JOIN horarios h ON t.id = h.id_turma
    GROUP BY t.id, t.nome, t.turno, c.nome ORDER BY aulas DESC
");
$turmasDetalhe = [];
while ($r = $resTurma->fetch_assoc()) $turmasDetalhe[] = $r;

$profSemAulas = $mysqli->query("
    SELECT p.nome FROM professores p
    LEFT JOIN horarios h ON p.id = h.id_professor
    WHERE h.id IS NULL ORDER BY p.nome
");

/* ── PROFESSORES >= 80% — SEM alias no HAVING ── */
$profLimite = $mysqli->query("
    SELECT p.nome, COUNT(h.id) as aulas, p.carga_maxima
    FROM professores p
    JOIN horarios h ON p.id = h.id_professor
    GROUP BY p.id, p.nome, p.carga_maxima
    HAVING COUNT(h.id) / p.carga_maxima >= 0.8
    ORDER BY COUNT(h.id) / p.carga_maxima DESC
");
$alertasLimite = [];
while ($r = $profLimite->fetch_assoc()) $alertasLimite[] = $r;
?>
<style>
.stat-card{border-radius:10px;padding:18px 22px;background:#fff;border:1px solid #e9ecef;
  box-shadow:0 2px 8px rgba(0,0,0,.06);display:flex;align-items:center;gap:16px;
  transition:transform .2s,box-shadow .2s}
.stat-card:hover{transform:translateY(-3px);box-shadow:0 6px 20px rgba(0,0,0,.1)}
.stat-icon{width:48px;height:48px;border-radius:10px;display:flex;align-items:center;
  justify-content:center;font-size:22px;flex-shrink:0}
.stat-num{font-size:28px;font-weight:700;color:#212529;line-height:1}
.stat-lbl{font-size:12px;color:#6c757d;margin-top:3px}
.barra-wrap{height:8px;background:#e9ecef;border-radius:10px;overflow:hidden}
.barra-fill{height:100%;border-radius:10px;transition:width .6s}
.bt-m{background:#e8f0fe;color:#1a56db;border-radius:6px;padding:2px 10px;font-size:11px;font-weight:600}
.bt-t{background:#fff3e0;color:#c05621;border-radius:6px;padding:2px 10px;font-size:11px;font-weight:600}
.alerta-card{border-left:4px solid #f6c23e;background:#fffbf0;border-radius:8px;padding:12px 16px;margin-bottom:8px;font-size:13px}
.alerta-card.vermelho{border-color:#e74a3b;background:#fff5f5}
</style>

<div class="container-fluid py-3">
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0 fw-bold">📊 Painel de Relatórios</h4>
        <small class="text-muted">Visão geral do sistema de horários — IPIKK</small>
    </div>
</div>

<!-- CARDS -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['🏫','#eef2ff',$totalTurmas,'Turmas'],
        ['👨‍🏫','#f0fdf4',$totalProf,'Professores'],
        ['📅','#fff7ed',$totalAulas,'Aulas'],
        ['📚','#fdf4ff',$totalDisciplinas,'Disciplinas'],
        ['🎓','#f0f9ff',$totalCursos,'Cursos'],
        ['🏢','#fefce8',$totalCoordenacoes,'Coordenações'],
    ];
    foreach ($cards as [$icon,$bg,$val,$lbl]): ?>
    <div class="col-md-2 col-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:<?= $bg ?>"><?= $icon ?></div>
            <div><div class="stat-num"><?= $val ?></div><div class="stat-lbl"><?= $lbl ?></div></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- TURNO + ALERTAS -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">🌅 Turmas por Turno</h6>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="bt-m" style="min-width:50px">Manhã</span>
                    <div class="flex-grow-1"><div class="barra-wrap">
                        <div class="barra-fill" style="width:<?= $totalTurmas>0?round(($manhaTurmas/$totalTurmas)*100):0 ?>%;background:#1a56db"></div>
                    </div></div>
                    <strong><?= $manhaTurmas ?></strong>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="bt-t" style="min-width:50px">Tarde</span>
                    <div class="flex-grow-1"><div class="barra-wrap">
                        <div class="barra-fill" style="width:<?= $totalTurmas>0?round(($tardeTurmas/$totalTurmas)*100):0 ?>%;background:#c05621"></div>
                    </div></div>
                    <strong><?= $tardeTurmas ?></strong>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">⚠️ Alertas do Sistema</h6>
                <?php $semCount = $profSemAulas->num_rows; $limCount = count($alertasLimite);
                if ($semCount === 0 && $limCount === 0): ?>
                    <div class="text-success d-flex align-items-center gap-2">
                        <span style="font-size:20px">✅</span><span>Nenhum alerta. Sistema em boas condições.</span>
                    </div>
                <?php else: ?>
                    <?php if ($semCount > 0): ?>
                    <div class="alerta-card">👤 <strong><?= $semCount ?> professor(es) sem aulas atribuídas</strong></div>
                    <?php endif; ?>
                    <?php foreach ($alertasLimite as $a): ?>
                    <div class="alerta-card vermelho">🔴 <strong><?= htmlspecialchars($a['nome']) ?></strong>
                        — <?= $a['aulas'] ?>/<?= $a['carga_maxima'] ?> (<?= round(($a['aulas']/$a['carga_maxima'])*100) ?>%)</div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- GRÁFICOS -->
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom fw-semibold">📊 Disciplinas mais leccionadas</div>
            <div class="card-body"><canvas id="graficoBarra" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom fw-semibold">🥧 Turmas por Curso</div>
            <div class="card-body"><canvas id="graficoPizza" height="120"></canvas></div>
        </div>
    </div>
</div>

<!-- CARGA PROFESSORES -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white border-bottom fw-semibold">👨‍🏫 Carga Semanal dos Professores</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Professor</th><th class="text-center">Aulas</th><th class="text-center">Máximo</th><th style="width:35%">Ocupação</th><th class="text-center">Estado</th></tr></thead>
            <tbody>
            <?php foreach ($professoresCarga as $p):
                $pct = $p['carga_maxima']>0 ? min(round(($p['total_aulas']/$p['carga_maxima'])*100),100) : 0;
                if ($pct>=90)      {$cor='#dc3545';$badge='<span style="background:#fff5f5;color:#dc3545;border-radius:6px;padding:2px 8px;font-size:11px;font-weight:600">Crítico</span>';}
                elseif ($pct>=70)  {$cor='#f6c23e';$badge='<span style="background:#fffbf0;color:#856404;border-radius:6px;padding:2px 8px;font-size:11px;font-weight:600">Elevado</span>';}
                elseif ($pct>0)    {$cor='#1cc88a';$badge='<span style="background:#f0fdf4;color:#166534;border-radius:6px;padding:2px 8px;font-size:11px;font-weight:600">Normal</span>';}
                else               {$cor='#dee2e6';$badge='<span style="background:#f8f9fa;color:#6c757d;border-radius:6px;padding:2px 8px;font-size:11px;font-weight:600">Sem aulas</span>';}
            ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($p['nome']) ?></td>
                    <td class="text-center"><?= $p['total_aulas'] ?></td>
                    <td class="text-center text-muted"><?= $p['carga_maxima'] ?></td>
                    <td><div class="d-flex align-items-center gap-2">
                        <div class="barra-wrap flex-grow-1"><div class="barra-fill" style="width:<?= $pct ?>%;background:<?= $cor ?>"></div></div>
                        <small style="min-width:35px;text-align:right;color:<?= $cor ?>;font-weight:600"><?= $pct ?>%</small>
                    </div></td>
                    <td class="text-center"><?= $badge ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- DETALHE TURMAS -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white border-bottom fw-semibold">🏫 Detalhe das Turmas</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Turma</th><th>Curso</th><th class="text-center">Turno</th><th class="text-center">Aulas</th><th class="text-center">Professores</th><th class="text-center">Disciplinas</th><th class="text-center">Preenchimento</th></tr></thead>
            <tbody>
            <?php $MAX=55; foreach ($turmasDetalhe as $t):
                $pct=min(round(($t['aulas']/$MAX)*100),100);
                $turnoLabel=$t['turno']==='manha'?"<span class='bt-m'>Manhã</span>":"<span class='bt-t'>Tarde</span>";
            ?>
                <tr>
                    <td class="fw-bold"><?= htmlspecialchars($t['nome']) ?></td>
                    <td class="text-muted" style="font-size:13px"><?= htmlspecialchars($t['curso']) ?></td>
                    <td class="text-center"><?= $turnoLabel ?></td>
                    <td class="text-center"><strong><?= $t['aulas'] ?></strong></td>
                    <td class="text-center"><?= $t['num_profs'] ?></td>
                    <td class="text-center"><?= $t['num_discs'] ?></td>
                    <td><div class="d-flex align-items-center gap-2 justify-content-center">
                        <div class="barra-wrap" style="width:100px"><div class="barra-fill" style="width:<?= $pct ?>%;background:<?= $pct>=80?'#1cc88a':($pct>=40?'#f6c23e':'#e74a3b') ?>"></div></div>
                        <small style="font-weight:600"><?= $pct ?>%</small>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($turmasDetalhe)): ?><tr><td colspan="7" class="text-center text-muted py-4">Nenhuma turma cadastrada</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function(){
    var labelsDisc=<?= json_encode($labelsDisc) ?>,dadosDisc=<?= json_encode($dadosDisc) ?>;
    var labelsCurso=<?= json_encode($labelsCurso) ?>,dadosCurso=<?= json_encode($dadosCurso) ?>;
    var paleta=['#4e73df','#1cc88a','#f6c23e','#e74a3b','#6f42c1','#20c9a6'];
    new Chart(document.getElementById('graficoBarra'),{type:'bar',data:{labels:labelsDisc,datasets:[{label:'Aulas',data:dadosDisc,backgroundColor:paleta,borderRadius:6,borderSkipped:false}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0}},x:{grid:{display:false}}}}});
    new Chart(document.getElementById('graficoPizza'),{type:'doughnut',data:{labels:labelsCurso,datasets:[{data:dadosCurso,backgroundColor:paleta,borderWidth:2,borderColor:'#fff'}]},options:{responsive:true,plugins:{legend:{position:'bottom',labels:{boxWidth:12,font:{size:11}}}},cutout:'65%'}});
})();
</script>