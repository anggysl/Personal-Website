<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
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
    }


    /* SIDEBAR */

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

    /* MAIN */

    .main-content {
      padding: 40px;
      transition: 0.4s;
    }

    /* TOGGLE BUTTON */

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

    /* TITLE */

    .title {
      margin-bottom: 40px;
    }

    .title h1 {
      font-size: 48px;
      color: #ffd7b4;

      text-shadow:
        0 0 10px rgba(255, 215, 180, 0.5),
        0 0 20px rgba(255, 215, 180, 0.3);
    }

    /* HERO */

    .hero {
      display: flex;
      justify-content: center;
      align-items: center;

      gap: 120px;

      margin-bottom: 70px;

      padding-left: 80px;
      padding-right: 180px;
    }

    .hero-text {
      flex: 1;

      max-width: 600px;
    }

    .hero-text h2 {
      font-size: 56px;
      line-height: 1.2;

      margin-bottom: 18px;
    }

    .hero-text span {
      color: #ffd7b4;

      text-shadow:
        0 0 10px rgba(255, 215, 180, 0.5),
        0 0 20px rgba(255, 215, 180, 0.3);
    }

    .hero-text p {
      font-size: 20px;

      opacity: 0.85;

      color: #ffffff;
    }

    .profile-img {
      flex-shrink: 0;
    }

    .profile-img img {
      width: 240px;
      height: 240px;

      object-fit: cover;
      border-radius: 50%;

      border: 4px solid rgba(255, 215, 180, 0.5);

      box-shadow:
        0 0 25px rgba(255, 215, 180, 0.3),
        0 0 60px rgba(139, 30, 63, 0.6);

      transition: 0.4s;
    }

    .profile-img img:hover {
      transform: scale(1.05);

      box-shadow:
        0 0 35px rgba(255, 215, 180, 0.5),
        0 0 80px rgba(139, 30, 63, 0.8);
    }

    /* TYPING EFFECT */

    #typing-text {
      color: #ffd7b4;

      text-shadow:
        0 0 5px rgba(255, 215, 180, 0.6),
        0 0 10px rgba(255, 215, 180, 0.5),
        0 0 20px rgba(139, 30, 63, 0.6);

      background: linear-gradient(90deg,
          #ffd7b4,
          #ff4b2b,
          #ffd7b4);

      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;

      animation: glowPulse 2s infinite;
    }

    @keyframes glowPulse {

      0% {
        text-shadow:
          0 0 5px rgba(255, 215, 180, 0.5),
          0 0 10px rgba(255, 215, 180, 0.4),
          0 0 20px rgba(139, 30, 63, 0.5);
      }

      50% {
        text-shadow:
          0 0 10px rgba(255, 215, 180, 0.8),
          0 0 20px rgba(255, 215, 180, 0.7),
          0 0 40px rgba(139, 30, 63, 0.8);
      }

      100% {
        text-shadow:
          0 0 5px rgba(255, 215, 180, 0.5),
          0 0 10px rgba(255, 215, 180, 0.4),
          0 0 20px rgba(139, 30, 63, 0.5);
      }
    }

    /* SECTION */

    .section-title {
      margin-bottom: 25px;
      color: #ffd7b4;
      font-size: 32px;
    }

    /* ABOUT */

    .about-box {
      display: grid;
      grid-template-columns: 1fr 1fr;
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

    /* HOVER ABOUT CARD */

    .glass-card:hover {
      transform: translateY(-8px) scale(1.01);

      background: rgba(255, 255, 255, 0.08);

      box-shadow:
        0 10px 35px rgba(0, 0, 0, 0.4),
        0 0 25px rgba(255, 215, 180, 0.15);

      border: 1px solid rgba(255, 215, 180, 0.2);
    }

    .glass-card p {
      line-height: 1.8;
      opacity: 0.9;
    }

    /* SUB TITLE */

    .mini-title {
      color: #ffd7b4;
      margin-bottom: 15px;
      font-size: 22px;
    }

    /* SKILL */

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

      box-shadow:
        0 5px 20px rgba(255, 215, 180, 0.15);
    }

    /* PROJECT */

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

      box-shadow:
        0 10px 30px rgba(0, 0, 0, 0.4);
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

    /* EXPERIENCE */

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

      box-shadow:
        0 5px 20px rgba(255, 215, 180, 0.15);
    }

    .experience-item h4 {
      color: #ffd7b4;
      margin-bottom: 5px;
    }

    /* FOOTER */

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


    /* SCROLL ANIMATION */

    .hidden {
      opacity: 0;

      transform: translateY(50px);

      transition:
        opacity 0.8s ease,
        transform 0.8s ease;
    }

    .show {
      opacity: 1;

      transform: translateY(0);
    }

    .about-box {
      display: grid;
      grid-template-columns: 1fr;
      gap: 30px;
      margin-bottom: 70px;
    }

    /* ANIME SECTION */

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

    .anime-section,
    .music-section,
    .project-section {
      margin-top: 60px;
      padding-left: 10px;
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

    .anime-card:hover {
      transform: translateY(-8px) scale(1.02);

      box-shadow:
        0 10px 35px rgba(0, 0, 0, 0.5),
        0 0 25px rgba(255, 80, 120, 0.25);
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

    .music-popup{
  position: fixed;
  inset: 0;

  background: rgba(0,0,0,0.8);

  display: none;

  justify-content: center;
  align-items: center;

  z-index: 9999;
}

.popup-content{
  width: 80%;
  max-width: 800px;

  background: #111;

  padding: 20px;

  border-radius: 25px;

  position: relative;
}

.close-popup{
  position: absolute;
  top: 10px;
  right: 18px;

  font-size: 30px;

  color: white;

  cursor: pointer;
}
    /* MOBILE */

    @media(max-width:768px) {

      .hero {
        flex-direction: column-reverse;
        text-align: center;
      }

      .hero-text h2 {
        font-size: 36px;
      }

      .profile-img img {
        width: 180px;
        height: 180px;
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
        margin-left: 90px;
        padding: 20px;
      }

      .about-box {
        grid-template-columns: 1fr;
      }

      .title h1 {
        font-size: 32px;
      }

      .hero h2 {
        font-size: 28px;
      }


    }
  </style>
</head>

<body>

  <!-- TOGGLE BUTTON -->

  <div class="menu-toggle">
    ☰
  </div>

  <div class="sidebar close">

    <nav>
      <nav>

        <a href="/home">
          <i class="bi bi-house-door-fill"></i>
          Home
        </a>

        <a href="/education">
          <i class="bi bi-mortarboard-fill"></i>
          Education
        </a>

        <a href="/contact">
          <i class="bi bi-envelope-fill"></i>
          Contact
        </a>

      </nav>
    </nav>

  </div>
  <!-- MAIN -->

  <div class="main-content">

    <div class="title">
      <h1>WELCOME !</h1>
    </div>

    <!-- HERO -->

    <section class="hero">

      <div class="hero-text">

        <h2>
          Hi! I Am
          <span>{{ $profile->fullname }}</span>
        </h2>

        <p>
          <span id="typing-text"></span>
        </p>

      </div>

      <div class="profile-img">

        <img src="https://i.pinimg.com/originals/8e/9c/f9/8e9cf93f371a8aeb411e540afa7ee4e8.gif">

      </div>

    </section>

    <!-- ABOUT -->

    <h2 class="section-title">
      About Me
    </h2>

    <div class="about-box">

      <!-- MAIN CARD -->

      <div class="glass-card hidden">

        <p>
          I am a software engineering student with a passion for
          modern technology, particularly web development and
          artificial intelligence.
          I enjoy creating elegant and interactive websites with
          modern UI design.
        </p>

        <!-- SKILLS -->

        <h3 class="mini-title" style="margin-top:25px;">
          Skills
        </h3>

        <div class="skills">

          @foreach($skills as $skill)

            <div class="skill">
              {{ $skill->name }} - {{ $skill->level }}%
            </div>

          @endforeach

        </div>

        <!-- EXPERIENCE -->

        <h3 class="mini-title" style="margin-top:25px;">
          Experience
        </h3>

        <div class="experience-list">

          @foreach($experiences as $experience)

            <div class="experience-item">

              <h4>{{ $experience->title }}</h4>

              <p>{{ $experience->company }}</p>

              <small>
                {{ $experience->description }}
              </small>

            </div>

          @endforeach

        </div>

      </div>

    </div>

    <!-- HOBBY SECTION -->

    <h2 class="section-title">
      My Hobby
    </h2>

    <!-- FAVORITE ANIME -->

    <div class="anime-section">

      <h2 class="section-title">
        Favorite Anime
      </h2>

      <div class="anime-grid">

        <!-- ANIME 1 -->

        <div class="anime-card hidden">

          <img src="https://wallpapercave.com/wp/wp9429447.jpg">

          <div class="anime-content">

            <h3>Solo Leveling</h3>

            <p>
              Action fantasy anime with overpowered main character.
            </p>

          </div>

        </div>

        <!-- ANIME 2 -->

        <div class="anime-card hidden">

          <img src="https://wallpapercave.com/wp/wp8439573.jpg">

          <div class="anime-content">

            <h3>Attack On Titan</h3>

            <p>
              Dark fantasy anime with insane plot twists.
            </p>

          </div>

        </div>

        <!-- ANIME 3 -->

        <div class="anime-card hidden">

          <img src="https://wallpapercave.com/wp/wp12272689.jpg">

          <div class="anime-content">

            <h3>Cyberpunk Edgerunners</h3>

            <p>
              Futuristic cyberpunk anime with neon vibes.
            </p>

          </div>

        </div>

        <!-- ANIME 4 -->

        <div class="anime-card hidden">

          <img src="https://wallpapercave.com/wp/wp11741355.jpg">

          <div class="anime-content">

            <h3>Jujutsu Kaisen</h3>

            <p>
              Modern action anime with amazing animation.
            </p>

          </div>

        </div>

        <!-- ANIME 5 -->

        <div class="anime-card hidden">

          <img src="https://i.pinimg.com/736x/0b/a1/2b/0ba12b80a3492d921cc335b1e68638d2.jpg">

          <div class="anime-content">

            <h3>Gachiakuta</h3>

            <p>
              Stylish dark action manga with unique world design.
            </p>

          </div>

        </div>

      </div>

    </div>

    <!-- FAVORITE MUSIC -->

<div class="music-section">

  <h2 class="section-title">
    Favorite Music
  </h2>

  <div class="anime-grid">

    <!-- MUSIC 1 -->

    <div class="anime-card hidden music-card"
     data-video="RDPhUDJ2aXnfo">

  <img src="https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f">

  <div class="anime-content">

    <h3>HIKARI</h3>

    <p>
      Aggressive cyberpunk gaming vibes music.
    </p>

  </div>

</div>

    <!-- MUSIC 2 -->

    <div class="anime-card hidden">

      <img src="https://images.unsplash.com/photo-1511379938547-c1f69419868d">

      <div class="anime-content">

        <h3>Lofi</h3>

        <p>
          Relaxing music for coding and studying.
        </p>

      </div>

    </div>

    <!-- MUSIC 3 -->

    <div class="anime-card hidden">

      <img src="https://images.unsplash.com/photo-1507838153414-b4b713384a76">

      <div class="anime-content">

        <h3>Electronic</h3>

        <p>
          Futuristic energetic electronic sounds.
        </p>

      </div>

    </div>

    <!-- MUSIC 4 -->

    <div class="anime-card hidden">

      <img src="https://images.unsplash.com/photo-1494232410401-ad00d5433cfa">

      <div class="anime-content">

        <h3>Nightcore</h3>

        <p>
          Fast upbeat remix songs for gaming sessions.
        </p>

      </div>

    </div>

  </div>

</div>
    <!-- PROJECT -->

    <div class="project-section">

      <h2 class="section-title">
        My Projects
      </h2>

      <section class="project-list">

        @foreach($projects as $project)

          <div class="project-card hidden">

            <img src="{{ $project->image }}">

            <div class="project-content">

              <h3>{{ $project->title }}</h3>

              <p>{{ $project->description }}</p>

              <div class="tag">
                {{ $project->technology }}
              </div>

            </div>

          </div>

        @endforeach

      </section>

    </div>

    <!-- FOOTER -->

    <footer class="footer">

      <h3>Thank You For Visiting My Portfolio!</h3>

      <p>
        Feel free to reach out to me for collaborations or just to say hi!
      </p>

      <div>
        &copy; {{ date('Y') }} {{ $profile->fullname }}. All rights reserved.
      </div>

    </footer>

  </div>

  <script>
    /* SIDEBAR TOGGLE */

    const toggle = document.querySelector('.menu-toggle');
    const sidebar = document.querySelector('.sidebar');

    toggle.onclick = () => {

      sidebar.classList.toggle('close');

      if (sidebar.classList.contains('close')) {

        toggle.innerHTML = '☰';

      } else {

        toggle.innerHTML = '✕';
      }
    };

    /* TYPING EFFECT */

    const texts = [
      "{{ $profile->bio }}",
      "Cyber Security",
      "UI/UX Designer"
    ];

    let index = 0;
    let charIndex = 0;
    let isDeleting = false;

    function typeEffect() {

      const currentText = texts[index];

      const display =
        document.getElementById("typing-text");

      if (isDeleting) {

        charIndex--;

      } else {

        charIndex++;
      }

      display.textContent =
        currentText.substring(0, charIndex);

      let speed =
        isDeleting ? 60 : 120;

      if (
        !isDeleting &&
        charIndex === currentText.length
      ) {

        isDeleting = true;

        speed = 1200;

      } else if (
        isDeleting &&
        charIndex === 0
      ) {

        isDeleting = false;

        index =
          (index + 1) % texts.length;

        speed = 500;
      }

      setTimeout(typeEffect, speed);
    }

    typeEffect();

    /* SCROLL ANIMATION */

    const hiddenElements =
      document.querySelectorAll('.hidden');

    const observer =
      new IntersectionObserver((entries) => {

        entries.forEach((entry) => {

          if (entry.isIntersecting) {

            entry.target.classList.add('show');

          } else {

            entry.target.classList.remove('show');
          }

        });

      }, {
        threshold: 0.2
      });

    hiddenElements.forEach((el) => {
      observer.observe(el);
    });

    /* DRAG SCROLL ANIME CARD */

const sliders = document.querySelectorAll('.anime-grid');

sliders.forEach((slider) => {

  let isDown = false;
  let startX;
  let scrollLeft;

  slider.addEventListener('mousedown', (e) => {

    isDown = true;

    slider.classList.add('active');

    startX = e.pageX - slider.offsetLeft;

    scrollLeft = slider.scrollLeft;
  });

  slider.addEventListener('mouseleave', () => {

    isDown = false;
  });

  slider.addEventListener('mouseup', () => {

    isDown = false;
  });

  slider.addEventListener('mousemove', (e) => {

    if (!isDown) return;

    e.preventDefault();

    const x = e.pageX - slider.offsetLeft;

    const walk = (x - startX) * 2;

    slider.scrollLeft = scrollLeft - walk;
  });

});

window.addEventListener('load', () => {

  const sliders = document.querySelectorAll('.anime-grid');

  sliders.forEach((slider) => {

    let isHover = false;

    function autoMove() {

      if (!isHover) {

        slider.scrollLeft += 1;

        /* kalau sudah sampai ujung */
        if (
          slider.scrollLeft >=
          slider.scrollWidth - slider.clientWidth
        ) {

          /* balik ke awal */
          slider.scrollLeft = 0;
        }
      }

      requestAnimationFrame(autoMove);
    }

    autoMove();

    slider.addEventListener('mouseenter', () => {
      isHover = true;
    });

    slider.addEventListener('mouseleave', () => {
      isHover = false;
    });

  });

});

  /* YOUTUBE MUSIC PLAYER */

const musicCards =
  document.querySelectorAll('.music-card');

const popup =
  document.getElementById('musicPopup');

const player =
  document.getElementById('youtubePlayer');

const closeBtn =
  document.querySelector('.close-popup');

musicCards.forEach((card) => {

  card.addEventListener('click', () => {

    const videoId =
      card.getAttribute('data-video');

    player.src =
      `https://www.youtube.com/embed/${videoId}?autoplay=1`;

    popup.style.display = 'flex';

  });

});

closeBtn.addEventListener('click', () => {

  popup.style.display = 'none';

  player.src = '';

});
  </script>

  <!-- MUSIC POPUP -->

<div class="music-popup" id="musicPopup">

  <div class="popup-content">

    <span class="close-popup">&times;</span>

    <iframe
      id="youtubePlayer"
      width="100%"
      height="315"
      src=""
      frameborder="0"
      allow="autoplay"
      allowfullscreen>
    </iframe>

  </div>

</div>
</body>

</html>