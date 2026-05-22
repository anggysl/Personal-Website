<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      background:
        radial-gradient(circle at top left, rgba(255, 90, 120, 0.15), transparent 25%),
        radial-gradient(circle at bottom right, rgba(255, 180, 120, 0.12), transparent 25%),
        linear-gradient(135deg,
          #120203 0%,
          #25070d 25%,
          #4a1020 55%,
          #6e1831 80%,
          #8b2342 100%);
      color: white;
      overflow-x: hidden;
    }

    /* ─── SIDEBAR ─── */
    .sidebar {
      width: 240px;
      height: 100vh;
      position: fixed;
      right: 0;
      top: 0;
      background: rgba(20, 5, 10, 0.75);
      backdrop-filter: blur(25px);
      border-left: 1px solid rgba(255, 255, 255, 0.1);
      padding: 100px 20px 40px;
      z-index: 1000;
      transition: 0.4s;
      transform: translateX(0);
      display: flex;
      flex-direction: column;
    }

    .sidebar nav {
      display: flex;
      flex-direction: column;
      gap: 20px;
      margin-top: 80px;
    }

    .sidebar nav a {
      text-decoration: none !important;
      color: #ffd7b4 !important;
      padding: 16px 20px;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.08);
      display: block;
      transition: all 0.3s ease;
    }

    .sidebar nav a:visited {
      color: #ffd7b4 !important;
    }

    .sidebar nav a:hover {
      background: rgba(255, 255, 255, 0.12);
      transform: translateX(-5px);
      color: white !important;
    }

    .sidebar nav a i {
      margin-right: 10px;
      font-size: 18px;
    }

    .sidebar.close {
      transform: translateX(100%);
    }

    /* ─── TOGGLE ─── */
    .menu-toggle {
      position: fixed;
      top: 25px;
      right: 25px;
      width: 55px;
      height: 55px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 28px;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: #ffd7b4;
      cursor: pointer;
      z-index: 1100;
      transition: 0.3s;
    }

    .menu-toggle:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: scale(1.05);
    }

    /* ─── MAIN ─── */
    .main-content {
      padding: 40px;
      transition: 0.4s;
    }

    /* ══════════════════════════════════════
       NEW HERO SECTION
    ══════════════════════════════════════ */

    .hero {
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 80px;
      margin-bottom: 80px;
      padding: 60px 80px 60px 40px;
      min-height: 480px;
      overflow: hidden;
    }

    /* ── BG decorative blobs ── */
    .hero::before {
      content: '';
      position: absolute;
      width: 500px;
      height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(139, 35, 66, 0.35) 0%, transparent 70%);
      top: 50%;
      left: 30%;
      transform: translate(-50%, -50%);
      pointer-events: none;
      animation: blobPulse 6s ease-in-out infinite;
    }

    @keyframes blobPulse {

      0%,
      100% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.6;
      }

      50% {
        transform: translate(-50%, -50%) scale(1.15);
        opacity: 1;
      }
    }

    /* ── HERO CANVAS dots ── */
    #heroCanvas {
      position: absolute;
      inset: 0;
      pointer-events: none;
      z-index: 0;
    }

    /* ── LEFT TEXT BLOCK ── */
    .hero-text {
      flex: 1;
      max-width: 580px;
      position: relative;
      z-index: 2;
    }

    /* WELCOME pill */
    .welcome-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 18px;
      border-radius: 50px;
      background: rgba(255, 215, 180, 0.08);
      border: 1px solid rgba(255, 215, 180, 0.2);
      font-size: 13px;
      color: #ffd7b4;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 22px;
      opacity: 0;
      animation: fadeSlideDown 0.6s 0.1s ease forwards;
    }

    .welcome-pill .dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #ff4b2b;
      animation: blink 1.5s infinite;
    }

    @keyframes blink {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.2;
      }
    }

    /* Big name */
    .hero-text h2 {
      font-family: 'Syne', sans-serif;
      font-size: 62px;
      font-weight: 800;
      line-height: 1.1;
      margin-bottom: 6px;
      opacity: 0;
      animation: fadeSlideDown 0.7s 0.25s ease forwards;
    }

    .hero-name {
      position: relative;
      display: inline-block;
      background: linear-gradient(90deg, #ffd7b4 0%, #ff7b54 50%, #ffd7b4 100%);
      background-size: 200% auto;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: shimmerName 3s linear infinite, fadeSlideDown 0.7s 0.25s ease forwards;
    }

    @keyframes shimmerName {
      to {
        background-position: 200% center;
      }
    }

    /* Glitch line under name */
    .name-underline {
      height: 3px;
      width: 0;
      background: linear-gradient(90deg, #ff4b2b, #ffd7b4, #ff4b2b);
      border-radius: 2px;
      margin-bottom: 24px;
      animation: lineGrow 0.8s 0.9s ease forwards;
    }

    @keyframes lineGrow {
      to {
        width: 100%;
      }
    }

    /* Typing row */
    .typing-row {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 20px;
      color: rgba(255, 255, 255, 0.85);
      margin-bottom: 32px;
      opacity: 0;
      animation: fadeSlideDown 0.7s 0.5s ease forwards;
    }

    .typing-arrow {
      color: #ff4b2b;
      font-weight: 700;
      font-size: 22px;
    }

    #typing-text {
      background: linear-gradient(90deg, #ffd7b4, #ff4b2b, #ffd7b4);
      background-size: 200% auto;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: shimmerName 3s linear infinite;
      font-weight: 500;
    }

    .cursor-bar {
      display: inline-block;
      width: 2px;
      height: 1.2em;
      background: #ffd7b4;
      margin-left: 3px;
      vertical-align: middle;
      animation: cursorBlink 0.9s infinite;
    }

    @keyframes cursorBlink {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0;
      }
    }

    /* Stats row */
    .hero-stats {
      display: flex;
      gap: 28px;
      opacity: 0;
      animation: fadeSlideDown 0.7s 0.7s ease forwards;
    }

    .stat-item {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    .stat-num {
      font-family: 'Syne', sans-serif;
      font-size: 28px;
      font-weight: 800;
      color: #ffd7b4;
      line-height: 1;
    }

    .stat-label {
      font-size: 11px;
      opacity: 0.55;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-top: 3px;
    }

    .stat-divider {
      width: 1px;
      height: 40px;
      background: rgba(255, 255, 255, 0.15);
      align-self: center;
    }

    /* CTA Buttons */
    .hero-ctas {
      display: flex;
      gap: 14px;
      margin-top: 32px;
      opacity: 0;
      animation: fadeSlideDown 0.7s 0.85s ease forwards;
      flex-wrap: wrap;
    }

    .btn-primary {
      padding: 13px 28px;
      border-radius: 50px;
      background: linear-gradient(135deg, #8b2342, #c94060);
      color: white;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: 0.35s;
      box-shadow: 0 4px 20px rgba(139, 35, 66, 0.45);
      letter-spacing: 0.3px;
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(139, 35, 66, 0.7);
    }

    .btn-outline {
      padding: 13px 28px;
      border-radius: 50px;
      background: transparent;
      color: #ffd7b4;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
      font-weight: 500;
      text-decoration: none;
      border: 1px solid rgba(255, 215, 180, 0.35);
      cursor: pointer;
      transition: 0.35s;
    }

    .btn-outline:hover {
      background: rgba(255, 215, 180, 0.08);
      border-color: rgba(255, 215, 180, 0.6);
      transform: translateY(-3px);
    }

    /* ── RIGHT: Photo block ── */
    .profile-block {
      flex-shrink: 0;
      position: relative;
      z-index: 2;
      opacity: 0;
      animation: fadeScaleIn 0.9s 0.4s ease forwards;
    }

    @keyframes fadeScaleIn {
      from {
        opacity: 0;
        transform: scale(0.85);
      }

      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    /* Orbiting ring */
    .orbit-ring {
      position: absolute;
      inset: -22px;
      border-radius: 50%;
      border: 1.5px dashed rgba(255, 215, 180, 0.25);
      animation: spin 20s linear infinite;
    }

    .orbit-ring::before,
    .orbit-ring::after {
      content: '';
      position: absolute;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #ffd7b4;
      box-shadow: 0 0 10px rgba(255, 215, 180, 0.8);
    }

    .orbit-ring::before {
      top: -5px;
      left: 50%;
      transform: translateX(-50%);
    }

    .orbit-ring::after {
      bottom: -5px;
      left: 50%;
      transform: translateX(-50%);
    }

    .orbit-ring-2 {
      position: absolute;
      inset: -42px;
      border-radius: 50%;
      border: 1px solid rgba(255, 100, 80, 0.12);
      animation: spin 35s linear infinite reverse;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    /* Glow halo */
    .photo-glow {
      position: absolute;
      inset: -30px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(139, 35, 66, 0.5) 0%, transparent 70%);
      animation: blobPulse 4s ease-in-out infinite;
    }

    .profile-img-wrap {
      position: relative;
      width: 250px;
      height: 250px;
    }

    .profile-img-wrap img {
      width: 250px;
      height: 250px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid rgba(255, 215, 180, 0.45);
      box-shadow:
        0 0 30px rgba(255, 215, 180, 0.25),
        0 0 70px rgba(139, 30, 63, 0.55);
      transition: 0.4s;
      position: relative;
      z-index: 1;
    }

    .profile-img-wrap img:hover {
      transform: scale(1.04);
      box-shadow:
        0 0 45px rgba(255, 215, 180, 0.45),
        0 0 90px rgba(139, 30, 63, 0.8);
    }

    /* Available badge */
    .badge-available {
      position: absolute;
      bottom: 8px;
      right: -10px;
      background: rgba(15, 30, 15, 0.9);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(37, 211, 102, 0.4);
      border-radius: 50px;
      padding: 7px 14px;
      font-size: 12px;
      color: #4ade80;
      display: flex;
      align-items: center;
      gap: 7px;
      z-index: 3;
      white-space: nowrap;
    }

    .badge-available .pulse {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #4ade80;
      box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.6);
      animation: pingGreen 1.5s infinite;
    }

    @keyframes pingGreen {
      0% {
        box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7);
      }

      70% {
        box-shadow: 0 0 0 8px rgba(74, 222, 128, 0);
      }

      100% {
        box-shadow: 0 0 0 0 rgba(74, 222, 128, 0);
      }
    }

    /* Social icon strip */
    .social-strip {
      position: absolute;
      left: -52px;
      top: 50%;
      transform: translateY(-50%);
      display: flex;
      flex-direction: column;
      gap: 12px;
      z-index: 3;
    }

    .social-icon {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.06);
      border: 1px solid rgba(255, 255, 255, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffd7b4;
      font-size: 17px;
      text-decoration: none;
      transition: 0.3s;
    }

    .social-icon:hover {
      background: rgba(255, 215, 180, 0.15);
      transform: translateX(-4px) scale(1.1);
      box-shadow: 0 4px 15px rgba(255, 215, 180, 0.2);
      color: white;
    }

    /* ─── FADE IN ANIMATIONS ─── */
    @keyframes fadeSlideDown {
      from {
        opacity: 0;
        transform: translateY(24px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* ─── TITLE WELCOME ─── */
    .title {
      margin-bottom: 10px;
      opacity: 0;
      animation: fadeSlideDown 0.5s 0s ease forwards;
    }

    .title h1 {
      font-family: 'Syne', sans-serif;
      font-size: 14px;
      letter-spacing: 5px;
      text-transform: uppercase;
      color: rgba(255, 215, 180, 0.5);
      font-weight: 700;
    }

    /* ─── KEEP REST OF PAGE STYLES ─── */
    .section-title {
      margin-bottom: 25px;
      color: #ffd7b4;
      font-size: 32px;
    }

    .about-box {
      display: grid;
      grid-template-columns: 1fr;
      gap: 30px;
      margin-bottom: 70px;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(25px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 24px;
      padding: 30px;
      transition: 0.4s;
    }

    .glass-card:hover {
      transform: translateY(-8px) scale(1.01);
      background: rgba(255, 255, 255, 0.08);
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.4), 0 0 25px rgba(255, 215, 180, 0.15);
      border: 1px solid rgba(255, 215, 180, 0.2);
    }

    .glass-card p {
      line-height: 1.8;
      opacity: 0.9;
    }

    .mini-title {
      color: #ffd7b4;
      margin-bottom: 15px;
      font-size: 22px;
    }

    .skills {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-top: 20px;
      margin-bottom: 25px;
    }

    .skill {
      padding: 10px 16px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.1);
      transition: 0.3s;
    }

    .skill:hover {
      transform: translateY(-3px);
      background: rgba(255, 255, 255, 0.12);
      box-shadow: 0 5px 20px rgba(255, 215, 180, 0.15);
    }

    .project-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px;
      margin-top: 30px;
    }

    .project-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(25px);
      border-radius: 24px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      overflow: hidden;
      transition: 0.3s;
    }

    .project-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
    }

    .project-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }

    .project-content {
      padding: 20px;
    }

    .project-content h3 {
      color: #ffd7b4;
      margin-bottom: 10px;
    }

    .tag {
      display: inline-block;
      margin-top: 12px;
      padding: 8px 14px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.08);
      font-size: 13px;
    }

    .experience-list {
      display: flex;
      flex-direction: column;
      gap: 20px;
      margin-top: 25px;
    }

    .experience-item {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 20px;
      transition: 0.3s;
    }

    .experience-item:hover {
      transform: translateY(-4px);
      background: rgba(255, 255, 255, 0.08);
      box-shadow: 0 5px 20px rgba(255, 215, 180, 0.15);
    }

    .experience-item h4 {
      color: #ffd7b4;
      margin-bottom: 5px;
    }

    .anime-card {
      min-width: 260px;
      max-width: 260px;
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(25px);
      border-radius: 32px;
      overflow: hidden;
      border: 1px solid rgba(255, 255, 255, 0.1);
      transition: 0.4s;
      flex-shrink: 0;
    }

    .anime-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 10px 35px rgba(0, 0, 0, 0.5), 0 0 25px rgba(255, 80, 120, 0.25);
    }

    .anime-card img {
      width: 100%;
      height: 320px;
      object-fit: cover;
    }

    .anime-content {
      padding: 20px;
    }

    .anime-content h3 {
      color: #ffd7b4;
      margin-bottom: 10px;
    }

    .anime-content p {
      opacity: 0.8;
      font-size: 14px;
      line-height: 1.7;
    }

    .anime-grid {
      display: flex;
      gap: 25px;
      overflow-x: auto;
      overflow-y: hidden;
      padding: 10px 5px 20px 5px;
      margin-top: 20px;
      margin-bottom: 70px;
      scroll-behavior: smooth;
      scrollbar-width: none;
      -ms-overflow-style: none;
      cursor: grab;
    }

    .anime-grid::-webkit-scrollbar {
      display: none;
    }

    .anime-grid:active {
      cursor: grabbing;
    }

    .music-popup {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.8);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .popup-content {
      width: 80%;
      max-width: 800px;
      background: #111;
      padding: 20px;
      border-radius: 25px;
      position: relative;
    }

    .close-popup {
      position: absolute;
      top: 10px;
      right: 18px;
      font-size: 30px;
      color: white;
      cursor: pointer;
    }

    .project-section {
      margin-top: 60px;
      padding-left: 10px;
    }

    .footer {
      margin-top: 100px;
      padding: 40px 20px;
      text-align: center;
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 30px 30px 0 0;
    }

    .footer h3 {
      color: #ffd7b4;
      font-size: 28px;
      margin-bottom: 10px;
    }

    .footer p {
      opacity: 0.7;
      margin-bottom: 20px;
    }

    .hidden {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 0.8s ease, transform 0.8s ease;
    }

    .show {
      opacity: 1;
      transform: translateY(0);
    }

    /* ─── MOBILE ─── */
    @media (max-width: 768px) {
      .hero {
        flex-direction: column-reverse;
        text-align: center;
        padding: 40px 20px;
        gap: 50px;
      }

      .hero-text h2 {
        font-size: 38px;
      }

      .hero-stats {
        justify-content: center;
      }

      .hero-ctas {
        justify-content: center;
      }

      .social-strip {
        display: none;
      }

      .profile-img-wrap {
        width: 200px;
        height: 200px;
      }

      .profile-img-wrap img {
        width: 200px;
        height: 200px;
      }

      .sidebar {
        width: 90px;
        padding: 20px 10px;
      }

      .sidebar nav a {
        font-size: 11px;
        text-align: center;
        padding: 10px;
      }

      .main-content {
        padding: 20px;
      }

      .title h1 {
        font-size: 12px;
      }
    }
  </style>
</head>

<body>

  <!-- GLOBAL PARTICLE CANVAS -->
  <canvas id="heroCanvas"></canvas>

  <!-- TOGGLE BUTTON -->
  <div class="menu-toggle" id="menuToggle">☰</div>

  <div class="sidebar close" id="sidebar">
    <nav>
      <a href="/home"><i class="bi bi-house-door-fill"></i>Home</a>
      <a href="/education"><i class="bi bi-mortarboard-fill"></i>Education</a>
      <a href="/contact"><i class="bi bi-envelope-fill"></i>Contact</a>
    </nav>
  </div>

  <!-- MAIN -->
  <div class="main-content">

    <!-- WELCOME label (replaced H1) -->
    <div class="title">
      <h1>✦ PORTFOLIO</h1>
    </div>

    <!-- ══ UPGRADED HERO ══ -->
    <section class="hero">

      <!-- LEFT: text -->
      <div class="hero-text">

        <!-- pill -->
        <div class="welcome-pill">
          <span class="dot"></span>
          Welcome to my space
        </div>

        <!-- Name -->
        <h2>
          Hi, I'm
          <span class="hero-name">{{ $profile?->fullname }}</span>
        </h2>
        <div class="name-underline"></div>

        <!-- Typing -->
        <div class="typing-row">
          <span class="typing-arrow">›</span>
          <span id="typing-text"></span><span class="cursor-bar"></span>
        </div>

        <!-- Mini stats -->
        <div class="hero-stats">
          <div class="stat-item">
            <span class="stat-num">3+</span>
            <span class="stat-label">Years exp.</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-item">
            <span class="stat-num">20+</span>
            <span class="stat-label">Projects</span>
          </div>
          <div class="stat-divider"></div>
          <div class="stat-item">
            <span class="stat-num">10+</span>
            <span class="stat-label">Clients</span>
          </div>
        </div>

        <!-- CTAs -->
        <div class="hero-ctas">
          <a class="btn-primary" href="/contact">
            <i class="bi bi-send-fill" style="margin-right:8px;"></i>Let's Talk
          </a>
          <a class="btn-outline" href="#projects">
            <i class="bi bi-folder2-open" style="margin-right:8px;"></i>My Work
          </a>
        </div>

      </div>

      <!-- RIGHT: Photo -->
      <div class="profile-block">

        <!-- Social icon strip on the left of photo -->
        <div class="social-strip">
          <a class="social-icon" href="https://www.instagram.com/anggy.jeaquerjaquez__?igsh=MWR6dzF2dzBsN214bQ=="
            target="_blank"><i class="bi bi-instagram"></i></a>
          <a class="social-icon" href="https://github.com/anggitaanggita985-design" target="_blank"><i
              class="bi bi-github"></i></a>
          <a class="social-icon" href="https://wa.me/628812617329" target="_blank"><i class="bi bi-whatsapp"></i></a>
        </div>

        <div class="profile-img-wrap">
          <div class="photo-glow"></div>
          <div class="orbit-ring-2"></div>
          <div class="orbit-ring"></div>

          <img src="https://i.pinimg.com/originals/8e/9c/f9/8e9cf93f371a8aeb411e540afa7ee4e8.gif" alt="Profile Photo">

          <!-- Available badge -->
          <div class="badge-available">
            <span class="pulse"></span>
            Available for work
          </div>
        </div>

      </div>

    </section>
    <!-- ══ END HERO ══ -->

    <!-- ABOUT -->
    <h2 class="section-title">About Me</h2>

    <div class="about-box">
      <div class="glass-card hidden">
        <p>
          I am a software engineering student with a passion for
          modern technology, particularly web development and
          artificial intelligence.
          I enjoy creating elegant and interactive websites with modern UI design.
        </p>

        <h3 class="mini-title" style="margin-top:25px;">Skills</h3>
        <div class="skills">
          @foreach($skills as $skill)
            <div class="skill">{{ $skill->name }} - {{ $skill->level }}%</div>
          @endforeach
        </div>

        <h3 class="mini-title" style="margin-top:25px;">Experience</h3>
        <div class="experience-list">
          @foreach($experiences as $experience)
            <div class="experience-item">
              <h4>{{ $experience->title }}</h4>
              <p>{{ $experience->company }}</p>
              <small>{{ $experience->description }}</small>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- HOBBY -->
    <h2 class="section-title">My Hobby</h2>

    <h2 class="section-title">Favorite Anime</h2>
    <div class="anime-grid" id="animeGrid">
      @foreach($animes as $anime)
        <div class="anime-card hidden">
          <img src="{{ $anime->image }}">
          <div class="anime-content">
            <h3>{{ $anime->title }}</h3>
            <p>{{ $anime->description }}</p>
          </div>
        </div>
      @endforeach
    </div>

    <h2 class="section-title">Favorite Music</h2>
    <div class="anime-grid" id="musicGrid">
      @foreach($musics as $music)
        <div class="anime-card hidden music-card" data-video="{{ $music->youtube_id }}">
          <img src="{{ $music->image }}">
          <div class="anime-content">
            <h3>{{ $music->title }}</h3>
            <p>{{ $music->description }}</p>
          </div>
        </div>
      @endforeach
    </div>

    <!-- PROJECT -->
    <div class="project-section" id="projects">
      <h2 class="section-title">My Projects</h2>
      <section class="project-list">
        @foreach($projects as $project)
          <div class="project-card hidden">
            <img src="{{ $project->image }}">
            <div class="project-content">
              <h3>{{ $project->title }}</h3>
              <p>{{ $project->description }}</p>
              <div class="tag">{{ $project->technology }}</div>
            </div>
          </div>
        @endforeach
      </section>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
      <h3>Thank You For Visiting My Portfolio!</h3>
      <p>Feel free to reach out to me for collaborations or just to say hi!</p>
      <div>&copy; {{ date('Y') }} {{ $profile?->fullname }}. All rights reserved.</div>
    </footer>

  </div><!-- end .main-content -->

  <!-- MUSIC POPUP -->
  <div class="music-popup" id="musicPopup">
    <div class="popup-content">
      <span class="close-popup">&times;</span>
      <iframe id="youtubePlayer" width="100%" height="315" src="" frameborder="0" allow="autoplay"
        allowfullscreen></iframe>
    </div>
  </div>

  <script>
    /* ── SIDEBAR ── */
    const toggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    toggle.onclick = () => {
      sidebar.classList.toggle('close');
      toggle.innerHTML = sidebar.classList.contains('close') ? '☰' : '✕';
    };

    /* ── TYPING EFFECT ── */
    const texts = [
      "{{ $profile->bio }}",
      "Cyber Security",
      "UI/UX Designer",
      "Full Stack Developer"
    ];
    let idx = 0, charIdx = 0, deleting = false;

    function typeEffect() {
      const cur = texts[idx];
      const display = document.getElementById("typing-text");
      charIdx += deleting ? -1 : 1;
      display.textContent = cur.substring(0, charIdx);
      let speed = deleting ? 55 : 110;
      if (!deleting && charIdx === cur.length) { deleting = true; speed = 1400; }
      else if (deleting && charIdx === 0) { deleting = false; idx = (idx + 1) % texts.length; speed = 450; }
      setTimeout(typeEffect, speed);
    }
    typeEffect();

    /* ── PARTICLE CANVAS ── */
    (function () {
      const canvas = document.getElementById('heroCanvas');
      const hero = canvas.parentElement;
      const ctx = canvas.getContext('2d');
      let W, H, particles = [];

      function resize() {
        W = canvas.width = hero.offsetWidth;
        H = canvas.height = hero.offsetHeight;
      }

      function rand(min, max) { return Math.random() * (max - min) + min; }

      function makeParticle() {
        return {
          x: rand(0, W),
          y: rand(0, H),
          r: rand(1, 2.5),
          vx: rand(-0.3, 0.3),
          vy: rand(-0.5, -0.1),
          alpha: rand(0.2, 0.6)
        };
      }

      function init() {
        resize();
        particles = Array.from({ length: 55 }, makeParticle);
      }

      function draw() {
        ctx.clearRect(0, 0, W, H);
        particles.forEach(p => {
          ctx.beginPath();
          ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
          ctx.fillStyle = `rgba(255,215,180,${p.alpha})`;
          ctx.fill();

          p.x += p.vx;
          p.y += p.vy;
          p.alpha -= 0.0008;

          if (p.y < -5 || p.alpha <= 0) Object.assign(p, makeParticle(), { y: H + 5 });
        });
        requestAnimationFrame(draw);
      }

      window.addEventListener('resize', init);
      init();
      draw();
    })();

    /* ── SCROLL REVEAL ── */
    const observer = new IntersectionObserver(entries => {
      entries.forEach(e => e.target.classList.toggle('show', e.isIntersecting));
    }, { threshold: 0.2 });
    document.querySelectorAll('.hidden').forEach(el => observer.observe(el));

    /* ── DRAG SCROLL ── */
    document.querySelectorAll('.anime-grid').forEach(slider => {
      let isDown = false, startX, scrollLeft;
      slider.addEventListener('mousedown', e => { isDown = true; startX = e.pageX - slider.offsetLeft; scrollLeft = slider.scrollLeft; });
      slider.addEventListener('mouseleave', () => isDown = false);
      slider.addEventListener('mouseup', () => isDown = false);
      slider.addEventListener('mousemove', e => {
        if (!isDown) return;
        e.preventDefault();
        slider.scrollLeft = scrollLeft - (e.pageX - slider.offsetLeft - startX) * 2;
      });
      let touchStartX, touchScrollLeft;
      slider.addEventListener('touchstart', e => { touchStartX = e.touches[0].pageX - slider.offsetLeft; touchScrollLeft = slider.scrollLeft; });
      slider.addEventListener('touchmove', e => { slider.scrollLeft = touchScrollLeft - (e.touches[0].pageX - slider.offsetLeft - touchStartX) * 1.5; });
    });

    /* ── AUTO SCROLL ── */
    window.addEventListener('load', () => {
      document.querySelectorAll('.anime-grid').forEach(slider => {
        let isHover = false;
        function autoMove() {
          if (!isHover) { slider.scrollLeft += 1; if (slider.scrollLeft >= slider.scrollWidth - slider.clientWidth) slider.scrollLeft = 0; }
          requestAnimationFrame(autoMove);
        }
        autoMove();
        slider.addEventListener('mouseenter', () => isHover = true);
        slider.addEventListener('mouseleave', () => isHover = false);
      });
    });

    /* ── MUSIC POPUP ── */
    const popup = document.getElementById('musicPopup');
    const player = document.getElementById('youtubePlayer');
    const closeBtn = document.querySelector('.close-popup');

    document.querySelectorAll('.music-card').forEach(card => {
      card.addEventListener('click', () => {
        player.src = `https://www.youtube.com/embed/${card.getAttribute('data-video')}?autoplay=1`;
        popup.style.display = 'flex';
      });
    });

    closeBtn.addEventListener('click', () => { popup.style.display = 'none'; player.src = ''; });
    popup.addEventListener('click', e => { if (e.target === popup) { popup.style.display = 'none'; player.src = ''; } });
  </script>

</body>

</html>