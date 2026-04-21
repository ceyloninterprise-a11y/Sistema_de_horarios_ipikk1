<?php require_once __DIR__ . "/../config.php";
require_once __DIR__ . '/auth_check.php'; ?>
<?php
$totalTurmas  = $mysqli->query("SELECT COUNT(*) as t FROM turmas")->fetch_assoc()['t'];
$totalAulas   = $mysqli->query("SELECT COUNT(*) as t FROM horarios")->fetch_assoc()['t'];
$totalProf    = $mysqli->query("SELECT COUNT(*) as t FROM professores")->fetch_assoc()['t'];

// Turmas com horário incompleto (menos de 20 aulas)
$turmasInc = $mysqli->query("
    SELECT t.nome, COUNT(h.id) as aulas
    FROM turmas t LEFT JOIN horarios h ON t.id=h.id_turma
    GROUP BY t.id HAVING aulas < 20 ORDER BY aulas ASC LIMIT 5
");

// Próximas aulas (professores e turmas com mais carga)
$topTurmas = $mysqli->query("
    SELECT t.nome, t.turno, COUNT(h.id) as aulas
    FROM turmas t LEFT JOIN horarios h ON t.id=h.id_turma
    GROUP BY t.id ORDER BY aulas DESC LIMIT 5
");

$topProfs = $mysqli->query("
    SELECT p.nome, COUNT(h.id) as aulas, p.carga_maxima
    FROM professores p LEFT JOIN horarios h ON p.id=h.id_professor
    GROUP BY p.id ORDER BY aulas DESC LIMIT 5
");
?>
<style>
.dash-card{border-radius:12px;padding:20px 24px;background:#fff;border:1px solid #e9ecef;
  box-shadow:0 2px 8px rgba(0,0,0,.06);display:flex;align-items:center;gap:18px}
.dash-icon{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;
  justify-content:center;font-size:24px;flex-shrink:0}
.dash-num{font-size:32px;font-weight:700;color:#111827;line-height:1}
.dash-lbl{font-size:13px;color:#6b7280;margin-top:4px}
.bw{height:7px;background:#e9ecef;border-radius:10px;overflow:hidden;margin-top:6px}
.bf{height:100%;border-radius:10px}
.turno-m{background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:5px;font-size:11px;font-weight:600}
.turno-t{background:#ffedd5;color:#9a3412;padding:2px 8px;border-radius:5px;font-size:11px;font-weight:600}
</style>

<div class="container-fluid py-3">

<!-- 3 CARDS -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="dash-card">
            <div class="dash-icon" style="background:#eef2ff">🏫</div>
            <div><div class="dash-num"><?= $totalTurmas ?></div><div class="dash-lbl">Turmas cadastradas</div></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dash-card">
            <div class="dash-icon" style="background:#f0fdf4">📅</div>
            <div><div class="dash-num"><?= $totalAulas ?></div><div class="dash-lbl">Aulas no sistema</div></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dash-card">
            <div class="dash-icon" style="background:#fff7ed">👨‍🏫</div>
            <div><div class="dash-num"><?= $totalProf ?></div><div class="dash-lbl">Professores activos</div></div>
        </div>
    </div>
</div>

<!-- TURMAS COM HORÁRIO INCOMPLETO + TOP TURMAS -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-bottom fw-semibold">
                ⚠️ Turmas com horário incompleto <small class="text-muted fw-normal">(menos de 20 aulas)</small>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Turma</th><th>Aulas</th><th>Progresso</th></tr></thead>
                    <tbody>
                    <?php while ($t = $turmasInc->fetch_assoc()): $pct = min(round(($t['aulas']/55)*100),100); ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($t['nome']) ?></td>
                            <td><?= $t['aulas'] ?>/55</td>
                            <td style="width:45%">
                                <div class="bw"><div class="bf" style="width:<?= $pct ?>%;background:<?= $pct>=60?'#1cc88a':($pct>=30?'#f6c23e':'#e74a3b') ?>"></div></div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-bottom fw-semibold">🏆 Turmas com mais aulas</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Turma</th><th>Turno</th><th class="text-center">Aulas</th></tr></thead>
                    <tbody>
                    <?php while ($t = $topTurmas->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($t['nome']) ?></td>
                            <td><?= $t['turno']==='manha'?"<span class='turno-m'>Manhã</span>":"<span class='turno-t'>Tarde</span>" ?></td>
                            <td class="text-center fw-bold"><?= $t['aulas'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- TOP PROFESSORES -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white border-bottom fw-semibold">👨‍🏫 Carga dos Professores (Top 5)</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Professor</th><th class="text-center">Aulas</th><th class="text-center">Máx.</th><th>Ocupação</th></tr></thead>
            <tbody>
            <?php while ($p = $topProfs->fetch_assoc()):
                $pct = $p['carga_maxima']>0 ? min(round(($p['aulas']/$p['carga_maxima'])*100),100) : 0;
                $cor = $pct>=90?'#dc3545':($pct>=70?'#f6c23e':'#1cc88a');
            ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($p['nome']) ?></td>
                    <td class="text-center"><?= $p['aulas'] ?></td>
                    <td class="text-center text-muted"><?= $p['carga_maxima'] ?></td>
                    <td><div style="display:flex;align-items:center;gap:8px">
                        <div class="bw flex-grow-1"><div class="bf" style="width:<?= $pct ?>%;background:<?= $cor ?>"></div></div>
                        <small style="min-width:36px;color:<?= $cor ?>;font-weight:600"><?= $pct ?>%</small>
                    </div></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ATALHOS RÁPIDOS -->
<div class="card shadow-sm">
    <div class="card-header bg-white border-bottom fw-semibold">⚡ Acções Rápidas</div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-3">
            <button class="btn btn-primary" onclick="carregarPagina('turmas.php')">
                🏫 Gerir Turmas
            </button>
            <button class="btn btn-success" onclick="carregarPagina('horarios.php')">
                📅 Gerir Horários
            </button>
            <button class="btn btn-info text-white" onclick="carregarPagina('horario_professor.php')">
                👨‍🏫 Horário por Professor
            </button>
        </div>
    </div>
</div>

</div>