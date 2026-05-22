<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact – Portfolio</title>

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
            overflow-x: hidden;
        }

        /* ── SIDEBAR ── */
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

        /* ── TOGGLE BUTTON ── */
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

        /* ── MAIN CONTENT ── */
        .main-content {
            padding: 60px;
            max-width: 1200px;
            margin: auto;
        }

        .title h1 {
            font-size: 48px;
            color: #ffd7b4;
            margin-bottom: 50px;
            text-shadow:
                0 0 10px rgba(255, 215, 180, 0.5),
                0 0 20px rgba(255, 215, 180, 0.3);
        }

        /* ── CONTACT WRAPPER ── */
        .contact-wrapper {
            display: flex;
            gap: 40px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        /* ── PROFILE CARD ── */
        .profile-card {
            flex: 0 0 auto;
            width: 280px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 28px;
            padding: 36px 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            transition: 0.4s;
            opacity: 0;
            transform: translateY(40px);
            animation: fadeUp 0.7s 0.1s ease forwards;
        }

        .profile-card:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow:
                0 12px 40px rgba(0, 0, 0, 0.5),
                0 0 30px rgba(255, 215, 180, 0.15);
            border-color: rgba(255, 215, 180, 0.25);
        }

        .profile-avatar {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 215, 180, 0.5);
            box-shadow:
                0 0 25px rgba(255, 215, 180, 0.3),
                0 0 60px rgba(139, 30, 63, 0.6);
            transition: 0.4s;
        }

        .profile-avatar:hover {
            transform: scale(1.07);
            box-shadow:
                0 0 35px rgba(255, 215, 180, 0.55),
                0 0 80px rgba(139, 30, 63, 0.8);
        }

        .profile-name {
            font-size: 20px;
            font-weight: 700;
            color: #ffd7b4;
            text-align: center;
            text-shadow:
                0 0 8px rgba(255, 215, 180, 0.4);
        }

        .profile-role {
            font-size: 13px;
            opacity: 0.7;
            text-align: center;
            line-height: 1.5;
        }

        .divider {
            width: 100%;
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 4px 0;
        }

        /* ── SOCIAL LINKS ── */
        .socials {
            display: flex;
            flex-direction: column;
            gap: 14px;
            width: 100%;
        }

        .social-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 18px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffd7b4;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .social-link::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: 0.3s;
            border-radius: 16px;
        }

        .social-link:hover {
            transform: translateX(6px);
            color: white;
            border-color: rgba(255, 215, 180, 0.3);
        }

        /* Per-platform accent colours */
        .social-link.instagram:hover {
            background: rgba(225, 48, 108, 0.18);
            box-shadow: 0 0 20px rgba(225, 48, 108, 0.25);
        }

        .social-link.whatsapp:hover {
            background: rgba(37, 211, 102, 0.15);
            box-shadow: 0 0 20px rgba(37, 211, 102, 0.2);
        }

        .social-link.github:hover {
            background: rgba(200, 200, 200, 0.12);
            box-shadow: 0 0 20px rgba(200, 200, 200, 0.15);
        }

        .social-link i {
            font-size: 22px;
            flex-shrink: 0;
        }

        .social-link .link-label {
            display: flex;
            flex-direction: column;
        }

        .social-link .link-label span {
            font-size: 11px;
            opacity: 0.55;
            font-weight: 300;
        }

        /* ── CONTACT FORM CARD ── */
        .form-card {
            flex: 1;
            min-width: 280px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 28px;
            padding: 36px 32px;
            opacity: 0;
            transform: translateY(40px);
            animation: fadeUp 0.7s 0.25s ease forwards;
            transition: 0.4s;
        }

        .form-card:hover {
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.4), 0 0 25px rgba(255, 215, 180, 0.1);
        }

        .form-card h2 {
            font-size: 24px;
            color: #ffd7b4;
            margin-bottom: 8px;
        }

        .form-card .sub {
            font-size: 14px;
            opacity: 0.6;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            color: #ffd7b4;
            margin-bottom: 8px;
            opacity: 0.85;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
            resize: none;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            opacity: 0.4;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: rgba(255, 215, 180, 0.45);
            background: rgba(255, 255, 255, 0.09);
            box-shadow: 0 0 18px rgba(255, 215, 180, 0.1);
        }

        .send-btn {
            width: 100%;
            padding: 15px;
            border-radius: 16px;
            border: none;
            background: linear-gradient(135deg, #8b2342, #c94060);
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.5px;
            transition: 0.35s;
            position: relative;
            overflow: hidden;
        }

        .send-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 215, 180, 0.15), transparent);
            opacity: 0;
            transition: 0.3s;
        }

        .send-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(139, 35, 66, 0.6), 0 0 20px rgba(255, 215, 180, 0.2);
        }

        .send-btn:hover::after {
            opacity: 1;
        }

        .send-btn:active {
            transform: translateY(0);
        }

        /* ── TOAST ── */
        .toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            background: rgba(20, 5, 10, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 215, 180, 0.3);
            color: #ffd7b4;
            padding: 14px 28px;
            border-radius: 50px;
            font-size: 14px;
            z-index: 9999;
            transition: 0.45s cubic-bezier(.22, 1, .36, 1);
            pointer-events: none;
        }

        .toast.show {
            transform: translateX(-50%) translateY(0);
        }

        /* ── FLOATING PARTICLES (decorative) ── */
        .particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 215, 180, 0.07);
            animation: float linear infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(110vh) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-10vh) rotate(720deg);
                opacity: 0;
            }
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── FOOTER ── */
        .footer {
            width: 100%;
            margin-top: 150px;
            padding: 40px 20px;
            text-align: center;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 30px 30px 0 0;
        }

        .footer h3 {
            color: #ffd7b4;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .footer p {
            opacity: 0.65;
            font-size: 14px;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .main-content {
                padding: 30px 20px;
            }

            .title h1 {
                font-size: 32px;
            }

            .contact-wrapper {
                flex-direction: column;
            }

            .profile-card {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- Decorative floating particles -->
    <div class="particles" id="particles"></div>

    <!-- TOGGLE BUTTON -->
    <div class="menu-toggle" id="menuToggle">☰</div>

    <!-- SIDEBAR -->
    <div class="sidebar close" id="sidebar">
        <nav>
            <a href="/home">
                <i class="bi bi-house-door-fill"></i>Home
            </a>
            <a href="/education">
                <i class="bi bi-mortarboard-fill"></i>Education
            </a>
            <a href="/contact">
                <i class="bi bi-envelope-fill"></i>Contact
            </a>
        </nav>
    </div>

    <!-- MAIN -->
    <div class="main-content">

        <div class="title">
            <h1>Contact Me</h1>
        </div>

        <div class="contact-wrapper">

            <!-- ── PROFILE CARD ── -->
            <div class="profile-card">

                <img class="profile-avatar"
                    src="https://i.pinimg.com/originals/8e/9c/f9/8e9cf93f371a8aeb411e540afa7ee4e8.gif"
                    alt="Profile Photo">

                <div class="profile-name">{{ $profile?->fullname }}</div>

                <div class="profile-role">
                    Software Engineering Student<br>
                    Web Developer &amp; UI/UX Designer
                </div>

                <div class="divider"></div>

                <!-- SOCIAL LINKS -->
                <div class="socials">

                    <!-- Instagram -->
                    <a class="social-link instagram" href="https://www.instagram.com/anggy.jeaquerjaquez__?igsh=MWR6dzF2dzBsN214bQ==" target="_blank"
                        rel="noopener noreferrer">
                        <i class="bi bi-instagram"></i>
                        <div class="link-label">
                            Instagram
                            <span>@anggy_jeaquerjaquez</span>
                        </div>
                        <i class="bi bi-arrow-up-right" style="margin-left:auto;font-size:14px;opacity:0.5;"></i>
                    </a>

                    <!-- WhatsApp -->
                    <a class="social-link whatsapp" href="https://wa.me/628812617329" target="_blank"
                        rel="noopener noreferrer">
                        <i class="bi bi-whatsapp"></i>
                        <div class="link-label">
                            WhatsApp
                            <span>+62 881-2617-329</span>
                        </div>
                        <i class="bi bi-arrow-up-right" style="margin-left:auto;font-size:14px;opacity:0.5;"></i>
                    </a>

                    <!-- GitHub -->
                    <a class="social-link github" href="https://github.com/anggitaanggita985-design" target="_blank"
                        rel="noopener noreferrer">
                        <i class="bi bi-github"></i>
                        <div class="link-label">
                            GitHub
                            <span>github.com/anggy</span>
                        </div>
                        <i class="bi bi-arrow-up-right" style="margin-left:auto;font-size:14px;opacity:0.5;"></i>
                    </a>

                </div>
            </div>

            <!-- ── CONTACT FORM ── -->
            <div class="form-card">
                <h2>Send a Message</h2>
                <p class="sub">I'll get back to you as soon as possible !</p>

                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" id="inputName" placeholder="e.g. John Doe">
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="inputEmail" placeholder="yourmail@example.com">
                </div>

                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" id="inputSubject" placeholder="What's this about?">
                </div>

                <div class="form-group">
                    <label>Message</label>
                    <textarea id="inputMessage" rows="5" placeholder="Write your message here..."></textarea>
                </div>

                <button class="send-btn" id="sendBtn">
                    <i class="bi bi-send-fill" style="margin-right:8px;"></i>Send Message
                </button>
            </div>

        </div><!-- end .contact-wrapper -->

        <!-- FOOTER -->
        <footer class="footer">
            <h3>Thank You For Visiting My Portfolio!</h3>
            <p>&copy; 2025 {{ $profile?->fullname }}. All rights reserved.</p>
        </footer>

    </div><!-- end .main-content -->

    <!-- TOAST -->
    <div class="toast" id="toast">✅ Message sent successfully!</div>

    <script>
        /* ── SIDEBAR TOGGLE ── */
        const toggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        toggle.onclick = () => {
            sidebar.classList.toggle('close');
            toggle.innerHTML = sidebar.classList.contains('close') ? '☰' : '✕';
        };

        /* ── PARTICLES ── */
        const container = document.getElementById('particles');
        const count = 18;

        for (let i = 0; i < count; i++) {
            const p = document.createElement('div');
            p.classList.add('particle');

            const size = Math.random() * 28 + 8;
            p.style.cssText = `
        width: ${size}px;
        height: ${size}px;
        left: ${Math.random() * 100}%;
        animation-duration: ${Math.random() * 18 + 12}s;
        animation-delay: ${Math.random() * -20}s;
      `;

            container.appendChild(p);
        }

        /* ── SEND BUTTON (demo – wire up to backend as needed) ── */
        const sendBtn = document.getElementById('sendBtn');
        const toast = document.getElementById('toast');

        sendBtn.addEventListener('click', () => {
            const name = document.getElementById('inputName').value.trim();
            const email = document.getElementById('inputEmail').value.trim();
            const subject = document.getElementById('inputSubject').value.trim();
            const message = document.getElementById('inputMessage').value.trim();

            if (!name || !email || !message) {
                showToast('⚠️ Please fill in Name, Email, and Message.', true);
                return;
            }

            /* Replace this block with a real fetch/POST to your backend */
            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="bi bi-hourglass-split" style="margin-right:8px;"></i>Sending…';

            setTimeout(() => {
                document.getElementById('inputName').value = '';
                document.getElementById('inputEmail').value = '';
                document.getElementById('inputSubject').value = '';
                document.getElementById('inputMessage').value = '';

                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="bi bi-send-fill" style="margin-right:8px;"></i>Send Message';

                showToast('✅ Message sent successfully!');
            }, 1200);
        });

        function showToast(msg, isError = false) {
            toast.textContent = msg;
            toast.style.borderColor = isError
                ? 'rgba(255,100,100,0.4)'
                : 'rgba(255,215,180,0.3)';
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }
    </script>

</body>

</html>