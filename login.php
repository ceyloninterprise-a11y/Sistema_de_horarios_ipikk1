<?php
session_start();
$erro = $_SESSION['login_erro'] ?? '';
unset($_SESSION['login_erro']);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — IPIKK Sistema de Horários</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

:root {
  --azul:     #0057a8;
  --azul-esc: #003b75;
  --azul-deep:#001f45;
  --amarelo:  #f5c800;
  --amarelo2: #e6b800;
  --branco:   #ffffff;
  --cinza-bg: #f0f4f9;
  --cinza-bd: #dce3ed;
  --texto:    #1a2940;
  --muted:    #6b7a99;
}

html, body {
  height: 100%;
  font-family: 'Inter', system-ui, sans-serif;
}

body {
  min-height: 100vh;
  display: flex;
  background: var(--cinza-bg);
}

/* ══════════════════════════════════════
   PAINEL ESQUERDO — identidade visual
══════════════════════════════════════ */
.side {
  display: none;
  flex: 1;
  position: relative;
  background: var(--azul-deep);
  overflow: hidden;
  flex-direction: column;
  justify-content: space-between;
  padding: 48px 44px;
}

@media (min-width: 860px) { .side { display: flex; } }

/* grade decorativa */
.side::before {
  content: '';
  position: absolute; inset: 0;
  background-image:
    linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
  background-size: 44px 44px;
}

/* brilho dourado no canto */
.side::after {
  content: '';
  position: absolute;
  width: 320px; height: 320px;
  background: radial-gradient(circle, rgba(245,200,0,.18) 0%, transparent 70%);
  bottom: -60px; right: -60px;
  pointer-events: none;
}

/* brilho azul no topo */
.side-glow {
  position: absolute;
  width: 260px; height: 260px;
  background: radial-gradient(circle, rgba(0,120,220,.25) 0%, transparent 70%);
  top: -40px; left: -40px;
  pointer-events: none;
}

/* topo do painel */
.side-top {
  position: relative; z-index: 2;
  display: flex; align-items: center; gap: 14px;
}
.side-logo-wrap {
  width: 56px; height: 56px; flex-shrink: 0;
  background: rgba(255,255,255,.08);
  border: 1.5px solid rgba(255,255,255,.18);
  border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  padding: 4px;
  box-shadow: 0 4px 16px rgba(0,0,0,.3);
}
.side-logo-wrap img { width: 100%; height: 100%; object-fit: contain; border-radius: 8px; }
.side-top-text .sigla {
  font-size: 13px; font-weight: 800; letter-spacing: 2px;
  color: var(--amarelo); text-transform: uppercase;
}
.side-top-text .nome-inst {
  font-size: 10.5px; color: rgba(255,255,255,.55);
  line-height: 1.5; margin-top: 2px; max-width: 200px;
}

/* meio do painel */
.side-mid {
  position: relative; z-index: 2; flex: 1;
  display: flex; flex-direction: column;
  justify-content: center;
}
.side-titulo {
  font-size: 30px; font-weight: 800; color: #fff;
  line-height: 1.22; margin-bottom: 14px;
}
.side-titulo span { color: var(--amarelo); }
.side-desc {
  font-size: 13px; color: rgba(255,255,255,.5);
  line-height: 1.7; max-width: 300px;
}

/* chips */
.side-chips {
  display: flex; flex-wrap: wrap; gap: 8px; margin-top: 28px;
}
.side-chip {
  display: inline-flex; align-items: center; gap: 6px;
  background: rgba(255,255,255,.07);
  border: 1px solid rgba(255,255,255,.12);
  color: rgba(255,255,255,.7);
  font-size: 11px; font-weight: 500;
  padding: 5px 12px; border-radius: 20px;
}
.side-chip i { color: var(--amarelo); font-size: 10px; }

/* rodapé painel */
.side-bottom {
  position: relative; z-index: 2;
  font-size: 10.5px; color: rgba(255,255,255,.3);
}
.side-bottom strong { color: rgba(255,255,255,.5); }

/* separador dourado */
.side-sep {
  width: 48px; height: 3px;
  background: linear-gradient(90deg, var(--amarelo), transparent);
  border-radius: 2px; margin-bottom: 20px; margin-top: 28px;
}

/* ══════════════════════════════════════
   PAINEL DIREITO — formulário
══════════════════════════════════════ */
.form-side {
  width: 100%; max-width: 480px;
  display: flex; flex-direction: column;
  justify-content: center;
  background: #fff;
  padding: 48px 44px;
  box-shadow: -4px 0 40px rgba(0,0,0,.06);
  position: relative;
  overflow-y: auto;
}

@media (max-width: 859px) {
  body {
    background: var(--azul-deep);
    align-items: center; justify-content: center;
    padding: 20px;
  }
  .form-side {
    max-width: 440px; width: 100%;
    border-radius: 20px;
    box-shadow: 0 32px 80px rgba(0,0,0,.5);
    padding: 36px 32px;
  }
}

@media (max-width: 440px) {
  .form-side { padding: 28px 20px; border-radius: 16px; }
}

/* ── logo no formulário (mobile e desktop) ── */
.form-logo-area {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 32px;
}

.form-logo-circle {
  width: 100px; height: 100px;
  border-radius: 50%;
  background: var(--cinza-bg);
  border: 3px solid var(--cinza-bd);
  display: flex; align-items: center; justify-content: center;
  padding: 8px;
  box-shadow:
    0 0 0 6px rgba(0,87,168,.06),
    0 8px 24px rgba(0,0,0,.1);
  margin-bottom: 16px;
  position: relative;
}

/* anel dourado animado */
.form-logo-circle::after {
  content: '';
  position: absolute; inset: -6px;
  border-radius: 50%;
  border: 2px solid transparent;
  border-top-color: var(--amarelo);
  border-right-color: var(--amarelo);
  animation: spin 6s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

.form-logo-circle img {
  width: 100%; height: 100%;
  object-fit: contain;
  border-radius: 50%;
}

.form-inst-nome {
  font-size: 13px; font-weight: 700; color: var(--azul);
  text-align: center; line-height: 1.4;
}
.form-inst-nr {
  font-size: 11px; color: var(--muted);
  text-align: center; margin-top: 2px;
}

/* divisor */
.form-divider {
  display: flex; align-items: center; gap: 12px;
  margin-bottom: 22px;
}
.form-divider::before, .form-divider::after {
  content: ''; flex: 1; height: 1px; background: var(--cinza-bd);
}
.form-divider span {
  font-size: 11px; font-weight: 600; color: var(--muted);
  text-transform: uppercase; letter-spacing: 1px; white-space: nowrap;
}

/* ── campo ── */
.field { margin-bottom: 16px; }
.field label {
  display: block; font-size: 11px; font-weight: 700;
  color: var(--texto); margin-bottom: 6px;
  letter-spacing: .5px; text-transform: uppercase;
}
.input-wrap { position: relative; }
.input-ico {
  position: absolute; left: 14px; top: 50%;
  transform: translateY(-50%);
  color: var(--muted); font-size: 14px; pointer-events: none;
}
.input-wrap input {
  width: 100%; padding: 12px 14px 12px 42px;
  border: 1.5px solid var(--cinza-bd);
  border-radius: 10px;
  font-size: 14px; font-family: 'Inter', sans-serif;
  color: var(--texto); background: var(--cinza-bg);
  outline: none; transition: all .2s;
}
.input-wrap input::placeholder { color: #b0bbc9; font-size: 13px; }
.input-wrap input:focus {
  border-color: var(--azul);
  background: #fff;
  box-shadow: 0 0 0 3px rgba(0,87,168,.1);
}

/* ── botão ── */
.btn-entrar {
  width: 100%; padding: 13px;
  background: linear-gradient(135deg, var(--azul-esc), var(--azul));
  color: #fff; border: none; border-radius: 10px;
  font-size: 14px; font-weight: 700; font-family: 'Inter', sans-serif;
  cursor: pointer; letter-spacing: .4px;
  transition: all .25s;
  box-shadow: 0 4px 16px rgba(0,87,168,.35);
  display: flex; align-items: center; justify-content: center; gap: 8px;
  margin-top: 6px;
}
.btn-entrar:hover {
  background: linear-gradient(135deg, var(--azul-deep), var(--azul-esc));
  box-shadow: 0 6px 22px rgba(0,87,168,.45);
  transform: translateY(-1px);
}
.btn-entrar:active { transform: scale(.98); }

/* ── erro ── */
.erro-box {
  background: #fff5f5; border: 1.5px solid #fca5a5;
  color: #c0392b; border-radius: 10px;
  padding: 11px 14px; font-size: 13px;
  display: flex; align-items: center; gap: 10px;
  margin-bottom: 16px;
}

/* ── link voltar ── */
.back-link {
  display: flex; align-items: center; justify-content: center;
  gap: 6px; margin-top: 18px;
  font-size: 12.5px; color: var(--muted);
  text-decoration: none; transition: color .2s;
}
.back-link:hover { color: var(--azul); }

/* ── rodapé formulário ── */
.form-foot {
  margin-top: 22px; padding-top: 18px;
  border-top: 1px solid var(--cinza-bd);
  text-align: center; font-size: 11px; color: var(--muted);
}
.form-foot strong { color: var(--azul); }

/* entrada suave */
.form-side { animation: fadeUp .45s cubic-bezier(.22,.61,.36,1) both; }
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(24px); }
  to   { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>

<!-- ════════════ PAINEL ESQUERDO ════════════ -->
<div class="side">
  <div class="side-glow"></div>

  <!-- topo -->
  <div class="side-top">
    <div class="side-logo-wrap">
      <img src="Fotos/LogoIPIKK.png" alt="Logo IPIKK">
    </div>
    <div class="side-top-text">
      <div class="sigla">IPIKK — NV</div>
      <div class="nome-inst">Instituto Politécnico Industrial<br>do Kilamba Kiaxi "Nova Vida"</div>
    </div>
  </div>

  <!-- centro -->
  <div class="side-mid">
    <h1 class="side-titulo">Sistema de<br>Gestão de<br><span>Horários</span></h1>
    <p class="side-desc">
      Plataforma integrada para coordenação e gestão académica de professores, turmas e horários lectivos.
    </p>
    <div class="side-sep"></div>
    <div class="side-chips">
      <span class="side-chip"><i class="fas fa-calendar-days"></i> Horários</span>
      <span class="side-chip"><i class="fas fa-users"></i> Turmas</span>
      <span class="side-chip"><i class="fas fa-chalkboard-user"></i> Professores</span>
      <span class="side-chip"><i class="fas fa-file-pdf"></i> Exportar PDF</span>
    </div>
  </div>

  <!-- rodapé -->
  <div class="side-bottom">
    <strong>IPIKK</strong> &copy; <?= date('Y') ?> &nbsp;&middot;&nbsp; Luanda, Angola &nbsp;&middot;&nbsp; Nº 8056
  </div>
</div>

<!-- ════════════ PAINEL DIREITO ════════════ -->
<div class="form-side">

  <!-- LOGO GRANDE -->
  <div class="form-logo-area">
    <div class="form-logo-circle">
      <img src="Fotos/LogoIPIKK.png" alt="Logo IPIKK">
    </div>
    <div class="form-inst-nome">Instituto Politécnico Industrial<br>do Kilamba Kiaxi "Nova Vida"</div>
    <div class="form-inst-nr">Nº 8056 &nbsp;·&nbsp; Luanda, Angola</div>
  </div>

  <!-- divisor -->
  <div class="form-divider"><span>Acesso ao Sistema</span></div>

  <!-- ERRO -->
  <?php if ($erro): ?>
  <div class="erro-box">
    <i class="fas fa-circle-exclamation"></i>
    <?= htmlspecialchars($erro) ?>
  </div>
  <?php endif; ?>

  <!-- FORMULÁRIO -->
  <form action="validar_login.php" method="POST" autocomplete="on">

    <div class="field">
      <label>Utilizador</label>
      <div class="input-wrap">
        <i class="fas fa-user input-ico"></i>
        <input
          type="text" name="nome"
          placeholder="Nome de utilizador"
          required autocomplete="username"
          value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
      </div>
    </div>

    <div class="field">
      <label>Palavra-passe</label>
      <div class="input-wrap">
        <i class="fas fa-lock input-ico"></i>
        <input
          type="password" name="senha"
          placeholder="Insira a sua senha"
          required autocomplete="current-password">
      </div>
    </div>

    <button type="submit" class="btn-entrar">
      <i class="fas fa-right-to-bracket"></i>
      Entrar no Sistema
    </button>

  </form>

  <a href="index.php" class="back-link">
    <i class="fas fa-arrow-left"></i> Voltar à página inicial
  </a>

  <div class="form-foot">
    <strong>IPIKK</strong> &copy; <?= date('Y') ?> &nbsp;&middot;&nbsp; @Engenheiro Januário
  </div>

</div>

</body>
</html>
