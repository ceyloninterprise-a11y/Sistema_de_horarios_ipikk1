<?php /* index.php — Página Inicial IPIKK */ ?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>IPIKK — Sistema de Gestão de Horários</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
/* ═══════════════════════════════════════════
   TOKENS
═══════════════════════════════════════════ */
:root {
  --azul:      #0057a8;
  --azul-esc:  #003b75;
  --azul-deep: #001f45;
  --amarelo:   #f5c800;
  --amarelo2:  #e6b800;
  --bg:        #f0f4f9;
  --cinza:     #5a6580;
  --bd:        #dce3ed;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body { font-family: 'Inter', system-ui, sans-serif; background: var(--bg); color: #1a2940; overflow-x: hidden; }

/* ═══════════════════════════════════════════
   TOP BAR
═══════════════════════════════════════════ */
.topbar {
  background: var(--azul-deep);
  color: rgba(255,255,255,.65);
  font-size: 11.5px; text-align: center; padding: 7px 16px;
  border-bottom: 1px solid rgba(245,200,0,.25);
  letter-spacing: .3px;
}
.topbar strong { color: var(--amarelo); font-weight: 700; }

/* ═══════════════════════════════════════════
   NAVBAR
═══════════════════════════════════════════ */
.navbar-ipikk {
  background: rgba(0,31,69,.97) !important;
  backdrop-filter: blur(18px);
  border-bottom: 2px solid var(--amarelo2);
  padding: 0; transition: box-shadow .3s;
  position: sticky; top: 0; z-index: 1000;
}
.navbar-ipikk.scrolled { box-shadow: 0 4px 28px rgba(0,0,0,.35); }
.navbar-ipikk .container { min-height: 66px; }

/* brand */
.nbrand { display: flex; align-items: center; gap: 13px; text-decoration: none; }
.nbrand-logo {
  width: 46px; height: 46px; flex-shrink: 0;
  border-radius: 11px; overflow: hidden;
  border: 2px solid rgba(245,200,0,.35);
  box-shadow: 0 2px 10px rgba(0,0,0,.3);
}
.nbrand-logo img { width: 100%; height: 100%; object-fit: contain; display: block; }
.nbrand-txt .sigla { font-size: 15px; font-weight: 900; color: #fff; letter-spacing: .5px; line-height: 1.1; }
.nbrand-txt .sub   { font-size: 9.5px; color: rgba(255,255,255,.5); letter-spacing: .3px; }

/* links */
.navbar-ipikk .nav-link {
  color: rgba(255,255,255,.75) !important;
  font-size: 13.5px; font-weight: 500;
  padding: 8px 14px !important; border-radius: 8px;
  transition: all .18s;
}
.navbar-ipikk .nav-link:hover,
.navbar-ipikk .nav-link.ativo { color: var(--amarelo) !important; background: rgba(255,255,255,.06); }

/* dropdown */
.navbar-ipikk .dropdown-menu {
  background: #021e3f; border: 1px solid rgba(245,200,0,.2);
  border-radius: 12px; padding: 8px; min-width: 220px;
  box-shadow: 0 16px 40px rgba(0,0,0,.4);
}
.navbar-ipikk .dropdown-item {
  color: rgba(255,255,255,.75); font-size: 13px;
  padding: 10px 14px; border-radius: 8px;
  display: flex; align-items: center; gap: 10px; transition: all .15s;
}
.navbar-ipikk .dropdown-item:hover { background: rgba(245,200,0,.12); color: var(--amarelo); }
.navbar-ipikk .dropdown-item i { width: 16px; text-align: center; font-size: 12px; opacity: .7; }
.navbar-ipikk .dropdown-divider { border-color: rgba(255,255,255,.08); margin: 4px 8px; }

/* botão entrar */
.btn-entrar-nav {
  background: var(--amarelo); color: #1a2940 !important;
  font-weight: 700 !important; font-size: 13px !important;
  padding: 9px 22px !important; border-radius: 9px;
  transition: all .2s !important;
  box-shadow: 0 3px 12px rgba(245,200,0,.3);
}
.btn-entrar-nav:hover {
  background: #ffd700 !important; color: #000 !important;
  transform: translateY(-1px) !important;
  box-shadow: 0 5px 18px rgba(245,200,0,.45) !important;
}

.navbar-toggler {
  border: 1.5px solid rgba(255,255,255,.28) !important;
  border-radius: 8px !important; padding: 6px 10px !important;
}
.navbar-toggler-icon {
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,.9)' stroke-linecap='round' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
}

/* ═══════════════════════════════════════════
   HERO
═══════════════════════════════════════════ */
.hero {
  min-height: 100vh;
  background: linear-gradient(150deg, var(--azul-deep) 0%, var(--azul-esc) 45%, var(--azul) 100%);
  color: #fff; position: relative; overflow: hidden;
  display: flex; align-items: center;
  padding: 100px 0 80px;
}

/* grade de fundo */
.hero-grid {
  position: absolute; inset: 0; pointer-events: none;
  background-image:
    linear-gradient(rgba(255,255,255,.028) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.028) 1px, transparent 1px);
  background-size: 48px 48px;
}

/* brilhos decorativos */
.glow { position: absolute; border-radius: 50%; pointer-events: none; }
.glow-1 { width:700px;height:700px;background:radial-gradient(circle,rgba(245,200,0,.07) 0%,transparent 70%); top:-200px;right:-200px; }
.glow-2 { width:450px;height:450px;background:radial-gradient(circle,rgba(0,120,220,.12) 0%,transparent 70%); bottom:-100px;left:-80px; }
.glow-3 { width:220px;height:220px;background:rgba(255,255,255,.03); top:180px;left:5%; border-radius:50%; }

/* pill animado */
.hero-pill {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(245,200,0,.15);
  border: 1px solid rgba(245,200,0,.4);
  color: var(--amarelo); font-size: 11px; font-weight: 700;
  padding: 6px 16px; border-radius: 30px;
  text-transform: uppercase; letter-spacing: 1px;
  margin-bottom: 22px;
}
.pill-dot {
  width: 6px; height: 6px; background: var(--amarelo); border-radius: 50%;
  animation: pulseDot 1.6s ease-in-out infinite;
}
@keyframes pulseDot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.3;transform:scale(.7)} }

/* título */
.hero-titulo {
  font-size: clamp(32px, 5.5vw, 56px);
  font-weight: 900; line-height: 1.08;
  letter-spacing: -1.5px; margin-bottom: 20px;
}
.hero-titulo .gold { color: var(--amarelo); }

.hero-desc {
  font-size: 16px; opacity: .78; line-height: 1.8;
  max-width: 460px; margin-bottom: 36px;
}

/* botões */
.btn-prim {
  display: inline-flex; align-items: center; gap: 9px;
  background: var(--amarelo); color: #1a2940;
  font-weight: 800; font-size: 14.5px;
  padding: 15px 34px; border-radius: 12px;
  text-decoration: none; border: none;
  box-shadow: 0 6px 24px rgba(245,200,0,.4);
  transition: all .25s;
}
.btn-prim:hover { background: #ffd700; color: #000; transform: translateY(-3px); box-shadow: 0 12px 36px rgba(245,200,0,.55); }

.btn-sec {
  display: inline-flex; align-items: center; gap: 9px;
  background: transparent; color: #fff;
  font-weight: 600; font-size: 14.5px;
  padding: 15px 28px; border-radius: 12px;
  text-decoration: none; border: 1.5px solid rgba(255,255,255,.32);
  transition: all .25s;
}
.btn-sec:hover { background: rgba(255,255,255,.1); color: #fff; border-color: rgba(255,255,255,.65); }

/* barra de stats */
.stats-bar {
  margin-top: 44px;
  background: rgba(255,255,255,.07);
  border: 1px solid rgba(255,255,255,.12);
  border-radius: 14px; padding: 16px 20px;
  display: flex; flex-wrap: wrap; gap: 4px; align-items: stretch;
}
.hstat { flex: 1; text-align: center; min-width: 56px; }
.hval  { font-size: 22px; font-weight: 900; color: var(--amarelo); line-height: 1; }
.hlbl  { font-size: 9.5px; opacity: .6; text-transform: uppercase; letter-spacing: .8px; margin-top: 3px; }
.hsep  { width: 1px; background: rgba(255,255,255,.14); align-self: stretch; margin: 0 4px; }

/* ── visual direito: logo + cards flutuantes ── */
.hero-vis { position: relative; display: flex; align-items: center; justify-content: center; }

.logo-orbit {
  width: 290px; height: 290px; border-radius: 50%;
  background: rgba(255,255,255,.06);
  border: 1.5px solid rgba(255,255,255,.14);
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 0 90px rgba(245,200,0,.1);
  position: relative; z-index: 1;
  animation: floatLogo 5s ease-in-out infinite;
}
/* anel dourado giratório */
.logo-orbit::before {
  content: '';
  position: absolute; inset: -14px; border-radius: 50%;
  border: 1.5px solid transparent;
  border-top-color: rgba(245,200,0,.5);
  border-right-color: rgba(245,200,0,.3);
  animation: orbitSpin 12s linear infinite;
}
/* anel secundário */
.logo-orbit::after {
  content: '';
  position: absolute; inset: -28px; border-radius: 50%;
  border: 1px dashed rgba(255,255,255,.1);
  animation: orbitSpin 20s linear infinite reverse;
}
.logo-orbit img { width: 185px; height: 185px; object-fit: contain; filter: drop-shadow(0 4px 24px rgba(0,0,0,.4)); }

@keyframes floatLogo { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-16px)} }
@keyframes orbitSpin { from{transform:rotate(0)} to{transform:rotate(360deg)} }

/* cards flutuantes */
.fcard {
  position: absolute;
  background: rgba(255,255,255,.13);
  backdrop-filter: blur(14px);
  border: 1px solid rgba(255,255,255,.22);
  border-radius: 12px; padding: 10px 16px;
  font-size: 12px; font-weight: 600; color: #fff;
  display: flex; align-items: center; gap: 8px;
  white-space: nowrap; z-index: 2;
}
.fcard i { color: var(--amarelo); font-size: 13px; }
.fcard-1 { top: 14px;  right: -18px; animation: floatLogo 4s ease-in-out infinite .4s; }
.fcard-2 { bottom: 44px; left: -24px; animation: floatLogo 4s ease-in-out infinite 1.4s; }
.fcard-3 { top: 48%; right: -30px; transform: translateY(-50%); animation: floatLogo 4s ease-in-out infinite 2.4s; }

.hero-caption { margin-top: 18px; font-size: 11.5px; opacity: .45; letter-spacing: .3px; text-align: center; }

/* ═══════════════════════════════════════════
   SEÇÕES COMUNS
═══════════════════════════════════════════ */
.sec { padding: 90px 0; }
.sec-alt  { background: linear-gradient(135deg, #eef2fb, #e5edf8); }
.sec-dark { background: linear-gradient(145deg, var(--azul-deep), var(--azul-esc)); color: #fff; }

/* label de seção */
.sec-label {
  display: inline-flex; align-items: center; gap: 7px;
  background: rgba(0,87,168,.1); color: var(--azul);
  font-size: 10.5px; font-weight: 700; padding: 4px 14px;
  border-radius: 20px; text-transform: uppercase; letter-spacing: 1.2px;
  margin-bottom: 12px;
}
.sec-dark .sec-label { background: rgba(245,200,0,.15); color: var(--amarelo); border: 1px solid rgba(245,200,0,.3); }

.sec-titulo { font-size: clamp(24px,4vw,36px); font-weight: 800; color: var(--azul); letter-spacing: -.5px; margin-bottom: 12px; }
.sec-dark .sec-titulo { color: #fff; }
.sec-sub { font-size: 15.5px; color: var(--cinza); max-width: 520px; margin: 0 auto 52px; line-height: 1.75; }
.sec-dark .sec-sub { color: rgba(255,255,255,.65); }

/* ═══════════════════════════════════════════
   MÓDULOS
═══════════════════════════════════════════ */
.mcard {
  background: #fff; border-radius: 18px;
  padding: 30px 24px; height: 100%;
  border: 1px solid rgba(0,87,168,.07);
  box-shadow: 0 4px 18px rgba(0,87,168,.06);
  transition: all .28s; position: relative; overflow: hidden;
}
.mcard::after {
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
  background: linear-gradient(90deg, var(--azul), var(--azul-esc));
  transform: scaleX(0); transform-origin: left; transition: transform .28s;
}
.mcard:hover { transform: translateY(-8px); box-shadow: 0 20px 50px rgba(0,87,168,.13); }
.mcard:hover::after { transform: scaleX(1); }

.mico {
  width: 56px; height: 56px; border-radius: 14px;
  display: flex; align-items: center; justify-content: center;
  font-size: 22px; margin-bottom: 16px;
}
.mcard h5 { font-size: 16px; font-weight: 700; color: #0f1b2d; margin-bottom: 9px; }
.mcard p  { font-size: 13.5px; color: var(--cinza); line-height: 1.65; margin: 0; }

.mtag {
  display: inline-block; margin-top: 14px;
  font-size: 10px; font-weight: 700; padding: 3px 11px;
  border-radius: 20px; text-transform: uppercase; letter-spacing: .5px;
}

/* ═══════════════════════════════════════════
   PERFIS
═══════════════════════════════════════════ */
.pcard {
  background: #fff; border-radius: 20px;
  border: 2px solid var(--bd); padding: 36px 28px;
  text-align: center; height: 100%;
  box-shadow: 0 4px 18px rgba(0,87,168,.06);
  transition: all .28s;
}
.pcard:hover { border-color: var(--azul); transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,87,168,.13); }

.pcard-ava {
  width: 86px; height: 86px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 34px; margin: 0 auto 20px;
  position: relative;
}
.pcard-ava::after {
  content: ''; position: absolute; inset: -4px; border-radius: 50%;
  border: 2px dashed rgba(0,87,168,.2);
}

.pcard h5  { font-size: 18px; font-weight: 800; margin-bottom: 5px; }
.pcard-sub { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; opacity: .55; margin-bottom: 20px; }

.plist { list-style: none; padding: 0; text-align: left; }
.plist li {
  font-size: 13.5px; color: var(--cinza); padding: 9px 0;
  border-bottom: 1px solid #f0f3f8;
  display: flex; align-items: center; gap: 10px;
}
.plist li:last-child { border: none; }
.plist li i { color: var(--azul); font-size: 11px; width: 14px; flex-shrink: 0; }

/* ═══════════════════════════════════════════
   PROCESSO
═══════════════════════════════════════════ */
.step-card {
  display: flex; align-items: flex-start; gap: 20px;
  background: rgba(255,255,255,.07);
  border: 1px solid rgba(255,255,255,.11);
  border-radius: 16px; padding: 24px 22px;
  margin-bottom: 16px; transition: all .22s;
}
.step-card:hover { background: rgba(255,255,255,.12); transform: translateX(6px); }

.step-num {
  width: 54px; height: 54px; flex-shrink: 0;
  border-radius: 14px; background: var(--amarelo); color: #1a2940;
  display: flex; align-items: center; justify-content: center;
  font-size: 22px; font-weight: 900;
}
.step-card h6 { font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 6px; }
.step-card p  { font-size: 13.5px; color: rgba(255,255,255,.65); margin: 0; line-height: 1.65; }

/* painel de fluxo */
.flow-panel {
  background: rgba(255,255,255,.05);
  border: 1px solid rgba(255,255,255,.1);
  border-radius: 20px; padding: 24px; height: 100%;
}
.flow-item {
  display: flex; align-items: center; gap: 16px;
  padding: 14px 0; border-bottom: 1px solid rgba(255,255,255,.06);
}
.flow-item:last-child { border: none; }
.flow-ico {
  width: 44px; height: 44px; flex-shrink: 0;
  border-radius: 12px; background: rgba(245,200,0,.18);
  display: flex; align-items: center; justify-content: center;
  font-size: 17px; color: var(--amarelo);
}
.flow-item h6 { font-size: 13.5px; font-weight: 700; color: #fff; margin: 0 0 2px; }
.flow-item p  { font-size: 11.5px; color: rgba(255,255,255,.55); margin: 0; }

/* ═══════════════════════════════════════════
   FAQ
═══════════════════════════════════════════ */
.faqitem {
  background: #fff; border-radius: 13px;
  border: 1px solid var(--bd);
  margin-bottom: 10px; overflow: hidden;
  transition: box-shadow .2s;
}
.faqitem:hover { box-shadow: 0 4px 16px rgba(0,87,168,.09); }

.faq-q {
  padding: 18px 22px;
  display: flex; align-items: center; justify-content: space-between;
  cursor: pointer; font-weight: 600; font-size: 14.5px; color: #0f1b2d;
  user-select: none; gap: 12px;
}
.faq-q i { color: var(--azul); flex-shrink: 0; transition: transform .25s; }
.faqitem.open .faq-q i { transform: rotate(180deg); }

.faq-a {
  max-height: 0; overflow: hidden;
  transition: max-height .35s ease, padding .25s ease;
  font-size: 14px; color: var(--cinza); line-height: 1.75;
}
.faqitem.open .faq-a { max-height: 220px; padding: 0 22px 18px; }

/* ═══════════════════════════════════════════
   TECH PILLS
═══════════════════════════════════════════ */
.tpill {
  display: inline-flex; align-items: center; gap: 8px;
  background: #fff; border: 1px solid var(--bd);
  border-radius: 11px; padding: 11px 18px;
  font-size: 13.5px; font-weight: 600; color: var(--azul);
  margin: 5px; box-shadow: 0 2px 8px rgba(0,87,168,.06);
  transition: all .2s;
}
.tpill:hover { background: #e8f0fc; transform: translateY(-3px); box-shadow: 0 6px 18px rgba(0,87,168,.12); }

/* ═══════════════════════════════════════════
   CTA
═══════════════════════════════════════════ */
.cta-sec {
  background: linear-gradient(145deg, var(--azul-deep), var(--azul-esc) 55%, var(--azul));
  padding: 100px 0; color: #fff; position: relative; overflow: hidden;
}
.cta-sec .glow-1 { opacity: .6; }

.cta-logo-wrap {
  width: 100px; height: 100px;
  border-radius: 50%;
  background: rgba(255,255,255,.1);
  border: 2px solid rgba(245,200,0,.4);
  display: flex; align-items: center; justify-content: center;
  padding: 10px; margin: 0 auto 28px;
  box-shadow: 0 0 40px rgba(245,200,0,.15);
  position: relative;
}
.cta-logo-wrap::after {
  content: ''; position: absolute; inset: -8px; border-radius: 50%;
  border: 1.5px dashed rgba(245,200,0,.3);
  animation: orbitSpin 10s linear infinite;
}
.cta-logo-wrap img { width: 100%; height: 100%; object-fit: contain; border-radius: 50%; }

/* ═══════════════════════════════════════════
   FOOTER
═══════════════════════════════════════════ */
.footer {
  background: #030d1e; color: rgba(255,255,255,.6);
  padding: 64px 0 0; border-top: 3px solid var(--amarelo2);
}

.footer-brand { display: flex; align-items: center; gap: 13px; margin-bottom: 14px; }
.footer-brand-logo {
  width: 50px; height: 50px; border-radius: 11px;
  border: 1.5px solid rgba(245,200,0,.3); overflow: hidden;
}
.footer-brand-logo img { width: 100%; height: 100%; object-fit: contain; display: block; }
.footer-brand-nome { font-size: 18px; font-weight: 800; color: #fff; line-height: 1.1; }
.footer-brand-sub  { font-size: 9.5px; color: rgba(255,255,255,.4); }

.footer h6 {
  color: #fff; font-size: 11px; font-weight: 700;
  text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 16px;
}
.flinks { list-style: none; padding: 0; margin: 0; }
.flinks li { margin-bottom: 9px; }
.flinks a {
  color: rgba(255,255,255,.55); text-decoration: none;
  font-size: 13px; transition: color .18s;
  display: flex; align-items: center; gap: 7px;
}
.flinks a i { font-size: 10px; opacity: .7; }
.flinks a:hover { color: var(--amarelo); }

.footer-bot {
  border-top: 1px solid rgba(255,255,255,.06);
  padding: 18px 0; margin-top: 48px;
  font-size: 11.5px; color: rgba(255,255,255,.35);
}
.footer-bot strong { color: rgba(255,255,255,.55); }

/* ═══════════════════════════════════════════
   ANIMAÇÕES DE ENTRADA
═══════════════════════════════════════════ */
.rv  { opacity:0; transform:translateY(28px);  transition: opacity .65s ease, transform .65s ease; }
.rl  { opacity:0; transform:translateX(-28px); transition: opacity .65s ease, transform .65s ease; }
.rr  { opacity:0; transform:translateX(28px);  transition: opacity .65s ease, transform .65s ease; }
.rv.vis,.rl.vis,.rr.vis { opacity:1; transform:none; }
.d1{transition-delay:.1s}.d2{transition-delay:.2s}.d3{transition-delay:.3s}.d4{transition-delay:.4s}
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <strong>IPIKK — NV</strong> &nbsp;·&nbsp;
  Instituto Politécnico Industrial do Kilamba Kiaxi "Nova Vida" &nbsp;·&nbsp; Nº 8056 &nbsp;·&nbsp; Luanda, Angola
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-ipikk" id="mainNav">
  <div class="container">

    <a class="nbrand" href="#">
      <div class="nbrand-logo"><img src="Fotos/LogoIPIKK.png" alt="IPIKK"></div>
      <div class="nbrand-txt">
        <div class="sigla">IPIKK</div>
        <div class="sub">Sistema de Horários</div>
      </div>
    </a>

    <button class="navbar-toggler ms-auto me-2" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item"><a class="nav-link ativo" href="#inicio"><i class="fas fa-house me-1" style="font-size:10px;opacity:.7"></i>Início</a></li>
        <li class="nav-item"><a class="nav-link" href="#modulos"><i class="fas fa-th-large me-1" style="font-size:10px;opacity:.7"></i>Módulos</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="fas fa-users me-1" style="font-size:10px;opacity:.7"></i>Perfis</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#perfis"><i class="fas fa-user-shield"></i>Administrador</a></li>
            <li><a class="dropdown-item" href="#perfis"><i class="fas fa-user-tie"></i>Coordenador</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#perfis"><i class="fas fa-scale-balanced"></i>Comparar Perfis</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="#processo"><i class="fas fa-diagram-project me-1" style="font-size:10px;opacity:.7"></i>Como Funciona</a></li>
        <li class="nav-item"><a class="nav-link" href="#faq"><i class="fas fa-circle-question me-1" style="font-size:10px;opacity:.7"></i>FAQ</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
        <a href="login.php" class="nav-link btn-entrar-nav">
          <i class="fas fa-right-to-bracket me-1"></i>Entrar
        </a>
      </div>
    </div>

  </div>
</nav>

<!-- ═══════════ HERO ═══════════ -->
<section class="hero" id="inicio">
  <div class="hero-grid"></div>
  <div class="glow glow-1"></div>
  <div class="glow glow-2"></div>
  <div class="glow glow-3"></div>

  <div class="container">
    <div class="row align-items-center gy-5">

      <!-- texto -->
      <div class="col-lg-6">
        <div class="hero-pill">
          <span class="pill-dot"></span>
          Sistema Académico Digital
        </div>
        <h1 class="hero-titulo">
          Gestão de<br>
          <span class="gold">Horários</span><br>
          sem Conflitos
        </h1>
        <p class="hero-desc">
          A plataforma oficial do <strong>IPIKK</strong> para criar, gerir e distribuir horários académicos de forma automatizada — eliminando conflitos de professores, turmas e disciplinas em segundos.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="login.php" class="btn-prim"><i class="fas fa-rocket"></i>Aceder ao Sistema</a>
          <a href="#modulos"  class="btn-sec"><i class="fas fa-compass"></i>Ver Módulos</a>
        </div>

        <div class="stats-bar">
          <div class="hstat"><div class="hval">2</div><div class="hlbl">Perfis</div></div>
          <div class="hsep"></div>
          <div class="hstat"><div class="hval">8+</div><div class="hlbl">Módulos</div></div>
          <div class="hsep"></div>
          <div class="hstat"><div class="hval">PDF</div><div class="hlbl">Exportação</div></div>
          <div class="hsep"></div>
          <div class="hstat"><div class="hval">0</div><div class="hlbl">Conflitos</div></div>
          <div class="hsep"></div>
          <div class="hstat"><div class="hval">24/7</div><div class="hlbl">Online</div></div>
        </div>
      </div>

      <!-- visual logo -->
      <div class="col-lg-6 text-center">
        <div class="hero-vis">
          <div class="position-relative" style="display:inline-block">
            <div class="logo-orbit">
              <img src="Fotos/LogoIPIKK.png" alt="IPIKK Logo">
            </div>
            <div class="fcard fcard-1"><i class="fas fa-calendar-check"></i>Gerar Horários!</div>
            <div class="fcard fcard-2"><i class="fas fa-shield-halved"></i>Sem conflitos</div>
            <div class="fcard fcard-3"><i class="fas fa-file-pdf"></i>Exportar PDF</div>
          </div>
          <p class="hero-caption">Instituto Politécnico Industrial do Kilamba Kiaxi "Nova Vida"</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════ MÓDULOS ═══════════ -->
<section class="sec" id="modulos">
  <div class="container">
    <div class="text-center">
      <div class="sec-label"><i class="fas fa-th-large"></i>Módulos do Sistema</div>
      <h2 class="sec-titulo">Tudo o que o sistema oferece</h2>
      <p class="sec-sub">Cada módulo foi desenvolvido para cobrir uma necessidade real da gestão académica do IPIKK.</p>
    </div>

    <div class="row g-4">

      <div class="col-md-6 col-lg-4 rv d1">
        <div class="mcard">
          <div class="mico" style="background:#e8f4fd"><i class="fas fa-chart-bar" style="color:#1565c0"></i></div>
          <h5>Relatórios e Dashboard</h5>
          <p>Estatísticas em tempo real: professores, disciplinas, turmas, cursos e coordenações, com gráficos interactivos.</p>
          <span class="mtag" style="background:#e8f4fd;color:#1565c0">Admin</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 rv d2">
        <div class="mcard">
          <div class="mico" style="background:#e8f5e9"><i class="fas fa-chalkboard-user" style="color:#2e7d32"></i></div>
          <h5>Gestão de Professores</h5>
          <p>Cadastro completo com disciplinas associadas e registo de folgas, respeitados automaticamente na geração de horários.</p>
          <span class="mtag" style="background:#e8f5e9;color:#2e7d32">Admin</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 rv d3">
        <div class="mcard">
          <div class="mico" style="background:#fff8e1"><i class="fas fa-graduation-cap" style="color:#f57f17"></i></div>
          <h5>Cursos e Disciplinas</h5>
          <p>Registe todos os cursos, as disciplinas que os compõem e as associações entre disciplinas e professores qualificados.</p>
          <span class="mtag" style="background:#fff8e1;color:#f57f17">Admin</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 rv d1">
        <div class="mcard">
          <div class="mico" style="background:#f3e5f5"><i class="fas fa-building-columns" style="color:#7b1fa2"></i></div>
          <h5>Coordenações</h5>
          <p>Organize o IPIKK em coordenações departamentais, associando cada coordenação aos seus cursos e coordenadores.</p>
          <span class="mtag" style="background:#f3e5f5;color:#7b1fa2">Admin</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 rv d2">
        <div class="mcard">
          <div class="mico" style="background:#e8f0fc"><i class="fas fa-users" style="color:#003087"></i></div>
          <h5>Gestão de Turmas</h5>
          <p>Crie turmas por curso e ano lectivo, definindo turno, número de alunos e disciplinas de cada turma.</p>
          <span class="mtag" style="background:#e8f0fc;color:#003087">Coordenador</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 rv d3">
        <div class="mcard">
          <div class="mico" style="background:#fce4ec"><i class="fas fa-calendar-days" style="color:#c62828"></i></div>
          <h5>Geração de Horários</h5>
          <p>Geração automática de horários semanais sem conflitos, com visualização em grelha e ajustes manuais.</p>
          <span class="mtag" style="background:#fce4ec;color:#c62828">Coordenador</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 rv d1">
        <div class="mcard">
          <div class="mico" style="background:#e0f7fa"><i class="fas fa-user-clock" style="color:#00838f"></i></div>
          <h5>Horários por Professor</h5>
          <p>Consulte o horário semanal de cada professor — turmas, disciplinas e dias —, com exportação PDF individual.</p>
          <span class="mtag" style="background:#e0f7fa;color:#00838f">Coordenador</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 rv d2">
        <div class="mcard">
          <div class="mico" style="background:#fff3e0"><i class="fas fa-file-pdf" style="color:#e65100"></i></div>
          <h5>Exportação PDF</h5>
          <p>Exporte qualquer horário em PDF profissional com brasão institucional, pronto para imprimir e distribuir.</p>
          <span class="mtag" style="background:#fff3e0;color:#e65100">Admin + Coord.</span>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 rv d3">
        <div class="mcard">
          <div class="mico" style="background:#f1f8e9"><i class="fas fa-user-shield" style="color:#558b2f"></i></div>
          <h5>Gestão de Utilizadores</h5>
          <p>O administrador cria e gere contas de acesso, definindo o perfil (Admin ou Coordenador) de cada utilizador.</p>
          <span class="mtag" style="background:#f1f8e9;color:#558b2f">Admin</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════ PERFIS ═══════════ -->
<section class="sec sec-alt" id="perfis">
  <div class="container">
    <div class="text-center">
      <div class="sec-label"><i class="fas fa-users"></i>Perfis de Acesso</div>
      <h2 class="sec-titulo">Quem usa o sistema?</h2>
      <p class="sec-sub">Dois perfis distintos com permissões adaptadas às responsabilidades de cada utilizador.</p>
    </div>
    <div class="row g-4 justify-content-center">

      <div class="col-md-6 col-lg-5 rl">
        <div class="pcard">
          <div class="pcard-ava" style="background:#e8f0fc">
            <i class="fas fa-user-shield" style="color:#003087;font-size:32px"></i>
          </div>
          <h5 style="color:#003087">Administrador</h5>
          <p class="pcard-sub" style="color:#003087">Acesso Total ao Sistema</p>
          <ul class="plist">
            <li><i class="fas fa-check-circle"></i>Gerir professores e disciplinas</li>
            <li><i class="fas fa-check-circle"></i>Criar e gerir cursos e coordenações</li>
            <li><i class="fas fa-check-circle"></i>Associar professores a disciplinas</li>
            <li><i class="fas fa-check-circle"></i>Registar folgas de professores</li>
            <li><i class="fas fa-check-circle"></i>Criar e gerir contas de utilizadores</li>
            <li><i class="fas fa-check-circle"></i>Aceder a relatórios e estatísticas</li>
            <li><i class="fas fa-check-circle"></i>Exportar relatórios em PDF</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-5 rr">
        <div class="pcard">
          <div class="pcard-ava" style="background:#fff8e1">
            <i class="fas fa-user-tie" style="color:#e65100;font-size:32px"></i>
          </div>
          <h5 style="color:#c75000">Coordenador</h5>
          <p class="pcard-sub" style="color:#c75000">Gestão de Horários e Turmas</p>
          <ul class="plist">
            <li><i class="fas fa-check-circle"></i>Criar e gerir turmas da coordenação</li>
            <li><i class="fas fa-check-circle"></i>Gerar horários semanais automaticamente</li>
            <li><i class="fas fa-check-circle"></i>Verificar e ajustar horários gerados</li>
            <li><i class="fas fa-check-circle"></i>Consultar horários por professor</li>
            <li><i class="fas fa-check-circle"></i>Exportar horários em PDF profissional</li>
            <li><i class="fas fa-check-circle"></i>Gerir horários das suas turmas</li>
            <li><i class="fas fa-check-circle" style="opacity:.3"></i><span style="opacity:.4">Acesso limitado à sua coordenação</span></li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════ COMO FUNCIONA ═══════════ -->
<section class="sec sec-dark" id="processo">
  <div class="container">
    <div class="text-center">
      <div class="sec-label">Processo</div>
      <h2 class="sec-titulo">Como funciona na prática?</h2>
      <p class="sec-sub">Do cadastro inicial à exportação do horário, o fluxo é simples e rápido.</p>
    </div>
    <div class="row g-4 align-items-start">

      <div class="col-lg-7">
        <div class="step-card rl">
          <div class="step-num">1</div>
          <div>
            <h6>Configuração Inicial pelo Administrador</h6>
            <p>Regista todos os professores, disciplinas, cursos e coordenações. Associa professores às disciplinas e regista os seus dias de folga.</p>
          </div>
        </div>
        <div class="step-card rl d1">
          <div class="step-num">2</div>
          <div>
            <h6>Criação das Turmas pelo Coordenador</h6>
            <p>O coordenador cria as turmas da sua coordenação — curso, ano lectivo, turno e as disciplinas de cada turma.</p>
          </div>
        </div>
        <div class="step-card rl d2">
          <div class="step-num">3</div>
          <div>
            <h6>Geração Automática do Horário</h6>
            <p>Com um clique, o sistema distribui as aulas pelos dias da semana, verificando disponibilidade e evitando qualquer sobreposição.</p>
          </div>
        </div>
        <div class="step-card rl d3">
          <div class="step-num">4</div>
          <div>
            <h6>Revisão e Exportação em PDF</h6>
            <p>O coordenador revê o horário na grelha visual, faz ajustes se necessário e exporta o horário final em PDF institucional.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-5 rr">
        <div class="flow-panel">
          <p style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.5);margin-bottom:16px">Fluxo do Sistema</p>
          <div class="flow-item">
            <div class="flow-ico"><i class="fas fa-user-plus"></i></div>
            <div><h6>Registo de Professores</h6><p>Nome, disciplinas e folgas</p></div>
          </div>
          <div class="flow-item">
            <div class="flow-ico"><i class="fas fa-book"></i></div>
            <div><h6>Configuração de Disciplinas</h6><p>Cursos, coordenações, cargas</p></div>
          </div>
          <div class="flow-item">
            <div class="flow-ico"><i class="fas fa-users"></i></div>
            <div><h6>Criação de Turmas</h6><p>Turno, disciplinas e professores</p></div>
          </div>
          <div class="flow-item">
            <div class="flow-ico"><i class="fas fa-wand-magic-sparkles"></i></div>
            <div><h6>Geração Automática</h6><p>Horário sem conflitos em segundos</p></div>
          </div>
          <div class="flow-item">
            <div class="flow-ico"><i class="fas fa-file-pdf"></i></div>
            <div><h6>Exportação PDF</h6><p>Pronto para imprimir e distribuir</p></div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════ FAQ ═══════════ -->
<section class="sec" id="faq">
  <div class="container">
    <div class="text-center">
      <div class="sec-label"><i class="fas fa-circle-question"></i>Perguntas Frequentes</div>
      <h2 class="sec-titulo">Dúvidas sobre o sistema</h2>
      <p class="sec-sub">Respostas às questões mais comuns sobre o funcionamento do Sistema de Horários do IPIKK.</p>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <div class="faqitem rv">
          <div class="faq-q" onclick="toggleFaq(this)">O que é o Sistema de Horários do IPIKK? <i class="fas fa-chevron-down"></i></div>
          <div class="faq-a">Plataforma web desenvolvida exclusivamente para o IPIKK que automatiza a criação e gestão de horários académicos. Permite que administradores e coordenadores gerenciem professores, turmas, disciplinas e horários digitalmente, eliminando o trabalho manual em papel.</div>
        </div>

        <div class="faqitem rv d1">
          <div class="faq-q" onclick="toggleFaq(this)">Quem pode aceder ao sistema? <i class="fas fa-chevron-down"></i></div>
          <div class="faq-a">O sistema tem dois perfis: <strong>Administrador</strong> (acesso total) e <strong>Coordenador</strong> (gere turmas e horários da sua coordenação). As credenciais são criadas pelo administrador do sistema.</div>
        </div>

        <div class="faqitem rv d2">
          <div class="faq-q" onclick="toggleFaq(this)">Como o sistema evita conflitos de horários? <i class="fas fa-chevron-down"></i></div>
          <div class="faq-a">Durante a geração automática, o sistema verifica se um professor já está alocado naquele período, se tem folga registada naquele dia, e se a turma já tem aula naquele horário. Só são aceites alocações sem qualquer sobreposição.</div>
        </div>

        <div class="faqitem rv d1">
          <div class="faq-q" onclick="toggleFaq(this)">É possível exportar os horários para imprimir? <i class="fas fa-chevron-down"></i></div>
          <div class="faq-a">Sim. O sistema exporta qualquer horário — por turma ou por professor — em PDF de alta qualidade, com brasão institucional e área de assinaturas, pronto para impressão e distribuição nos placards ou entrega directa.</div>
        </div>

        <div class="faqitem rv d2">
          <div class="faq-q" onclick="toggleFaq(this)">É possível registar as folgas dos professores? <i class="fas fa-chevron-down"></i></div>
          <div class="faq-a">Sim. O administrador regista os dias de folga de cada professor. Esses dias são automaticamente bloqueados na geração de horários, garantindo que o professor não é alocado nesses dias.</div>
        </div>

        <div class="faqitem rv d1">
          <div class="faq-q" onclick="toggleFaq(this)">O sistema funciona em telemóvel e tablet? <i class="fas fa-chevron-down"></i></div>
          <div class="faq-a">Sim. O sistema foi desenvolvido com design responsivo (Bootstrap 5), funcionando correctamente em qualquer dispositivo desde que tenha acesso a um navegador web e à rede onde o sistema está instalado.</div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- ═══════════ TECNOLOGIAS ═══════════ -->
<section class="sec sec-alt">
  <div class="container text-center">
    <div class="sec-label"><i class="fas fa-code"></i>Stack Tecnológico</div>
    <h2 class="sec-titulo">Construído com tecnologia sólida</h2>
    <p class="sec-sub">Tecnologias estáveis e amplamente suportadas, garantindo fiabilidade e facilidade de manutenção.</p>
    <div class="d-flex flex-wrap justify-content-center mt-2">
      <span class="tpill rv">    <i class="fab fa-php"       style="color:#7c4dff"></i>PHP 8</span>
      <span class="tpill rv d1"> <i class="fas fa-database"  style="color:#f57f17"></i>MySQL</span>
      <span class="tpill rv d2"> <i class="fab fa-js"        style="color:#e6b800"></i>JavaScript</span>
      <span class="tpill rv d3"> <i class="fab fa-bootstrap" style="color:#7952b3"></i>Bootstrap 5</span>
      <span class="tpill rv">    <i class="fas fa-arrows-rotate" style="color:#0288d1"></i>AJAX / jQuery</span>
      <span class="tpill rv d1"> <i class="fas fa-chart-pie" style="color:#e53935"></i>Chart.js</span>
      <span class="tpill rv d2"> <i class="fas fa-file-pdf"  style="color:#e53935"></i>FPDF / Dompdf</span>
      <span class="tpill rv d3"> <i class="fas fa-lock"      style="color:#43a047"></i>Sessions PHP</span>
    </div>
  </div>
</section>

<!-- ═══════════ CTA ═══════════ -->
<section class="cta-sec">
  <div class="glow glow-1" style="opacity:.5"></div>
  <div class="glow glow-2" style="opacity:.6"></div>
  <div class="container text-center" style="position:relative;z-index:1">
    <div class="cta-logo-wrap">
      <img src="Fotos/LogoIPIKK.png" alt="IPIKK Logo">
    </div>
    <h2 style="font-size:clamp(26px,5vw,42px);font-weight:900;margin-bottom:14px;letter-spacing:-.5px">Pronto para começar?</h2>
    <p style="opacity:.75;font-size:16.5px;max-width:440px;margin:0 auto 38px;line-height:1.75">
      Aceda ao Sistema de Horários do IPIKK e experiencie a gestão académica digital — eficiente e sem conflitos.
    </p>
    <a href="login.php" class="btn-prim" style="font-size:15px;padding:16px 44px">
      <i class="fas fa-right-to-bracket"></i>Entrar no Sistema
    </a>
  </div>
</section>

<!-- ═══════════ FOOTER ═══════════ -->
<footer class="footer">
  <div class="container">
    <div class="row g-5">

      <div class="col-lg-4 col-md-6">
        <div class="footer-brand">
          <div class="footer-brand-logo"><img src="Fotos/LogoIPIKK.png" alt="IPIKK"></div>
          <div>
            <div class="footer-brand-nome">IPIKK</div>
            <div class="footer-brand-sub">Sistema de Horários</div>
          </div>
        </div>
        <p style="font-size:13px;line-height:1.75;max-width:280px">
          Plataforma digital do Instituto Politécnico Industrial do Kilamba Kiaxi para gestão automatizada de horários académicos sem conflitos.
        </p>
        <div style="margin-top:16px">
          <span style="font-size:10px;color:rgba(255,255,255,.35);text-transform:uppercase;letter-spacing:1px">Desenvolvido por</span><br>
          <span style="color:var(--amarelo);font-weight:700;font-size:14px">@Engenheiro Januário</span>
        </div>
      </div>

      <div class="col-lg-2 col-md-6">
        <h6>Módulos</h6>
        <ul class="flinks">
          <li><a href="#modulos"><i class="fas fa-chevron-right"></i>Relatórios</a></li>
          <li><a href="#modulos"><i class="fas fa-chevron-right"></i>Professores</a></li>
          <li><a href="#modulos"><i class="fas fa-chevron-right"></i>Cursos</a></li>
          <li><a href="#modulos"><i class="fas fa-chevron-right"></i>Turmas</a></li>
          <li><a href="#modulos"><i class="fas fa-chevron-right"></i>Horários</a></li>
          <li><a href="#modulos"><i class="fas fa-chevron-right"></i>Exportar PDF</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-md-6">
        <h6>Perfis</h6>
        <ul class="flinks">
          <li><a href="#perfis"><i class="fas fa-user-shield"></i>Administrador</a></li>
          <li><a href="#perfis"><i class="fas fa-user-tie"></i>Coordenador</a></li>
          <li><a href="login.php"><i class="fas fa-right-to-bracket"></i>Entrar</a></li>
        </ul>
        <h6 class="mt-4">Navegar</h6>
        <ul class="flinks">
          <li><a href="#inicio"><i class="fas fa-house"></i>Início</a></li>
          <li><a href="#processo"><i class="fas fa-diagram-project"></i>Como Funciona</a></li>
          <li><a href="#faq"><i class="fas fa-circle-question"></i>FAQ</a></li>
        </ul>
      </div>

      <div class="col-lg-4 col-md-6">
        <h6>Sobre o Sistema</h6>
        <p style="font-size:13px;line-height:1.8">
          Sistema desenvolvido exclusivamente para o <span style="color:var(--amarelo)">IPIKK</span>.
          Automatiza a criação de horários semanais, detecta conflitos, gere professores, turmas e disciplinas,
          e exporta documentos PDF profissionais com brasão institucional para impressão e distribuição.
        </p>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px">
          <span style="background:rgba(245,200,0,.15);color:var(--amarelo);font-size:10.5px;font-weight:700;padding:4px 10px;border-radius:20px">PHP</span>
          <span style="background:rgba(245,200,0,.15);color:var(--amarelo);font-size:10.5px;font-weight:700;padding:4px 10px;border-radius:20px">MySQL</span>
          <span style="background:rgba(245,200,0,.15);color:var(--amarelo);font-size:10.5px;font-weight:700;padding:4px 10px;border-radius:20px">Bootstrap 5</span>
          <span style="background:rgba(245,200,0,.15);color:var(--amarelo);font-size:10.5px;font-weight:700;padding:4px 10px;border-radius:20px">jQuery</span>
        </div>
      </div>

    </div>
  </div>

  <div class="footer-bot">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
          © <?= date('Y') ?> <strong>IPIKK</strong> — Instituto Politécnico Industrial do Kilamba Kiaxi "Nova Vida"
        </div>
        <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
          Sistema de Gestão de Horários &nbsp;·&nbsp; Desenvolvido por <strong style="color:var(--amarelo)">@Engenheiro Januário</strong>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ── Navbar scroll ── */
const nav  = document.getElementById('mainNav');
const secs = ['inicio','modulos','perfis','processo','faq'];

window.addEventListener('scroll', () => {
  nav.classList.toggle('scrolled', scrollY > 50);

  let cur = '';
  secs.forEach(id => {
    const el = document.getElementById(id);
    if (el && scrollY >= el.offsetTop - 120) cur = id;
  });
  document.querySelectorAll('.navbar-ipikk .nav-link').forEach(a => {
    a.classList.toggle('ativo', a.getAttribute('href') === '#' + cur);
  });
});

/* ── Scroll reveal ── */
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('vis'); obs.unobserve(e.target); }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.rv,.rl,.rr').forEach(el => obs.observe(el));

/* ── FAQ ── */
function toggleFaq(btn) {
  const item = btn.closest('.faqitem');
  const wasOpen = item.classList.contains('open');
  document.querySelectorAll('.faqitem').forEach(i => i.classList.remove('open'));
  if (!wasOpen) item.classList.add('open');
}
</script>
</body>
</html>