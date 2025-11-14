<!-- resources/views/hacked.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>System Breach</title>
  <style>
    :root{
      --green:#00ff66;
      --accent:#ff3366;
      --bg1:#030303;
      --bg2:#070707;
      --glass: rgba(255,255,255,0.02);
    }

    *{box-sizing:border-box}
    html,body{height:100%;margin:0}
    body{
      font-family: "Courier New", Courier, monospace;
      background:
        radial-gradient(ellipse at center, #050505 0%, #000000 60%),
        linear-gradient(180deg, rgba(0,0,0,0.6), rgba(0,0,0,0.9));
      color:var(--green);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:28px;
      overflow:hidden;
    }

    /* container */
    .card{
      width:100%;
      max-width:920px;
      padding:36px;
      border-radius:8px;
      background: linear-gradient(180deg, rgba(255,255,255,0.012), rgba(255,255,255,0.004));
      border:1px solid rgba(0,255,102,0.06);
      position:relative;
      box-shadow: 0 30px 80px rgba(0,0,0,0.85);
      overflow:hidden;
    }

    /* SCAN overlay (moving horizontal line) */
    .scan{
      position:absolute;
      left:-30%;
      top:0;
      width:160%;
      height:2px;
      background: linear-gradient(90deg, transparent, rgba(0,255,102,0.14), transparent);
      animation: scan 3s linear infinite;
      mix-blend-mode: screen;
    }

    @keyframes scan{
      0% { transform: translateY(-10%); opacity:0; }
      10% { opacity:1; }
      50% { transform: translateY(110%); opacity:0.6; }
      100% { transform: translateY(210%); opacity:0; }
    }

    /* GLITCH HEADER */
    .title-wrap{position:relative; margin-bottom:6px}
    h1{
      font-size:48px;
      margin:0;
      letter-spacing:3px;
      text-transform:uppercase;
      color:var(--green);
      position:relative;
      display:inline-block;
      line-height:1;
      animation: subtleShift 6s ease-in-out infinite;
      text-align: center;
    }

    /* copy layers for glitch */
    h1::before,
    h1::after{
      content: attr(data-text);
      position:absolute;
      left:0; top:0;
      width:100%;
      clip:rect(0,9999px,0,0);
    }
    h1::before{ 
      color: rgba(255,0,50,0.85);
      z-index:2;
      transform:translate(2px,-2px);
      text-shadow: -2px 0 rgba(255,0,50,0.6);
      animation: glitchTop 2.6s infinite linear;
      mix-blend-mode: screen;
    }
    h1::after{
      color: rgba(0,150,255,0.85);
      z-index:1;
      transform:translate(-2px,2px);
      text-shadow: 2px 0 rgba(0,150,255,0.6);
      animation: glitchBottom 2.4s infinite linear;
      mix-blend-mode: screen;
    }

    @keyframes glitchTop{
      0% { clip: rect(0,9999px,0,0); transform: translate(2px,-2px); opacity:0.9; }
      10% { clip: rect(2px,9999px,44px,0); transform: translate(-4px,-6px); }
      20% { clip: rect(20px,9999px,60px,0); transform: translate(4px,2px); }
      30% { clip: rect(40px,9999px,88px,0); transform: translate(-2px,-4px); }
      100% { clip: rect(0,9999px,0,0); transform: translate(2px,-2px); }
    }
    @keyframes glitchBottom{
      0% { clip: rect(0,9999px,0,0); transform: translate(-2px,2px); opacity:0.9; }
      15% { clip: rect(10px,9999px,50px,0); transform: translate(6px,4px); }
      35% { clip: rect(30px,9999px,80px,0); transform: translate(-6px,-3px); }
      60% { clip: rect(2px,9999px,44px,0); transform: translate(3px,6px); }
      100% { clip: rect(0,9999px,0,0); transform: translate(-2px,2px); }
    }

    @keyframes subtleShift{
      0%{ transform: translateY(0) }
      50%{ transform: translateY(-2px) }
      100%{ transform: translateY(0) }
    }

    .tagline{ color: #bfffcf; margin:8px 0 18px 0; font-size:15px; text-transform:lowercase; letter-spacing:1px; text-align: center;}

    /* TYPEWRITER / MARQUEE MAIN TEXT */
    .terminal{
      width:100%;
      max-width:840px;
      margin: 6px auto 14px;
      background: rgba(0,0,0,0.32);
      padding:18px;
      border-radius:6px;
      border:1px solid rgba(0,255,102,0.03);
      position:relative;
      overflow:hidden;
    }

    .tx {
      font-size:18px;
      line-height:1.6;
      color:#bfffcf;
      text-align:left;
      white-space:pre-wrap;
      letter-spacing:0.4px;
      max-height:220px;
      overflow:hidden;
      position:relative;
    }

    /* typing effect using mask and translation */
    .tx .line {
      display:block;
      width:100%;
      transform-origin:left;
      animation: typeReveal 5s steps(60,end) 1 forwards;
      opacity:0.98;
    }

    .tx .line.delay-1 { animation-delay:1.0s; }
    .tx .line.delay-2 { animation-delay:2.0s; }
    .tx .line.delay-3 { animation-delay:3.0s; }

    @keyframes typeReveal {
      0% { transform: translateX(-100%); opacity:0; filter: blur(2px); }
      10% { opacity:1 }
      100% { transform: translateX(0%); opacity:1; filter: none; }
    }

    /* RED DANGER BAR (flicker) */
    .danger{
      display:inline-block;
      margin:14px 0;
      padding:8px 12px;
      background: rgba(255,51,102,0.06);
      color:var(--accent);
      border:1px solid rgba(255,51,102,0.12);
      font-weight:700;
      animation: pulseWarn 1.6s infinite;
      border-radius:6px;
      text-transform:uppercase;
      letter-spacing:1px;
    }

    @keyframes pulseWarn {
      0%{ box-shadow: 0 0 0 0 rgba(255,51,102,0.06); transform:translateY(0) }
      50%{ box-shadow: 0 6px 30px rgba(255,51,102,0.06); transform:translateY(-2px) }
      100%{ box-shadow: 0 0 0 0 rgba(255,51,102,0.02); transform:translateY(0) }
    }

    /* flicker overlay for ambience */
    .flicker{
      position:absolute;
      inset:0;
      pointer-events:none;
      background:
        linear-gradient(90deg, transparent 0%, rgba(0,0,0,0.02) 50%, transparent 100%);
      mix-blend-mode: overlay;
      animation: flick 4s infinite;
      opacity:0.06;
    }
    @keyframes flick{
      0%{ opacity:0.02 } 10%{ opacity:0.12 } 20%{ opacity:0.03 } 30%{ opacity:0.09 }
      50%{ opacity:0.02 } 70%{ opacity:0.08 } 100%{ opacity:0.02 }
    }

    /* invoice box */
    .invoice {
      margin-top: 12px;
      background: rgba(0,0,0,0.48);
      padding: 12px 14px;
      border-radius: 6px;
      border: 1px dashed rgba(255,255,255,0.04);
      color: #eafff0;
      font-weight:700;
      display:flex;
      align-items:center;
      justify-content:space-between;
      gap: 16px;
    }
    .invoice .amount { font-size:22px; color:var(--accent); letter-spacing:1px; }
    .invoice .method { font-size:13px; color:#bfffcf; opacity:0.9; }

    /* small footer / note */
    .small{
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      font-size:11px;
      color: rgba(255,255,255,0.45);
      margin-top:18px;
      text-align:center;
    }

    /* responsive */
    @media (max-width:720px){
      h1{font-size:28px}
      .tx{font-size:15px}
      .card{padding:20px}
      .danger{padding:6px 10px}
      .invoice{flex-direction:column;align-items:flex-start}
    }
  </style>
</head>
<body>
  <div class="card" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="scan" aria-hidden="true"></div>
    <div class="flicker" aria-hidden="true"></div>

    <div class="title-wrap">
      <h1 data-text="YOUR SYSTEM HAS BEEN BREACHED">YOUR SYSTEM HAS BEEN BREACHED</h1>
      <div class="tagline">— we are inside</div>
    </div>

    <div class="terminal" aria-hidden="false">
      <div class="tx" aria-hidden="false" aria-live="polite">
        <!-- Dramatic lines -->
        <span class="line">Every credential. Every key. Every file — captured and archived.</span>
        <span class="line delay-1" style="display:block;">Backdoors planted. Snapshots taken. Cataloguing your entire network.</span>
        <span class="line delay-2" style="display:block;">Immediate action required: your system and backups are encrypted and exfiltrated.</span>
        <span class="line delay-3" style="display:block;">Pay the recovery invoice to prevent public release and permanent deletion.</span>
      </div>
    </div>

    <div style="text-align:center; margin-top:12px;">
      <div class="danger">ALL ACCESS REVOKED</div>
    </div>

    <!-- Ransom / invoice block -->
    <div class="invoice" aria-hidden="false" role="status" style="margin-top:18px;">
      <div>
        <div style="font-size:12px;color:#cfeedb;opacity:0.9;">RECOVERY FEE</div>
        <div class="amount">$325,000 USD</div>
        <!-- <div class="method">Payable in cryptocurrency. Instructions sent to operator console.</div> -->
      </div>
      <div style="text-align:right;">
        <div style="font-size:12px;color:#cfeedb;opacity:0.9;">DEADLINE</div>
        <div style="font-weight:700;color:#fff;">48 HOURS</div>
      </div>
    </div>

    <!-- <div class="small" role="note">
      <em>Simulated internal security exercise — no real compromise occurred. Entered credentials have been logged for awareness training.</em>
    </div> -->
  </div>
</body>
</html>
