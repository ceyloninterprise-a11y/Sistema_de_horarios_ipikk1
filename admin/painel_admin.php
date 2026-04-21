<?php
session_start();
if ($_SESSION['tipo'] !== 'ADMIN') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Administrador — IPIKK</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700,800,900" rel="stylesheet">
    <link href="CSS/sb-admin-2.min.css" rel="stylesheet">
    <link href="CSS/admin_shared.css" rel="stylesheet">
    <style>
        /* ===== IPIKK COLORS OVERRIDE ===== */
        :root {
            --ipikk-azul: #003087;
            --ipikk-azul-escuro: #001f5c;
            --ipikk-dourado: #c8a000;
        }

        /* Sidebar gradient override to match IPIKK blue */
        .bg-gradient-primary {
            background: linear-gradient(180deg, #001f5c 10%, #003087 100%) !important;
        }

        /* Sidebar Brand */
        .sidebar-brand {
            flex-direction: column !important;
            padding: 20px 10px 16px !important;
            border-bottom: 2px solid rgba(200,160,0,0.3) !important;
        }

        .sidebar-brand-logo {
            width: 54px;
            height: 54px;
            background: white;
            border-radius: 12px;
            padding: 5px;
            object-fit: contain;
            margin-bottom: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        .sidebar-brand-text {
            font-size: 13px !important;
            font-weight: 700 !important;
            color: white !important;
            text-align: center;
        }

        .sidebar-brand-subtext {
            font-size: 10px;
            color: rgba(255,255,255,0.6);
            text-align: center;
            margin-top: 2px;
        }

        /* Nav links */
        .nav-link i {
            color: rgba(255,255,255,0.7) !important;
        }

        .nav-link:hover i, .nav-link:hover span {
            color: #f0c800 !important;
        }

        /* Sidebar divider */
        .sidebar-divider {
            border-top: 1px solid rgba(255,255,255,0.08) !important;
        }

        /* Sair button */
        .sidebar-logout {
            margin: 16px 12px;
            display: block;
            background: rgba(220,53,69,0.15);
            border: 1px solid rgba(220,53,69,0.4);
            color: #ff6b6b !important;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: all 0.2s;
        }

        .sidebar-logout:hover {
            background: rgba(220,53,69,0.3);
            color: white !important;
            transform: translateY(-1px);
        }

        .sidebar-logout i {
            margin-right: 6px;
        }

        /* Active nav */
        .nav-item.active .nav-link {
            font-weight: 700;
        }

        /* Topbar improvements */
        #topbarHeader {
            background: white;
            border-bottom: 2px solid #f0f4ff;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,48,135,0.06);
        }

        #topbarHeader .page-title {
            font-size: 20px;
            font-weight: 800;
            color: #001f5c;
        }

        #topbarHeader .user-badge {
            background: #f0f4ff;
            border: 1px solid rgba(0,48,135,0.15);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            color: #003087;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Welcome card */
        .welcome-card {
            background: linear-gradient(135deg, #001f5c, #003087);
            color: white;
            border-radius: 16px;
            padding: 28px 32px;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -60px;
            right: -40px;
        }

        .welcome-card h2 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .welcome-card p {
            opacity: 0.75;
            font-size: 14px;
            margin: 0;
        }

        .welcome-card .welcome-icon {
            font-size: 48px;
            opacity: 0.15;
            position: absolute;
            right: 24px;
            bottom: 10px;
        }

        .welcome-card .gold-badge {
            display: inline-block;
            background: rgba(200,160,0,0.2);
            border: 1px solid rgba(200,160,0,0.5);
            color: #f0c800;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 10px;
        }

        /* Quick action cards */
        .quick-action {
            background: white;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.25s;
            border: 1px solid rgba(0,48,135,0.08);
            box-shadow: 0 2px 12px rgba(0,48,135,0.06);
        }

        .quick-action:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0,48,135,0.15);
            border-color: rgba(0,48,135,0.2);
        }

        .quick-action .qa-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin: 0 auto 12px;
        }

        .quick-action h6 {
            font-size: 13px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        /* Footer */
        .sticky-footer {
            border-top: 2px solid rgba(0,48,135,0.08) !important;
        }

        /* ===== SIDEBAR FIXA — não se move ao fazer scroll ===== */
        .sidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            height: 100vh !important;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            width: 224px;
        }

        /* Scrollbar discreta dentro da sidebar */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }

        /* Content-wrapper compensar a largura da sidebar fixa */
        #content-wrapper {
            margin-left: 224px !important;
        }

        /* Topbar fixo no topo da área de conteúdo */
        #topbarHeader {
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* ===== WELCOME SECTION (card + atalhos rápidos) ===== */
        #welcomeSection {
            transition: opacity 0.3s ease, max-height 0.4s ease;
            overflow: hidden;
        }
    </style>
</head>
<body id="page-top">
<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Brand with logo -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
            <img src="../Fotos/LogoIPIKK.png" alt="IPIKK" class="sidebar-brand-logo">
            <div class="sidebar-brand-text">Administrador</div>
            <div class="sidebar-brand-subtext">IPIKK</div>
        </a>

        <hr class="sidebar-divider my-0">

        <li class="nav-item active">
            <a class="nav-link" href="#" onclick="carregarPagina('relatorios.php')">
                <i class="fas fa-fw fa-chart-bar"></i><span>Relatórios</span>
            </a>
        </li>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="carregarPagina('coordenacoes.php')">
                <i class="fas fa-fw fa-building"></i><span>Coordenações</span>
            </a>
        </li>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="carregarPagina('cursos.php')">
                <i class="fas fa-fw fa-graduation-cap"></i><span>Cursos</span>
            </a>
        </li>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="carregarPagina('disciplinas.php')">
                <i class="fas fa-fw fa-book"></i><span>Disciplinas</span>
            </a>
        </li>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="carregarPagina('cursos_disciplinas.php')">
                <i class="fas fa-fw fa-link"></i><span>Disciplinas por Curso</span>
            </a>
        </li>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="carregarPagina('classes_disciplinas.php')">
                <i class="fas fa-fw fa-graduation-cap"></i><span>Disciplinas por Classe</span>
            </a>
        </li>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="carregarPagina('professores.php')">
                <i class="fas fa-fw fa-chalkboard-teacher"></i><span>Professores</span>
            </a>
        </li>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="carregarPagina('professores_disciplinas.php')">
                <i class="fas fa-fw fa-user-tie"></i><span>Professor por Disciplina</span>
            </a>
        </li>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="carregarPagina('folga_professor.php')">
                <i class="fas fa-fw fa-umbrella-beach"></i><span>Folga do Professor</span>
            </a>
        </li>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="#" onclick="carregarPagina('usuarios.php')">
                <i class="fas fa-fw fa-users"></i><span>Utilizadores</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">

        <!-- Logout button -->
        <a href="../logout.php" class="sidebar-logout">
            <i class="fas fa-sign-out-alt"></i> Sair do Sistema
        </a>

        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>
    <!-- End Sidebar -->

    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Topbar -->
        <div id="topbarHeader">
            <div class="d-flex align-items-center gap-3">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle p-0">
                    <i class="fa fa-bars text-primary"></i>
                </button>
                <div class="page-title">Painel do Administrador</div>
            </div>
            <div class="user-badge">
                <i class="fas fa-user-shield"></i>
                <?= htmlspecialchars($_SESSION['nome'] ?? 'Administrador') ?>
            </div>
        </div>

        <!-- Main Content -->
        <div id="content" style="margin: 24px 28px;">

            <!-- Welcome Section — desaparece ao navegar -->
            <div id="welcomeSection">

                <!-- Welcome Card -->
                <div class="welcome-card">
                    <div class="gold-badge">✦ Painel de Controlo</div>
                    <h2>Bem-vindo, <?= htmlspecialchars($_SESSION['nome'] ?? 'Administrador') ?>!</h2>
                    <p>Gerencie todos os dados do sistema IPIKK a partir deste painel central.</p>
                    <i class="fas fa-cogs welcome-icon"></i>
                </div>

                <!-- Quick Actions -->
                <h6 class="text-muted fw-bold mb-3" style="font-size:12px;text-transform:uppercase;letter-spacing:1px;">
                    Acesso Rápido
                </h6>
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="quick-action" onclick="carregarPagina('relatorios.php')">
                            <div class="qa-icon" style="background:#e8f4fd;color:#1565c0;">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h6>Relatórios</h6>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="quick-action" onclick="carregarPagina('professores.php')">
                            <div class="qa-icon" style="background:#e8f5e9;color:#2e7d32;">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <h6>Professores</h6>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="quick-action" onclick="carregarPagina('cursos.php')">
                            <div class="qa-icon" style="background:#fff8e1;color:#f57f17;">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h6>Cursos</h6>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="quick-action" onclick="carregarPagina('usuarios.php')">
                            <div class="qa-icon" style="background:#f3e5f5;color:#6a1b9a;">
                                <i class="fas fa-users"></i>
                            </div>
                            <h6>Utilizadores</h6>
                        </div>
                    </div>
                </div>

            </div>
            <!-- Fim Welcome Section -->

            <!-- Toast container -->
            <div id="tc"></div>

            <!-- Confirmation Modal -->
            <div class="mov" id="mElim">
                <div class="mbox">
                    <h6 class="fw-bold mb-2">⚠️ Confirmar eliminação</h6>
                    <p id="mElimTxt" class="text-muted mb-3" style="font-size:13px"></p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-danger flex-grow-1" id="mElimOk">Sim, eliminar</button>
                        <button class="btn btn-secondary flex-grow-1" onclick="fecharModal('mElim')">Cancelar</button>
                    </div>
                </div>
            </div>

            <!-- Dynamic content area -->
            <div id="areaConteudo">
                <p class="text-muted">Selecione uma opção no menu lateral para começar.</p>
            </div>
        </div>

        <!-- Footer -->
        <footer class="sticky-footer bg-white mt-auto">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span style="font-size:12px;color:#9ca3af;">
                        <img src="../Fotos/LogoIPIKK.png" style="width:18px;height:18px;object-fit:contain;margin-right:6px;vertical-align:middle;">
                        IPIKK © <?= date('Y') ?> — Desenvolvido por @Engenheiro Januário
                    </span>
                </div>
            </div>
        </footer>

        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>
    </div>
</div>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
<script src="vendor/chart.js/Chart.min.js"></script>
<script src="js/admin_funcoes.js"></script>
<script>
/* ================================================================
   PAINEL ADMIN — Lógica de Boas-vindas + Sidebar Fixa
================================================================ */

/* 1) Garantir sidebar sempre fixa, mesmo após o sb-admin-2 */
(function fixSidebar() {
    var sidebar = document.getElementById('accordionSidebar');
    if (!sidebar) return;
    function aplicar() {
        sidebar.style.position = 'fixed';
        sidebar.style.top      = '0';
        sidebar.style.left     = '0';
        sidebar.style.height   = '100vh';
        sidebar.style.overflowY = 'auto';
        sidebar.style.zIndex   = '1000';
    }
    aplicar();
    // Reaplica após qualquer toggle do sb-admin-2
    document.addEventListener('click', function(e) {
        if (e.target.closest('#sidebarToggle') || e.target.closest('#sidebarToggleTop')) {
            setTimeout(aplicar, 50);
            setTimeout(aplicar, 300);
        }
    });
})();

/* 2) Welcome section: esconder ao navegar, mostrar ao voltar ao início */
(function welcomeLogic() {
    var ws = document.getElementById('welcomeSection');

    function esconderWelcome() {
        if (!ws || ws.dataset.hidden === '1') return;
        ws.dataset.hidden = '1';
        ws.style.transition = 'opacity 0.2s ease, max-height 0.35s ease, margin 0.35s ease, padding 0.35s ease';
        ws.style.overflow   = 'hidden';
        ws.style.maxHeight  = ws.scrollHeight + 'px';
        // Força reflow antes de animar
        ws.offsetHeight;
        ws.style.opacity    = '0';
        ws.style.maxHeight  = '0';
        ws.style.marginBottom = '0';
        ws.style.paddingTop  = '0';
        ws.style.paddingBottom = '0';
    }

    // Sobrescreve carregarPagina DEPOIS de admin_funcoes.js a ter definido
    var _orig = window.carregarPagina;
    window.carregarPagina = function(pagina) {
        esconderWelcome();
        if (typeof _orig === 'function') _orig(pagina);
    };
})();
</script>
</body>
</html>