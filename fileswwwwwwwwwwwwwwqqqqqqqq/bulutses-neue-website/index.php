<?php
declare(strict_types=1);
header("Content-Type: text/html; charset=UTF-8");
?><!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bulutses Bilgi Teknolojileri – VoIP, Cloud PBX, 0850 Numara</title>
<meta name="description" content="Bulutses Bilgi Teknolojileri – 17 yıllık deneyimle VoIP, 0850 Numara, Sanal Santral, SMS ve Çağrı Merkezi çözümleri. Türk Telekom Tier3 altyapısı.">
<link rel="icon" href="assets/logo-nav.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
  --ink:#0A2E45; --ink2:#0D3D5C; --ink3:#124B70;
  --paper:#EAF4FB; --paper2:#F7FBFD; --line:#D6E7F2;
  --tx:#0F2A3D; --tx2:#3E6178; --tx3:#7E9BAD;
  --signal:#1AA6E0; --signal-dim:#0D8AC2; --signal-deep:#0A6FA0;
  --sky:#5FC4EE; --skypale:#DFF2FC;
  --amber:#FFB13C;
  --wh:#fff;
  --fd:'Space Grotesk',sans-serif; --fb:'Manrope',sans-serif; --fm:'IBM Plex Mono',monospace;
  --r:10px; --r2:18px; --r3:28px;
}
html{scroll-behavior:smooth}
body{font-family:var(--fb);color:var(--tx);background:var(--paper2);overflow-x:hidden;-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility;font-feature-settings:"ss01" 1;letter-spacing:-.1px;position:relative}
body::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:9999;opacity:.025;mix-blend-mode:overlay;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='90' height='90'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E")}
@media (prefers-reduced-motion: reduce){*{animation-duration:.001ms!important;animation-iteration-count:1!important;transition-duration:.001ms!important;scroll-behavior:auto!important}}
::-webkit-scrollbar{width:6px}::-webkit-scrollbar-thumb{background:var(--signal-dim);border-radius:3px}
a{color:inherit}
:focus-visible{outline:2px solid var(--signal);outline-offset:2px}

/* ---------- NAV ---------- */
nav{position:fixed;top:0;width:100%;z-index:1000;transition:.3s;background:rgba(255,255,255,.96);backdrop-filter:blur(14px);box-shadow:0 1px 0 var(--line)}
nav.solid{box-shadow:0 6px 24px rgba(15,42,61,.09)}
.ni{max-width:1280px;margin:auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between;height:84px}
.logo{display:flex;align-items:center;gap:10px;text-decoration:none}
.logo-img{height:52px;width:auto;display:block}
.nl{display:flex;align-items:center;gap:2px}
.nl a{font-size:13.5px;font-weight:600;color:var(--tx2);text-decoration:none;padding:9px 14px;border-radius:8px;transition:.2s;white-space:nowrap}
.nl a:hover{color:var(--tx);background:rgba(10,110,160,.07)}
.ncta{background:var(--signal)!important;color:#fff!important;font-weight:700!important;padding:10px 20px!important;border-radius:8px!important}
.ncta:hover{background:var(--signal-deep)!important}
.lsw{display:flex;gap:4px;padding-left:12px;margin-left:6px;border-left:1px solid var(--line)}
.lb{font-family:var(--fm);font-size:11px;font-weight:600;padding:6px 10px;border:1px solid var(--line);border-radius:6px;cursor:pointer;background:transparent;color:var(--tx3);transition:.2s}
.lb.on,.lb:hover{background:var(--signal)!important;color:#fff!important;border-color:var(--signal)!important}
.hbg{display:none;background:none;border:none;cursor:pointer;flex-direction:column;gap:5px;padding:6px}
.hbg span{display:block;width:22px;height:2px;background:#fff;border-radius:2px}
nav.solid .hbg span{background:var(--tx)}
.mnv{display:none;position:fixed;top:84px;inset-x:0;background:var(--paper2);border-bottom:1px solid var(--line);padding:12px 20px;flex-direction:column;gap:2px;z-index:999}
.mnv.open{display:flex}
.mnv a{font-size:15px;font-weight:600;color:var(--tx);text-decoration:none;padding:12px 15px;border-radius:var(--r)}
.mnv a:hover{background:var(--wh)}
.ml{display:flex;gap:8px;padding:10px 15px;border-top:1px solid var(--line);margin-top:4px}

/* ---------- HERO ---------- */
.hero{min-height:100vh;padding-top:84px;background:radial-gradient(120% 100% at 15% 0%,#0A4A6E 0%,var(--ink) 55%);position:relative;display:flex;align-items:center;overflow:hidden}
.hglow1{position:absolute;top:-220px;right:-160px;width:680px;height:680px;border-radius:50%;background:radial-gradient(circle,rgba(95,196,238,.28) 0%,transparent 68%);pointer-events:none;filter:blur(10px)}
.hglow2{position:absolute;bottom:-260px;left:-140px;width:560px;height:560px;border-radius:50%;background:radial-gradient(circle,rgba(26,166,224,.16) 0%,transparent 70%);pointer-events:none}
.hglow3{position:absolute;top:18%;left:42%;width:420px;height:420px;border-radius:50%;background:radial-gradient(circle,rgba(255,255,255,.06) 0%,transparent 65%);pointer-events:none;animation:drift 9s ease-in-out infinite alternate}
@keyframes drift{0%{transform:translate(0,0) scale(1)}100%{transform:translate(-30px,20px) scale(1.08)}}
.hgrid{position:absolute;inset:0;background-image:linear-gradient(rgba(26,166,224,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(26,166,224,.05) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(70% 60% at 30% 40%,#000 0%,transparent 75%)}
.hwrap{max-width:1280px;margin:0 auto;padding:64px 24px;display:grid;grid-template-columns:1.05fr .95fr;gap:40px;align-items:center;position:relative;z-index:2;width:100%}
.sbadge{display:inline-flex;align-items:center;gap:9px;background:rgba(26,166,224,.1);border:1px solid rgba(95,196,238,.32);border-radius:100px;padding:7px 16px;margin-bottom:26px;backdrop-filter:blur(8px)}
.sdot{width:7px;height:7px;border-radius:50%;background:var(--signal);flex-shrink:0;box-shadow:0 0 0 0 rgba(26,166,224,.6);animation:bl 2s infinite}
@keyframes bl{0%{box-shadow:0 0 0 0 rgba(26,166,224,.55)}70%{box-shadow:0 0 0 8px rgba(26,166,224,0)}100%{box-shadow:0 0 0 0 rgba(26,166,224,0)}}
.stxt{font-family:var(--fm);font-size:11.5px;font-weight:500;letter-spacing:.3px;color:var(--sky)}
h1{font-family:var(--fd);font-size:clamp(32px,4.6vw,58px);font-weight:700;color:#fff;line-height:1.05;letter-spacing:-1.2px;margin-bottom:16px;text-shadow:0 2px 30px rgba(0,0,0,.18)}
h1 span{color:var(--sky)}
.hdsc{font-size:16.5px;line-height:1.75;color:rgba(255,255,255,.7);max-width:520px;margin-bottom:36px}
.hbtns{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:52px}
.bprim{background:linear-gradient(155deg,var(--sky),var(--signal));color:#fff;font-weight:700;font-size:15px;padding:14px 26px;border-radius:var(--r);border:none;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:9px;transition:.25s cubic-bezier(.2,.8,.2,1);font-family:var(--fb);box-shadow:0 10px 30px rgba(26,166,224,.35),inset 0 1px 0 rgba(255,255,255,.3)}
.bprim:hover{background:linear-gradient(155deg,var(--signal),var(--signal-deep));transform:translateY(-2px);box-shadow:0 14px 36px rgba(26,166,224,.45),inset 0 1px 0 rgba(255,255,255,.3)}
.bout{background:rgba(255,255,255,.07);color:#fff;font-weight:600;font-size:15px;padding:14px 26px;border-radius:var(--r);border:1px solid rgba(255,255,255,.26);cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:9px;transition:.25s cubic-bezier(.2,.8,.2,1);font-family:var(--fb);backdrop-filter:blur(8px)}
.bout:hover{background:rgba(255,255,255,.15);border-color:rgba(255,255,255,.42);transform:translateY(-2px)}
.hstats{display:flex;gap:0;border-top:1px solid rgba(255,255,255,.12);padding-top:24px;width:fit-content}
.hstat{padding:0 26px;border-right:1px solid rgba(255,255,255,.12)}
.hstat:first-child{padding-left:0}
.hstat:last-child{border-right:none}
.hsv{font-family:var(--fm);font-size:22px;font-weight:600;color:#fff;line-height:1}
.hsl2{font-size:10.5px;color:rgba(255,255,255,.4);margin-top:5px;letter-spacing:.3px;white-space:nowrap;text-transform:uppercase}

/* Signature element: waveform scope */
.scope{background:linear-gradient(165deg,rgba(255,255,255,.09),rgba(255,255,255,.02));border:1px solid rgba(255,255,255,.16);border-radius:var(--r3);padding:24px;backdrop-filter:blur(18px);box-shadow:0 24px 60px rgba(3,20,32,.35),inset 0 1px 0 rgba(255,255,255,.12)}
.scope-hd{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.scope-lbl{font-family:var(--fm);font-size:11px;color:rgba(255,255,255,.5);letter-spacing:.4px}
.scope-live{display:flex;align-items:center;gap:6px;font-family:var(--fm);font-size:11px;color:var(--sky)}
.scope-live::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--sky);animation:bl 2s infinite}
canvas#wave{width:100%;height:150px;display:block;border-radius:10px}
.scope-ft{display:flex;justify-content:space-between;margin-top:14px;font-family:var(--fm);font-size:10.5px;color:rgba(255,255,255,.35)}
.scope-calls{margin-top:16px;display:flex;flex-direction:column;gap:8px}
.scope-call{display:flex;align-items:center;gap:10px;font-family:var(--fm);font-size:11.5px;color:rgba(255,255,255,.65);background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:8px;padding:8px 12px}
.scope-call b{color:var(--sky);font-weight:500}

/* Scroll reveal */
.reveal{opacity:0;transform:translateY(22px);transition:opacity .7s cubic-bezier(.2,.7,.2,1),transform .7s cubic-bezier(.2,.7,.2,1)}
.reveal.in{opacity:1;transform:translateY(0)}

/* ---------- TRUST BAR ---------- */
.tbar{background:var(--skypale);padding:16px 24px;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.tbin{max-width:1280px;margin:auto;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px}
.titms{display:flex;align-items:center;gap:26px;flex-wrap:wrap}
.tit{display:flex;align-items:center;gap:10px;color:var(--tx)}
.tic{width:34px;height:34px;border-radius:8px;background:rgba(26,166,224,.12);display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
.tit strong{font-family:var(--fb);font-size:12.5px;font-weight:700;display:block;color:var(--tx)}
.tit span{font-size:11px;color:var(--tx3);font-family:var(--fm)}
.tdv{width:1px;height:30px;background:var(--line)}
.upw{display:flex;align-items:center;gap:10px}
.upn{font-family:var(--fm);font-size:19px;font-weight:600;color:var(--signal-deep)}
.upm span{font-size:10.5px;color:var(--tx3);display:block;font-family:var(--fm)}

/* ---------- SECTIONS ---------- */
section{padding:96px 24px}
.si{max-width:1280px;margin:auto}
.stag{display:inline-flex;align-items:center;gap:8px;font-family:var(--fm);color:var(--signal-deep);font-size:11.5px;font-weight:600;letter-spacing:.4px;text-transform:uppercase;margin-bottom:16px}
.stag::before{content:'';width:16px;height:1px;background:var(--signal-deep)}
.stitle{font-family:var(--fd);font-size:clamp(24px,3vw,40px);font-weight:700;color:var(--tx);line-height:1.14;letter-spacing:-.6px;margin-bottom:14px}
.ssub{font-size:15.5px;color:var(--tx2);line-height:1.75;max-width:560px}
.sh{margin-bottom:52px}

/* Services */
.svgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:48px}
.sc{background:var(--wh);padding:28px 24px;transition:.3s cubic-bezier(.2,.7,.2,1);border-radius:var(--r2);border:1px solid var(--line);box-shadow:0 1px 2px rgba(15,42,61,.04)}
.sc:hover{transform:translateY(-4px);box-shadow:0 20px 40px rgba(15,42,61,.1);border-color:rgba(26,166,224,.3)}
.scch{font-family:var(--fm);font-size:11px;color:var(--signal-deep);font-weight:600;margin-bottom:16px;display:block}
.sct{font-family:var(--fd);font-size:16.5px;font-weight:600;color:var(--tx);margin-bottom:9px;letter-spacing:-.2px}
.scd{font-size:13.5px;color:var(--tx2);line-height:1.65}
.sc.feat{background:linear-gradient(155deg,var(--ink) 0%,var(--ink3) 100%);grid-column:span 1;border-color:transparent}
.sc.feat .scch{color:var(--sky)}
.sc.feat .sct{color:#fff}
.sc.feat .scd{color:rgba(255,255,255,.62)}
.sc.feat:hover{box-shadow:0 20px 44px rgba(10,46,69,.32)}

/* Why */
.whygrid{display:grid;grid-template-columns:.85fr 1.15fr;gap:64px;align-items:start}
.whystats{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.wsn{background:var(--wh);padding:24px 20px;border-radius:var(--r2);border:1px solid var(--line);box-shadow:0 1px 2px rgba(15,42,61,.04)}
.wsv{font-family:var(--fm);font-size:30px;font-weight:600;color:var(--signal-deep)}
.wsl{font-size:11px;color:var(--tx3);margin-top:4px;text-transform:uppercase;letter-spacing:.3px}
.wilist{display:flex;flex-direction:column;gap:0;margin-top:32px}
.wi{display:flex;gap:18px;align-items:flex-start;padding:20px 0;border-top:1px solid var(--line)}
.wiix{font-family:var(--fm);font-size:12px;color:var(--tx3);flex-shrink:0;width:36px;padding-top:2px}
.wi h4{font-family:var(--fd);font-size:15.5px;font-weight:600;color:var(--tx);margin-bottom:5px}
.wi p{font-size:13.5px;color:var(--tx2);line-height:1.6}

/* Loyalty */
.loy{background:linear-gradient(180deg,var(--paper) 0%,var(--skypale) 100%);padding:80px 24px;position:relative;overflow:hidden;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.loyin{max-width:900px;margin:auto;position:relative;z-index:1;text-align:center}
.loytitle{font-family:var(--fd);font-size:clamp(22px,3vw,36px);font-weight:700;color:var(--tx);margin-bottom:14px;letter-spacing:-.5px}
.loysub{font-size:15.5px;color:var(--tx2);line-height:1.78;margin-bottom:40px;max-width:640px;margin-left:auto;margin-right:auto}
.loyq{border-left:2px solid var(--signal);text-align:left;padding:4px 0 4px 22px;font-size:15px;font-style:italic;color:var(--tx2);line-height:1.8;max-width:700px;margin:0 auto;background:var(--wh);border-radius:0 var(--r2) var(--r2) 0;padding-top:16px;padding-bottom:16px;padding-right:22px;box-shadow:0 4px 20px rgba(15,42,61,.06)}

/* AI section */
.aisec{background:linear-gradient(180deg,var(--paper2) 0%,var(--skypale) 100%);padding:96px 24px}
.aiin{max-width:1280px;margin:auto;display:grid;grid-template-columns:1fr 1.05fr;gap:60px;align-items:center}
.aititle{color:var(--tx)}
.aisub{color:var(--tx2)}
.ai-cta-group{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
.ai-cta-btn{display:inline-flex;align-items:center;gap:8px;padding:13px 22px;border-radius:var(--r);font-size:14px;font-weight:600;text-decoration:none;transition:.2s}
.ai-cta-primary{background:var(--signal);color:#fff}
.ai-cta-primary:hover{background:var(--signal-deep)}
.ai-cta-secondary{background:var(--wh);color:var(--tx);border:1px solid var(--line)}
.ai-cta-secondary:hover{background:var(--paper)}
.ai-trust{display:flex;gap:18px;flex-wrap:wrap;margin-top:20px}
.at-item{display:flex;align-items:center;gap:6px;font-family:var(--fm);font-size:11.5px;color:var(--tx3)}
.at-dot{width:5px;height:5px;border-radius:50%;background:var(--signal);flex-shrink:0}

.chatbox{background:linear-gradient(165deg,var(--ink) 0%,var(--ink3) 100%);border:1px solid rgba(26,166,224,.25);border-radius:var(--r3);overflow:hidden;box-shadow:0 16px 50px rgba(10,46,69,.22)}
.chhd{background:rgba(255,255,255,.04);padding:15px 18px;display:flex;align-items:center;gap:11px;border-bottom:1px solid rgba(255,255,255,.08)}
.chav{width:34px;height:34px;border-radius:9px;background:var(--signal);display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
.chname{font-size:13px;font-weight:700;color:#fff}
.chst{font-family:var(--fm);font-size:10.5px;color:rgba(255,255,255,.4);display:flex;align-items:center;gap:5px}
.chst::before{content:'';width:5px;height:5px;border-radius:50%;background:var(--signal)}
.chmsgs{padding:16px;height:280px;overflow-y:auto;display:flex;flex-direction:column;gap:9px;scrollbar-width:thin}
.msg{max-width:85%;padding:9px 13px;border-radius:12px;font-size:13px;line-height:1.55;white-space:pre-line}
.mb{background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.08);color:rgba(255,255,255,.88);align-self:flex-start;border-radius:4px 12px 12px 12px}
.mu{background:var(--signal);color:var(--ink);font-weight:500;align-self:flex-end;border-radius:12px 4px 12px 12px}
.typm{display:flex;gap:4px;align-items:center;padding:9px 13px;align-self:flex-start;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.08);border-radius:4px 12px 12px 12px}
.td{width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,.4);animation:tda .8s infinite}
.td:nth-child(2){animation-delay:.15s}.td:nth-child(3){animation-delay:.3s}
@keyframes tda{0%,60%,100%{transform:translateY(0)}30%{transform:translateY(-6px)}}
.chqb{padding:9px 12px;display:flex;gap:6px;flex-wrap:wrap;border-top:1px solid rgba(255,255,255,.05)}
.qb{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.78);padding:6px 12px;border-radius:100px;font-size:11px;cursor:pointer;transition:.2s;font-family:var(--fb)}
.qb:hover{background:rgba(26,166,224,.16);border-color:rgba(26,166,224,.4)}
.chinp{padding:12px;border-top:1px solid rgba(255,255,255,.06);display:flex;gap:8px;align-items:center}
.ci{flex:1;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.14);border-radius:var(--r);padding:10px 13px;color:#fff;font-family:var(--fb);font-size:13px;outline:none}
.ci::placeholder{color:rgba(255,255,255,.4)}
.ci:focus{border-color:var(--signal)}
.csend{width:36px;height:36px;border-radius:9px;background:var(--signal);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.csend:hover{background:#fff}
.csend svg{width:14px;height:14px;stroke:var(--ink);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.aithk{font-family:var(--fm);font-size:10.5px;color:rgba(255,255,255,.35);text-align:center;padding:4px;display:none}

/* Contact */
.cntgrid{display:grid;grid-template-columns:1fr 1.15fr;gap:52px;align-items:start}
.citlist{display:flex;flex-direction:column;gap:12px}
.cit{display:flex;gap:14px;align-items:flex-start;background:var(--wh);padding:18px 20px;border-radius:var(--r2);border:1px solid var(--line);box-shadow:0 1px 2px rgba(15,42,61,.04);transition:.25s}
.cit:hover{box-shadow:0 10px 26px rgba(15,42,61,.08);border-color:rgba(26,166,224,.25)}
.citiv{width:38px;height:38px;background:var(--paper);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:16px}
.citl{font-family:var(--fm);font-size:10px;font-weight:600;color:var(--signal-deep);letter-spacing:.5px;text-transform:uppercase;margin-bottom:4px}
.citv{font-size:14px;color:var(--tx);line-height:1.5}
.citv a{text-decoration:none;color:var(--tx)}
.citv a:hover{color:var(--signal-deep)}
.cform{background:var(--wh);border-radius:var(--r3);padding:32px;border:1px solid var(--line);box-shadow:0 20px 50px rgba(15,42,61,.07)}
.cftitle{font-family:var(--fd);font-size:19px;font-weight:700;color:var(--tx);margin-bottom:22px}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.fg{margin-bottom:14px}
.fg label{display:block;font-family:var(--fm);font-size:10.5px;font-weight:600;color:var(--tx3);margin-bottom:6px;letter-spacing:.3px;text-transform:uppercase}
.fg input,.fg textarea,.fg select{width:100%;padding:11px 13px;border:1.5px solid var(--line);border-radius:var(--r);font-family:var(--fb);font-size:13.5px;color:var(--tx);background:var(--paper2);outline:none;transition:.2s}
.fg input:focus,.fg textarea:focus,.fg select:focus{border-color:var(--signal-dim);background:var(--wh)}
.fg textarea{resize:vertical;min-height:88px}
.hp-field{position:absolute;left:-9999px;opacity:0}
.bsub{width:100%;background:var(--ink);color:#fff;font-family:var(--fb);font-weight:700;font-size:14.5px;padding:13px;border-radius:var(--r);border:none;cursor:pointer;transition:.2s;display:flex;align-items:center;justify-content:center;gap:8px}
.bsub:hover{background:var(--signal-deep)}
.formmsg{font-size:13px;margin-top:12px;padding:10px 13px;border-radius:8px;display:none}
.formmsg.ok{display:block;background:rgba(26,166,224,.1);color:var(--signal-deep)}
.formmsg.err{display:block;background:rgba(255,90,90,.1);color:#c0392b}

/* Footer */
footer{background:var(--ink);color:#fff;padding:56px 24px 24px}
.footer-logo{background:#fff;padding:10px 16px;border-radius:12px;width:fit-content}
.footer-logo .logo-img{height:36px}
.fi{max-width:1280px;margin:auto}
.fggrid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:44px;margin-bottom:44px}
.fbdesc{font-size:13px;color:rgba(255,255,255,.4);line-height:1.75;margin-top:14px;max-width:280px}
.fc h4{font-family:var(--fm);font-size:10.5px;font-weight:600;color:rgba(255,255,255,.32);text-transform:uppercase;letter-spacing:.6px;margin-bottom:14px}
.fc ul{list-style:none;display:flex;flex-direction:column;gap:9px}
.fc a{font-size:13px;color:rgba(255,255,255,.55);text-decoration:none}
.fc a:hover{color:var(--signal)}
.fbot{border-top:1px solid rgba(255,255,255,.08);padding-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
.fbot p{font-family:var(--fm);font-size:11px;color:rgba(255,255,255,.32)}

.fab{position:fixed;bottom:24px;right:24px;width:54px;height:54px;border-radius:16px;background:var(--signal);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:900;box-shadow:0 8px 26px rgba(26,166,224,.35)}
.fab:hover{background:#fff}
.fab svg{width:22px;height:22px;stroke:var(--ink);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

@media(max-width:920px){
  .hwrap{grid-template-columns:1fr;gap:44px}
  .svgrid{grid-template-columns:1fr 1fr}
  .whygrid{grid-template-columns:1fr}
  .aiin{grid-template-columns:1fr}
  .cntgrid{grid-template-columns:1fr}
  .fggrid{grid-template-columns:1fr 1fr}
}
@media(max-width:680px){
  .nl,.hbtns .bout,.lsw{display:none}
  .hbg{display:flex}
  .svgrid{grid-template-columns:1fr}
  .frow{grid-template-columns:1fr}
  .fggrid{grid-template-columns:1fr}
  .hstats{flex-wrap:wrap}
  section{padding:64px 20px}
}
</style>
</head>
<body>

<nav id="nav">
  <div class="ni">
    <a href="#" class="logo">
      <img src="assets/logo-nav.png" alt="Bulutses Bilgi Teknolojileri" class="logo-img">
    </a>
    <div class="nl">
      <a href="#leistungen" data-tr="Hizmetler" data-de="Leistungen" data-en="Services">Leistungen</a>
      <a href="#warum" data-tr="Neden Biz" data-de="Warum wir" data-en="Why Us">Warum wir</a>
      <a href="#ki-assistent" data-tr="Yapay Zeka" data-de="KI-Assistent" data-en="AI Assistant">KI-Assistent</a>
      <a href="#kontakt" class="ncta" data-tr="İletişim" data-de="Kontakt" data-en="Contact">Kontakt</a>
      <div class="lsw">
        <button class="lb on" data-lang="tr" onclick="setLang('tr')">TR</button>
        <button class="lb" data-lang="de" onclick="setLang('de')">DE</button>
        <button class="lb" data-lang="en" onclick="setLang('en')">EN</button>
      </div>
    </div>
    <button class="hbg" onclick="toggleNav()" aria-label="Menü"><span></span><span></span><span></span></button>
  </div>
  <div class="mnv" id="mnv">
    <a href="#leistungen" data-tr="Hizmetler" data-de="Leistungen" data-en="Services">Leistungen</a>
    <a href="#warum" data-tr="Neden Biz" data-de="Warum wir" data-en="Why Us">Warum wir</a>
    <a href="#ki-assistent" data-tr="Yapay Zeka" data-de="KI-Assistent" data-en="AI Assistant">KI-Assistent</a>
    <a href="#kontakt" data-tr="İletişim" data-de="Kontakt" data-en="Contact">Kontakt</a>
    <div class="ml">
      <button class="lb on" data-lang="tr" onclick="setLang('tr')">TR</button>
      <button class="lb" data-lang="de" onclick="setLang('de')">DE</button>
      <button class="lb" data-lang="en" onclick="setLang('en')">EN</button>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="hgrid"></div>
  <div class="hglow1"></div><div class="hglow2"></div><div class="hglow3"></div>
  <div class="hwrap">
    <div>
      <div class="sbadge"><span class="sdot"></span><span class="stxt" data-tr="Türk Telekom Tier3 • %99.9 Uptime • 17 Yıl" data-de="Türk Telekom Tier3 • 99,9 % Uptime • 17 Jahre" data-en="Türk Telekom Tier3 • 99.9% Uptime • 17 Years">Türk Telekom Tier3 • 99,9 % Uptime • 17 Jahre</span></div>
      <h1 id="heroTitle" data-tr='Ihre Stimme.<br><span>Unsere</span> Infrastruktur.' data-de='Ihre Stimme.<br><span>Unsere</span> Infrastruktur.' data-en='Your Voice.<br><span>Our</span> Infrastructure.'>Ihre Stimme.<br><span>Unsere</span> Infrastruktur.</h1>
      <p class="hdsc" data-tr="0850 numaradan sanal santrale, çağrı merkezinden yapay zekaya — 17 yıllık deneyimle geliştirdiğimiz iletişim altyapımız işinizin hiç susmamasını sağlar." data-de="Von der 0850-Rufnummer über die virtuelle Telefonanlage bis zum Call Center und KI-Assistenten — unsere in 17 Jahren selbst entwickelte Infrastruktur sorgt dafür, dass Ihr Unternehmen immer erreichbar bleibt." data-en="From 0850 numbers to virtual PBX, call centers and AI assistants — our infrastructure, built in-house over 17 years, keeps your business reachable around the clock.">Von der 0850-Rufnummer über die virtuelle Telefonanlage bis zum Call Center und KI-Assistenten — unsere in 17 Jahren selbst entwickelte Infrastruktur sorgt dafür, dass Ihr Unternehmen immer erreichbar bleibt.</p>
      <div class="hbtns">
        <a href="#ki-assistent" class="bprim"><svg viewBox="0 0 24 24" width="17" height="17" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg><span data-tr="AI Asistanla Konuş" data-de="Mit KI sprechen" data-en="Talk to AI Agent">Mit KI sprechen</span></a>
        <a href="#leistungen" class="bout"><span data-tr="Hizmetleri Keşfet" data-de="Leistungen entdecken" data-en="Explore Services">Leistungen entdecken</span></a>
      </div>
      <div class="hstats">
        <div class="hstat"><div class="hsv">17+</div><div class="hsl2" data-tr="Yıllık Deneyim" data-de="Jahre Erfahrung" data-en="Years Experience">Jahre Erfahrung</div></div>
        <div class="hstat"><div class="hsv">500+</div><div class="hsl2" data-tr="Aktif Müşteri" data-de="Aktive Kunden" data-en="Active Clients">Aktive Kunden</div></div>
        <div class="hstat"><div class="hsv">99.9%</div><div class="hsl2">Uptime SLA</div></div>
        <div class="hstat"><div class="hsv">94%</div><div class="hsl2" data-tr="Yenileme Oranı" data-de="Erneuerungsrate" data-en="Renewal Rate">Erneuerungsrate</div></div>
      </div>
    </div>

    <div class="scope reveal">
      <div class="scope-hd">
        <span class="scope-lbl" data-tr="CANLI SES SİNYALİ" data-de="LIVE-SIGNALSTREAM" data-en="LIVE SIGNAL STREAM">LIVE-SIGNALSTREAM</span>
        <span class="scope-live">ONLINE</span>
      </div>
      <canvas id="wave" width="600" height="150"></canvas>
      <div class="scope-ft">
        <span>0850 · SIP · PBX · SMS</span>
        <span>Ø 42ms latency</span>
      </div>
      <div class="scope-calls">
        <div class="scope-call"><b>↳</b><span data-tr="Antalya merkez ile bağlantı kuruldu" data-de="Verbindung zur Zentrale Antalya hergestellt" data-en="Connection established with Antalya HQ">Verbindung zur Zentrale Antalya hergestellt</span></div>
        <div class="scope-call"><b>↳</b><span data-tr="Çağrı merkezi hattı aktif" data-de="Call-Center-Leitung aktiv" data-en="Call center line active">Call-Center-Leitung aktiv</span></div>
      </div>
    </div>
  </div>
</section>

<div class="tbar"><div class="tbin">
  <div class="titms">
    <div class="tit"><div class="tic">🏢</div><div><strong>Türk Telekom Tier3</strong><span data-tr="İstanbul • Kesintisiz" data-de="Istanbul • Unterbrechungsfrei" data-en="Istanbul • Uninterrupted">Istanbul • Unterbrechungsfrei</span></div></div>
    <div class="tdv"></div>
    <div class="tit"><div class="tic">⚙️</div><div><strong data-tr="100% Öz Geliştirme" data-de="100 % Eigenentwicklung" data-en="100% Self-Developed">100 % Eigenentwicklung</strong><span data-tr="Lisans bağımlılığı yok" data-de="Keine Lizenzabhängigkeit" data-en="No license dependency">Keine Lizenzabhängigkeit</span></div></div>
    <div class="tdv"></div>
    <div class="tit"><div class="tic">🛡️</div><div><strong data-tr="KVKK Uyumlu" data-de="DSGVO-konform" data-en="GDPR Compliant">DSGVO-konform</strong><span data-tr="Verileriniz yalnızca size ait" data-de="Ihre Daten gehören nur Ihnen" data-en="Your data belongs to you">Ihre Daten gehören nur Ihnen</span></div></div>
  </div>
  <div class="upw"><div class="upn">99.9%</div><div class="upm"><span>Uptime SLA</span></div></div>
</div></div>

<section id="leistungen">
  <div class="si">
    <div class="sh reveal">
      <div class="stag" data-tr="Hizmetlerimiz" data-de="Leistungen" data-en="Services">Leistungen</div>
      <h2 class="stitle" data-tr="Sekiz Kanal, Tek Altyapı" data-de="Acht Kanäle, eine Infrastruktur" data-en="Eight Channels, One Infrastructure">Acht Kanäle, eine Infrastruktur</h2>
      <p class="ssub" data-tr="Tüm çözümlerimizi kendi AR-GE ekibimizle geliştirip Türk Telekom Tier3 altyapısında sunuyoruz." data-de="Alle Lösungen stammen aus unserer eigenen Entwicklung und laufen auf Türk-Telekom-Tier3-Infrastruktur." data-en="All solutions are self-developed and run on Türk Telekom Tier3 infrastructure.">Alle Lösungen stammen aus unserer eigenen Entwicklung und laufen auf Türk-Telekom-Tier3-Infrastruktur.</p>
    </div>
    <div class="svgrid">
      <div class="sc"><span class="scch">CH.01</span><h3 class="sct" data-tr="0850 Numara Tahsisi" data-de="0850-Rufnummern" data-en="0850 Number Assignment">0850-Rufnummern</h3><p class="scd" data-tr="Kurumsal kimliğinizi güçlendirin. Tüm Türkiye'den sabit ücretle ulaşılabilen 0850 numaralarınızı hızla tahsis edip aktif ediyoruz." data-de="Stärken Sie Ihre Corporate Identity mit einer 0850-Nummer, deutschlandweit... äh Türkeiweit zum Festpreis erreichbar. Schnell zugewiesen und aktiviert." data-en="Strengthen your brand identity with an 0850 number reachable nationwide at a flat rate. Quickly assigned and activated.">Stärken Sie Ihre Unternehmensidentität mit einer landesweit zum Festpreis erreichbaren 0850-Nummer – schnell zugewiesen und aktiviert.</p></div>
      <div class="sc"><span class="scch">CH.02</span><h3 class="sct" data-tr="SMS Hizmetleri" data-de="SMS-Dienste" data-en="SMS Services">SMS-Dienste</h3><p class="scd" data-tr="Toplu SMS, OTP, bildirim ve kampanya. %98+ teslimat oranı, kişiselleştirilmiş içerik, API entegrasyonu." data-de="Massen-SMS, OTP, Benachrichtigungen und Kampagnen. Über 98 % Zustellrate, personalisierbare Inhalte, API-Anbindung." data-en="Bulk SMS, OTP, notifications and campaigns. 98%+ delivery rate, personalized content, API integration.">Massen-SMS, OTP, Benachrichtigungen und Kampagnen. Über 98 % Zustellrate, personalisierbare Inhalte, API-Anbindung.</p></div>
      <div class="sc"><span class="scch">CH.03</span><h3 class="sct" data-tr="Sanal Santral" data-de="Virtuelle Telefonanlage" data-en="Virtual PBX">Virtuelle Telefonanlage</h3><p class="scd" data-tr="Donanımsız Cloud PBX. IVR menüsü, çağrı kaydı, yönlendirme ve sınırsız dahili hat." data-de="Cloud-PBX ganz ohne Hardware. IVR-Menü, Gesprächsaufzeichnung, Anrufweiterleitung und unbegrenzte Nebenstellen." data-en="Hardware-free cloud PBX. IVR menu, call recording, routing and unlimited extensions.">Cloud-PBX ganz ohne Hardware. IVR-Menü, Gesprächsaufzeichnung, Anrufweiterleitung und unbegrenzte Nebenstellen.</p></div>
      <div class="sc"><span class="scch">CH.04</span><h3 class="sct" data-tr="Sabit Numara Tahsisi" data-de="Festnetznummern" data-en="Fixed Number Assignment">Festnetznummern</h3><p class="scd" data-tr="Şehir kodlu sabit numara ile yerel varlık oluşturun." data-de="Lokale Präsenz schaffen mit Festnetznummern in allen Ortsvorwahlen." data-en="Build local presence with city-coded fixed numbers in every area code.">Lokale Präsenz schaffen mit Festnetznummern in allen Ortsvorwahlen.</p></div>
      <div class="sc"><span class="scch">CH.05</span><h3 class="sct" data-tr="Numara Taşıma" data-de="Rufnummernmitnahme" data-en="Number Porting">Rufnummernmitnahme</h3><p class="scd" data-tr="Mevcut sabit numaranızı kesintisiz taşıyın." data-de="Nehmen Sie Ihre bestehende Festnetznummer nahtlos mit – ganz ohne Unterbrechung." data-en="Port your existing fixed number seamlessly, without any downtime.">Nehmen Sie Ihre bestehende Festnetznummer nahtlos mit – ganz ohne Unterbrechung.</p></div>
      <div class="sc"><span class="scch">CH.06</span><h3 class="sct" data-tr="Çağrı Merkezi Sistemleri" data-de="Call-Center-Systeme" data-en="Call Center Systems">Call-Center-Systeme</h3><p class="scd" data-tr="Gerçek zamanlı panel, kalite izleme, çok kanallı destek ve kapsamlı raporlama." data-de="Echtzeit-Dashboard, Qualitätsüberwachung, Multi-Channel-Support und umfassendes Reporting." data-en="Real-time dashboard, quality monitoring, multi-channel support and comprehensive reporting.">Echtzeit-Dashboard, Qualitätsüberwachung, Multi-Channel-Support und umfassendes Reporting.</p></div>
      <div class="sc"><span class="scch">CH.07</span><h3 class="sct" data-tr="Toptan & Perakende VoIP" data-de="VoIP weltweit" data-en="Wholesale & Retail VoIP">VoIP weltweit</h3><p class="scd" data-tr="Dünya genelinde rekabetçi VoIP. Toptan terminasyon ve perakende hat." data-de="Wettbewerbsfähiges VoIP weltweit – Großhandelsterminierung und Einzelhandelsleitungen." data-en="Competitive VoIP worldwide – wholesale termination and retail lines.">Wettbewerbsfähiges VoIP weltweit – Großhandelsterminierung und Einzelhandelsleitungen.</p></div>
      <div class="sc feat"><span class="scch">CH.08 · AI</span><h3 class="sct" data-tr="Yapay Zeka Çözümleri" data-de="KI-Lösungen" data-en="AI Solutions">KI-Lösungen</h3><p class="scd" data-tr="GPT tabanlı chatbot, sesli AI, süreç otomasyonu ve veri analizi. TR/DE/EN dil desteği." data-de="GPT-basierter Chatbot, Sprach-KI, Prozessautomatisierung und Datenanalyse – mit TR/DE/EN-Unterstützung." data-en="GPT-based chatbot, voice AI, process automation and data analysis. TR/DE/EN language support.">GPT-basierter Chatbot, Sprach-KI, Prozessautomatisierung und Datenanalyse – mit TR/DE/EN-Unterstützung.</p></div>
    </div>
  </div>
</section>

<section id="warum" style="background:var(--paper)">
  <div class="si">
    <div class="whygrid reveal">
      <div>
        <div class="stag" data-tr="Neden Bulutses?" data-de="Warum Bulutses?" data-en="Why Bulutses?">Warum Bulutses?</div>
        <h2 class="stitle" data-tr="Rakamlarla Değil, Güvenle" data-de="Nicht in Zahlen, sondern in Vertrauen" data-en="Not in Numbers, in Trust">Nicht in Zahlen, sondern in Vertrauen</h2>
        <p class="ssub" data-tr="17 yıllık deneyimle tüm platformlarımızı sıfırdan geliştiriyoruz." data-de="Seit 17 Jahren entwickeln wir alle unsere Plattformen von Grund auf selbst." data-en="For 17 years we have built all our platforms from scratch.">Seit 17 Jahren entwickeln wir alle unsere Plattformen von Grund auf selbst.</p>
        <div class="whystats">
          <div class="wsn"><div class="wsv">17+</div><div class="wsl" data-tr="Yıl Deneyim" data-de="Jahre Erfahrung" data-en="Years Experience">Jahre Erfahrung</div></div>
          <div class="wsn"><div class="wsv">500+</div><div class="wsl" data-tr="Aktif Müşteri" data-de="Aktive Kunden" data-en="Active Clients">Aktive Kunden</div></div>
        </div>
      </div>
      <ul class="wilist">
        <li class="wi"><div class="wiix">01</div><div><h4 data-tr="Türk Telekom Tier3 Altyapısı" data-de="Türk Telekom Tier3 Infrastruktur" data-en="Türk Telekom Tier3 Infrastructure">Türk Telekom Tier3 Infrastruktur</h4><p data-tr="İstanbul'da kendi sunucularımız. %99.9 uptime SLA, fiziksel güvenlik." data-de="Eigene Server in Istanbul. 99,9 % Uptime-SLA, physische Sicherheit." data-en="Own servers in Istanbul. 99.9% uptime SLA, physical security.">Eigene Server in Istanbul. 99,9 % Uptime-SLA, physische Sicherheit.</p></div></li>
        <li class="wi"><div class="wiix">02</div><div><h4 data-tr="Her Şey Kendi Geliştirmemiz" data-de="Alles aus eigener Entwicklung" data-en="Everything Self-Developed">Alles aus eigener Entwicklung</h4><p data-tr="17 yıllık deneyimle tüm platformlarımızı sıfırdan geliştiriyoruz." data-de="17 Jahre Erfahrung – jede Plattform selbst entwickelt, vollständig anpassbar." data-en="17 years of experience, every platform built from scratch, fully customizable.">17 Jahre Erfahrung – jede Plattform selbst entwickelt, vollständig anpassbar.</p></div></li>
        <li class="wi"><div class="wiix">03</div><div><h4 data-tr="Müşteri Verisi 1. Önceliğimiz" data-de="Kundendaten haben Priorität" data-en="Customer Data is Priority No. 1">Kundendaten haben Priorität</h4><p data-tr="Verileriniz yalnızca size aittir. Şifreli iletim, izole depolama, KVKK uyumu." data-de="Ihre Daten gehören ausschließlich Ihnen – verschlüsselt übertragen, isoliert gespeichert, DSGVO-konform." data-en="Your data belongs only to you – encrypted transmission, isolated storage, GDPR compliant.">Ihre Daten gehören ausschließlich Ihnen – verschlüsselt übertragen, isoliert gespeichert, DSGVO-konform.</p></div></li>
        <li class="wi"><div class="wiix">04</div><div><h4 data-tr="Kuruluştan Bu Yana Sadık Müşteriler" data-de="Kunden seit der Gründung" data-en="Clients Since Foundation">Kunden seit der Gründung</h4><p data-tr="İlk günden beri bizimle çalışan müşterilerimiz var." data-de="Manche Kunden arbeiten seit dem ersten Tag mit uns – der stärkste Beweis unserer Qualität." data-en="Some clients have worked with us since day one – the strongest proof of our quality.">Manche Kunden arbeiten seit dem ersten Tag mit uns – der stärkste Beweis unserer Qualität.</p></div></li>
      </ul>
    </div>
  </div>
</section>

<div class="loy"><div class="loyin">
  <div class="stag" style="justify-content:center" data-tr="Müşteri Sadakati" data-de="Kundentreue" data-en="Customer Loyalty">Kundentreue</div>
  <h2 class="loytitle" data-tr="Güven, En Büyük Başarımız" data-de="Vertrauen ist unser größter Erfolg" data-en="Trust is Our Greatest Achievement">Vertrauen ist unser größter Erfolg</h2>
  <p class="loysub" data-tr="Bulutses'i kurduğumuz günden bu yana bizimle çalışmaya devam eden müşterilerimiz var." data-de="Wir haben Kunden, die seit unserer Gründung mit uns zusammenarbeiten. Kundenzufriedenheit und Datensicherheit sind kein Slogan, sondern das Fundament unserer Unternehmenskultur." data-en="We have clients who have worked with us since our founding. Customer satisfaction and data security are not a slogan – they are the foundation of our company culture.">Wir haben Kunden, die seit unserer Gründung mit uns zusammenarbeiten. Kundenzufriedenheit und Datensicherheit sind kein Slogan, sondern das Fundament unserer Unternehmenskultur.</p>
  <div class="loyq" data-tr='"Müşteri sadakatimizi rakamlarla değil, güvenle ölçüyoruz."' data-de='"Wir messen Kundentreue nicht in Zahlen, sondern in Vertrauen. Jeder Kunde seit unserer Gründung ist der stärkste Beweis für das, was wir tun."' data-en='"We measure customer loyalty not in numbers, but in trust. Every customer since our founding is the strongest proof of what we do."'>„Wir messen Kundentreue nicht in Zahlen, sondern in Vertrauen. Jeder Kunde seit unserer Gründung ist der stärkste Beweis für das, was wir tun."</div>
</div></div>

<section class="aisec" id="ki-assistent">
  <div class="aiin">
    <div>
      <div class="stag" style="color:var(--signal)" data-tr="Yapay Zeka Asistanımız" data-de="Unser KI-Assistent" data-en="Our AI Assistant">Unser KI-Assistent</div>
      <h2 class="stitle aititle" id="aiTitle" data-tr='Sorularınız İçin<br><span style="color:#00E6B8">Buradayız</span>' data-de='Für Ihre Fragen<br><span style="color:#00E6B8">sind wir da</span>' data-en='We Are Here<br><span style="color:#00E6B8">for You</span>'>Für Ihre Fragen<br><span style="color:#00E6B8">sind wir da</span></h2>
      <p class="ssub aisub" data-tr="Hizmetlerimiz hakkında merak ettiğiniz her şeyi yapay zeka asistanımıza sorabilirsiniz." data-de="Fragen Sie unseren KI-Assistenten alles über unsere Leistungen. Möchten Sie einen Rückruf? Füllen Sie das Formular aus oder rufen Sie direkt an." data-en="Ask our AI assistant anything about our services. Want a callback? Fill out the form or call us directly.">Fragen Sie unseren KI-Assistenten alles über unsere Leistungen. Möchten Sie einen Rückruf? Füllen Sie das Formular aus oder rufen Sie direkt an.</p>
      <div class="ai-cta-group">
        <a href="tel:+908503400440" class="ai-cta-btn ai-cta-primary"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81 19.79 19.79 0 01.06 1.21 2 2 0 012 .02h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14z"/></svg><span data-tr="Hemen Ara: 0850 340 04 40" data-de="Jetzt anrufen: 0850 340 04 40" data-en="Call Now: 0850 340 04 40">Jetzt anrufen: 0850 340 04 40</span></a>
        <a href="#kontakt" class="ai-cta-btn ai-cta-secondary"><span data-tr="Bize Yazın" data-de="Schreiben Sie uns" data-en="Write to Us">Schreiben Sie uns</span></a>
      </div>
      <div class="ai-trust">
        <div class="at-item"><span class="at-dot"></span><span data-tr="Yanıt: 2 dakikadan az" data-de="Antwort in unter 2 Minuten" data-en="Response under 2 minutes">Antwort in unter 2 Minuten</span></div>
        <div class="at-item"><span class="at-dot"></span><span>TR · DE · EN</span></div>
        <div class="at-item"><span class="at-dot"></span><span>7/24</span></div>
      </div>
    </div>
    <div class="chatbox reveal">
      <div class="chhd"><div class="chav">🤖</div><div><div class="chname" data-tr="Bulutses AI Asistan" data-de="Bulutses KI-Assistent" data-en="Bulutses AI Assistant">Bulutses KI-Assistent</div><div class="chst" data-tr="Çevrimiçi" data-de="Online" data-en="Online">Online</div></div></div>
      <div class="chmsgs" id="chatMsgs">
        <div class="msg mb" id="wMsg"
          data-tr="Merhaba! 👋 Ben Bulutses AI asistanıyım. Size nasıl hitap edebilirim, adınızı öğrenebilir miyim?"
          data-de="Hallo! 👋 Ich bin der Bulutses KI-Assistent. Wie darf ich Sie ansprechen? Wie ist Ihr Name?"
          data-en="Hello! 👋 I'm the Bulutses AI assistant. May I ask your name so I can address you properly?">Hallo! 👋 Ich bin der Bulutses KI-Assistent. Wie darf ich Sie ansprechen? Wie ist Ihr Name?</div>
      </div>
      <div class="chqb" id="qbtns">
        <button class="qb" onclick="qr(this)" data-tr="📞 0850 Numara" data-de="📞 0850-Nummer" data-en="📞 0850 Number" data-q-tr="0850 numara tahsisi hakkında bilgi almak istiyorum" data-q-de="Ich möchte Informationen zur 0850-Rufnummer" data-q-en="I would like information about 0850 number assignment">📞 0850-Nummer</button>
        <button class="qb" onclick="qr(this)" data-tr="☁️ Sanal Santral" data-de="☁️ Telefonanlage" data-en="☁️ Virtual PBX" data-q-tr="Sanal santral hizmetiniz hakkında bilgi verir misiniz" data-q-de="Können Sie mir Informationen zur virtuellen Telefonanlage geben" data-q-en="Can you give me information about your virtual PBX service">☁️ Telefonanlage</button>
        <button class="qb" onclick="qr(this)" data-tr="🌐 VoIP" data-de="🌐 VoIP" data-en="🌐 VoIP" data-q-tr="VoIP hizmetleriniz hakkında bilgi istiyorum" data-q-de="Ich möchte Informationen zu Ihren VoIP-Diensten" data-q-en="I want information about your VoIP services">🌐 VoIP</button>
        <button class="qb" onclick="qr(this)" data-tr="🎧 Çağrı Merkezi" data-de="🎧 Call Center" data-en="🎧 Call Center" data-q-tr="Çağrı merkezi sistemi kurmak istiyorum" data-q-de="Ich möchte ein Call-Center-System einrichten" data-q-en="I want to set up a call center system">🎧 Call Center</button>
      </div>
      <div id="aithk" class="aithk" data-tr="Yanıt hazırlanıyor..." data-de="Antwort wird vorbereitet..." data-en="Preparing response...">Antwort wird vorbereitet...</div>
      <div class="chinp">
        <input class="ci" id="ci"
          data-ph-tr="Adınızı veya sorunuzu yazın..."
          data-ph-de="Ihren Namen oder Ihre Frage eingeben..."
          data-ph-en="Enter your name or question..."
          placeholder="Ihren Namen oder Ihre Frage eingeben..."
          maxlength="500"
          onkeydown="if(event.key==='Enter')sendMsg()">
        <button class="csend" onclick="sendMsg()" aria-label="Senden"><svg viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg></button>
      </div>
    </div>
  </div>
</section>

<section id="kontakt" style="background:var(--paper)">
  <div class="si">
    <div class="sh reveal">
      <div class="stag" data-tr="İletişim" data-de="Kontakt" data-en="Contact">Kontakt</div>
      <h2 class="stitle" data-tr="Bizimle İletişime Geçin" data-de="Kontaktieren Sie uns" data-en="Get in Touch">Kontaktieren Sie uns</h2>
      <p class="ssub" data-tr="Sorularınız için bize ulaşın. Uzman ekibimiz en kısa sürede geri dönecektir." data-de="Kontaktieren Sie uns mit Ihren Fragen. Unser Expertenteam meldet sich schnellstmöglich." data-en="Contact us with your questions. Our expert team will get back to you as soon as possible.">Kontaktieren Sie uns mit Ihren Fragen. Unser Expertenteam meldet sich schnellstmöglich.</p>
    </div>
    <div class="cntgrid">
      <div class="citlist reveal">
        <div class="cit"><div class="citiv">📍</div><div><div class="citl" data-tr="Adres" data-de="Adresse" data-en="Address">Adresse</div><div class="citv">Odabaşı Mah. 9407 Sok. No. 4<br>Kepez / Antalya</div></div></div>
        <div class="cit"><div class="citiv">📞</div><div><div class="citl">Hotline</div><div class="citv"><a href="tel:+908503400440">+90 850 340 04 40</a></div></div></div>
        <div class="cit"><div class="citiv">✉️</div><div><div class="citl" data-tr="E-Posta" data-de="E-Mail" data-en="Email">E-Mail</div><div class="citv"><a href="mailto:destek@bulutses.com.tr">destek@bulutses.com.tr</a></div></div></div>
        <div class="cit"><div class="citiv">⏰</div><div><div class="citl" data-tr="Çalışma Saatleri" data-de="Öffnungszeiten" data-en="Business Hours">Öffnungszeiten</div><div class="citv" data-tr="Pzt–Cuma: 09:00–18:00 | AI: 7/24" data-de="Mo–Fr: 09:00–18:00 Uhr | KI: 24/7" data-en="Mon–Fri: 09:00–18:00 | AI: 24/7">Mo–Fr: 09:00–18:00 Uhr | KI: 24/7</div></div></div>
        <div class="cit"><div class="citiv">💬</div><div><div class="citl">Telegram</div><div class="citv"><a href="https://t.me/bulutses_destek_bot" target="_blank" rel="noopener">@bulutses_destek_bot</a></div></div></div>
      </div>
      <div class="cform reveal">
        <h3 class="cftitle" data-tr="Bize Yazın" data-de="Schreiben Sie uns" data-en="Write to Us">Schreiben Sie uns</h3>
        <form id="contactForm" onsubmit="return false;">
          <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">
          <div class="frow">
            <div class="fg"><label data-tr="Ad Soyad" data-de="Vor- und Nachname" data-en="Full Name">Vor- und Nachname</label><input type="text" id="fn" placeholder="Max Mustermann" required></div>
            <div class="fg"><label data-tr="Telefon" data-de="Telefon" data-en="Phone">Telefon</label><input type="tel" id="fp" placeholder="+49 151 000 00 00" required></div>
          </div>
          <div class="fg"><label data-tr="E-Posta" data-de="E-Mail" data-en="Email">E-Mail (optional)</label><input type="email" id="fe" placeholder="max@firma.de"></div>
          <div class="fg"><label data-tr="İlgilenilen Hizmet" data-de="Interessiert an" data-en="Interested In">Interessiert an</label>
            <select id="fs">
              <option value="" data-tr="Seçiniz" data-de="Bitte wählen" data-en="Please select">Bitte wählen</option>
              <option data-tr="0850 Numara" data-de="0850-Nummer" data-en="0850 Number">0850-Nummer</option>
              <option data-tr="Sanal Santral" data-de="Virtuelle Telefonanlage" data-en="Virtual PBX">Virtuelle Telefonanlage</option>
              <option data-tr="SMS Hizmetleri" data-de="SMS-Dienste" data-en="SMS Services">SMS-Dienste</option>
              <option data-tr="Çağrı Merkezi" data-de="Call Center" data-en="Call Center">Call Center</option>
              <option data-tr="Yapay Zeka" data-de="KI-Lösungen" data-en="AI Solutions">KI-Lösungen</option>
            </select>
          </div>
          <div class="fg"><label data-tr="Mesajınız" data-de="Ihre Nachricht" data-en="Your Message">Ihre Nachricht</label><textarea id="fm" placeholder="..."></textarea></div>
          <button class="bsub" type="submit" onclick="subForm()"><span data-tr="Gönder" data-de="Absenden" data-en="Send">Absenden</span></button>
          <div class="formmsg" id="formMsg"></div>
        </form>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="fi">
    <div class="fggrid">
      <div>
        <a href="#" class="logo footer-logo"><img src="assets/logo-nav.png" alt="Bulutses Bilgi Teknolojileri" class="logo-img"></a>
        <p class="fbdesc" data-tr="17 yıldır Türkiye ve Avrupa'da işletmelere iletişim altyapısı sunuyoruz." data-de="Seit 17 Jahren bauen wir Kommunikationsinfrastruktur für Unternehmen in der Türkei und Europa." data-en="For 17 years we've built communication infrastructure for businesses across Turkey and Europe.">Seit 17 Jahren bauen wir Kommunikationsinfrastruktur für Unternehmen in der Türkei und Europa.</p>
      </div>
      <div class="fc"><h4 data-tr="Hizmetler" data-de="Leistungen" data-en="Services">Leistungen</h4><ul>
        <li><a href="#leistungen">0850-Nummern</a></li>
        <li><a href="#leistungen" data-tr="Sanal Santral" data-de="Telefonanlage" data-en="Virtual PBX">Telefonanlage</a></li>
        <li><a href="#leistungen">SMS</a></li>
        <li><a href="#leistungen" data-tr="Çağrı Merkezi" data-de="Call Center" data-en="Call Center">Call Center</a></li>
      </ul></div>
      <div class="fc"><h4 data-tr="İletişim" data-de="Kontakt" data-en="Contact">Kontakt</h4><ul>
        <li><a href="tel:+908503400440">+90 850 340 04 40</a></li>
        <li><a href="mailto:destek@bulutses.com.tr">destek@bulutses.com.tr</a></li>
        <li><a href="https://t.me/bulutses_destek_bot" target="_blank" rel="noopener">@bulutses_destek_bot</a></li>
        <li>Kepez / Antalya</li>
      </ul></div>
    </div>
    <div class="fbot">
      <p data-tr="© 2026 Bulutses Bilgi Teknolojileri LTD ŞTİ. Tüm hakları saklıdır." data-de="© 2026 Bulutses Bilgi Teknolojileri LTD ŞTİ. Alle Rechte vorbehalten." data-en="© 2026 Bulutses Bilgi Teknolojileri LTD ŞTİ. All rights reserved.">© 2026 Bulutses Bilgi Teknolojileri LTD ŞTİ. Alle Rechte vorbehalten.</p>
    </div>
  </div>
</footer>

<button class="fab" onclick="document.getElementById('ki-assistent').scrollIntoView({behavior:'smooth'})" aria-label="Chat öffnen"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></button>

<script>
/* ---------- Waveform Scope (signature element) ---------- */
(function(){
  const canvas = document.getElementById('wave');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  function resize(){
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width * (window.devicePixelRatio||1);
    canvas.height = rect.height * (window.devicePixelRatio||1);
  }
  resize();
  window.addEventListener('resize', resize);
  const bars = 64;
  let t = 0;
  function draw(){
    const W = canvas.width, H = canvas.height;
    ctx.clearRect(0,0,W,H);
    const bw = W / bars;
    for (let i=0;i<bars;i++){
      const n = Math.sin(i*0.35 + t) * 0.5 + Math.sin(i*0.12 - t*1.6) * 0.3 + Math.sin(t*0.6)*0.15;
      const h = Math.max(4, Math.abs(n) * H * 0.42 + H*0.06);
      const x = i*bw + bw*0.22;
      const y = H/2 - h/2;
      ctx.fillStyle = i % 7 === 0 ? 'rgba(26,166,224,0.9)' : 'rgba(26,166,224,0.35)';
      ctx.fillRect(x, y, bw*0.56, h);
    }
    t += 0.045;
    requestAnimationFrame(draw);
  }
  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
  else { t = 3.1; draw(); }
})();

/* ---------- Scroll reveal ---------- */
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
} else {
  document.querySelectorAll('.reveal').forEach(el => el.classList.add('in'));
}

/* ---------- Nav scroll state ---------- */
window.addEventListener('scroll', () => {
  document.getElementById('nav').classList.toggle('solid', scrollY > 40);
});
function toggleNav(){ document.getElementById('mnv').classList.toggle('open'); }
document.querySelectorAll('.mnv a').forEach(a => a.addEventListener('click', () => document.getElementById('mnv').classList.remove('open')));

/* ---------- Language switching ---------- */
let LANG = 'tr', manualLang = false;
function setLang(l, manual=true){
  LANG = l;
  if (manual) manualLang = true;
  document.documentElement.lang = l;
  document.querySelectorAll('.lb').forEach(b => b.classList.toggle('on', b.dataset.lang === l));
  document.querySelectorAll('[data-' + l + ']').forEach(el => {
    const v = el.getAttribute('data-' + l);
    if (!v) return;
    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') el.placeholder = v;
    else if (el.tagName === 'OPTION') el.textContent = v;
    else el.innerHTML = v;
  });
  const ci = document.getElementById('ci');
  if (ci) { const ph = ci.getAttribute('data-ph-' + l); if (ph) ci.placeholder = ph; }
  document.querySelectorAll('#qbtns .qb').forEach(btn => { const v = btn.getAttribute('data-' + l); if (v) btn.textContent = v; });
}
// Standardsprache beim ersten Laden: Türkisch (unabhängig vom Besucher/Browser)
setLang('tr', false);

/* ---------- Chat (talks to our own backend, never to OpenAI directly) ---------- */
let isTyping = false, chatHistory = [];
function addMsg(t, c){
  const m = document.getElementById('chatMsgs');
  const d = document.createElement('div');
  d.className = 'msg ' + c;
  d.textContent = t;
  m.appendChild(d);
  m.scrollTop = m.scrollHeight;
}
function showTyp(){
  const m = document.getElementById('chatMsgs');
  const d = document.createElement('div');
  d.className = 'typm'; d.id = 'typm';
  d.innerHTML = '<div class="td"></div><div class="td"></div><div class="td"></div>';
  m.appendChild(d);
  m.scrollTop = m.scrollHeight;
}
function rmTyp(){ const t = document.getElementById('typm'); if (t) t.remove(); }
function setThk(on){ const e = document.getElementById('aithk'); if (e) e.style.display = on ? 'block' : 'none'; }

async function sendMsg(){
  if (isTyping) return;
  const ci = document.getElementById('ci');
  const txt = ci.value.trim();
  if (!txt) return;
  ci.value = '';
  document.getElementById('qbtns').style.display = 'none';
  addMsg(txt, 'mu');
  isTyping = true; showTyp(); setThk(true);

  // Spracherkennung betrifft NUR die Antwortsprache der KI im Chat-Fenster,
  // nicht mehr die gesamte Website (die bleibt in der oben gewählten Sprache).
  let chatLang = LANG;
  if (!manualLang){
    const l = txt.toLowerCase();
    const dW=['ich','sie','wie','was','bitte','danke','hallo','haben','und','der','die','das','nicht','ein','eine'];
    const eW=['my','the','what','how','hello','can','would','want','have','your','and','for','with','please'];
    const tW=['ben','benim','nasil','ne','merhaba','bir','icin','bu','var','hakkında','istiyorum','bilgi','teşekkür'];
    const count = (list) => list.filter(w => new RegExp('(^|[^a-zçğıöşü])' + w + '($|[^a-zçğıöşü])', 'i').test(l)).length;
    const dS = count(dW), eS = count(eW), tS = count(tW);
    // Nur umschalten, wenn ein Ergebnis klar und mit Mindestanzahl an Treffern führt -
    // ein einzelner zufälliger Teilstring-Treffer reicht nicht mehr aus.
    if (dS>=2 && dS>eS && dS>tS) chatLang = 'de';
    else if (eS>=2 && eS>dS && eS>tS) chatLang = 'en';
    else if (tS>=1 && tS>=dS && tS>=eS) chatLang = 'tr';
  }

  try{
    const res = await fetch('/api/chat.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({message: txt, lang: chatLang})
    });
    const data = await res.json();
    rmTyp(); setThk(false); isTyping = false;
    addMsg(data.reply || '—', 'mb');
  } catch(e){
    rmTyp(); setThk(false); isTyping = false;
    const em = {tr:'Bağlantı hatası. Lütfen 0850 340 04 40 numarasını arayın.', de:'Verbindungsfehler. Bitte rufen Sie 0850 340 04 40 an.', en:'Connection error. Please call 0850 340 04 40.'};
    addMsg(em[chatLang] || em.tr, 'mb');
  }
}
function qr(btn){
  if (isTyping) return;
  const q = btn.getAttribute('data-q-' + LANG) || btn.getAttribute('data-q-de');
  document.getElementById('ci').value = q;
  sendMsg();
}

/* ---------- Contact form (talks to our own backend, never exposes tokens) ---------- */
async function subForm(){
  const nm = document.getElementById('fn').value.trim();
  const ph = document.getElementById('fp').value.trim();
  const em = document.getElementById('fe').value.trim();
  const sv = document.getElementById('fs').value;
  const ms = document.getElementById('fm').value.trim();
  const website = document.querySelector('input[name="website"]').value;
  const msgBox = document.getElementById('formMsg');

  const errT = {tr:'Ad ve telefon alanları zorunludur.', de:'Name und Telefon sind Pflichtfelder.', en:'Name and phone are required.'};
  if (!nm || !ph){ msgBox.className='formmsg err'; msgBox.textContent = errT[LANG] || errT.de; return; }

  try{
    const res = await fetch('/api/contact.php', {
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({name:nm, phone:ph, email:em, service:sv, message:ms, lang:LANG, website:website})
    });
    const data = await res.json();
    if (!res.ok || data.error){
      msgBox.className='formmsg err';
      msgBox.textContent = {tr:'Bir hata oluştu. Lütfen tekrar deneyin.', de:'Es gab einen Fehler. Bitte versuchen Sie es erneut.', en:'Something went wrong. Please try again.'}[LANG] || 'Fehler.';
      return;
    }
    const ok = {tr:'Mesajınız iletildi! En kısa sürede sizi arayacağız. 🎉', de:'Ihre Nachricht wurde gesendet! Wir melden uns so bald wie möglich. 🎉', en:'Your message has been sent! We will call you back soon. 🎉'};
    msgBox.className='formmsg ok'; msgBox.textContent = ok[LANG] || ok.de;
    ['fn','fp','fe','fm'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('fs').selectedIndex = 0;
  } catch(e){
    msgBox.className='formmsg err';
    msgBox.textContent = {tr:'Bağlantı hatası.', de:'Verbindungsfehler.', en:'Connection error.'}[LANG] || 'Fehler.';
  }
}
</script>
</body>
</html>
