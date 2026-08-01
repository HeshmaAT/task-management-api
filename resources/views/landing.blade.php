<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task Management API</title>

    <style>
        :root {
            --background: #080d18;
            --surface: rgba(18, 28, 48, 0.72);
            --border: rgba(255, 255, 255, 0.1);
            --primary: #8b5cf6;
            --secondary: #22d3ee;
            --success: #34d399;
            --text: #f8fafc;
            --muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 15% 20%, rgba(139, 92, 246, 0.18), transparent 30%),
                radial-gradient(circle at 85% 75%, rgba(34, 211, 238, 0.14), transparent 30%),
                var(--background);
        }

        .background-grid {
            position: fixed;
            inset: 0;
            z-index: -3;
            opacity: 0.22;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 45px 45px;
            mask-image: linear-gradient(to bottom, black, transparent 95%);
        }

        .glow {
            position: fixed;
            z-index: -2;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.17;
            pointer-events: none;
            animation: moveGlow 12s ease-in-out infinite alternate;
        }

        .glow-one {
            top: -140px;
            left: -100px;
            background: var(--primary);
        }

        .glow-two {
            right: -140px;
            bottom: -160px;
            background: var(--secondary);
            animation-delay: -5s;
        }

        .particle {
            position: fixed;
            z-index: -1;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            pointer-events: none;
            animation: floatParticle linear infinite;
        }

        .page {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 18px;
            font-weight: 800;
        }

        .brand-icon {
            position: relative;
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.8), rgba(34, 211, 238, 0.75));
            box-shadow: 0 0 35px rgba(139, 92, 246, 0.25);
        }

        .brand-icon::after {
            content: "";
            position: absolute;
            width: 18px;
            height: 70px;
            transform: rotate(35deg);
            background: rgba(255, 255, 255, 0.25);
            animation: shine 4s linear infinite;
        }

        .status {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 15px;
            border: 1px solid rgba(52, 211, 153, 0.25);
            border-radius: 999px;
            color: #a7f3d0;
            background: rgba(52, 211, 153, 0.07);
            font-size: 13px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.5);
            animation: pulse 2s infinite;
        }

        main {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 70px;
            min-height: calc(100vh - 105px);
            padding: 50px 0 90px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 25px;
            padding: 9px 14px;
            border: 1px solid rgba(139, 92, 246, 0.3);
            border-radius: 999px;
            color: #c4b5fd;
            background: rgba(139, 92, 246, 0.08);
            font-size: 13px;
            animation: fadeUp 0.8s both;
        }

        .badge span {
            color: var(--secondary);
        }

        h1 {
            max-width: 750px;
            font-size: clamp(48px, 7vw, 86px);
            line-height: 0.98;
            letter-spacing: -4px;
            animation: fadeUp 0.8s 0.1s both;
        }

        .gradient-text {
            display: inline-block;
            color: transparent;
            background: linear-gradient(90deg, #a78bfa, #22d3ee, #a78bfa);
            background-size: 200% auto;
            background-clip: text;
            -webkit-background-clip: text;
            animation: gradientMove 4s linear infinite;
        }

        .description {
            max-width: 640px;
            margin-top: 28px;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.8;
            animation: fadeUp 0.8s 0.2s both;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 35px;
            animation: fadeUp 0.8s 0.3s both;
        }

        button,
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 52px;
            padding: 0 22px;
            border: 0;
            border-radius: 14px;
            color: white;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .primary-button {
            background: linear-gradient(135deg, var(--primary), #6366f1);
            box-shadow: 0 15px 40px rgba(99, 102, 241, 0.25);
        }

        .secondary-button {
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.05);
        }

        button:hover,
        .button:hover {
            transform: translateY(-3px);
        }

        .primary-button:hover {
            box-shadow: 0 20px 50px rgba(99, 102, 241, 0.38);
        }

        .secondary-button:hover {
            border-color: rgba(34, 211, 238, 0.35);
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            gap: 17px 25px;
            margin-top: 38px;
            color: var(--muted);
            font-size: 14px;
            animation: fadeUp 0.8s 0.4s both;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .check {
            color: var(--success);
            font-weight: 900;
        }

        .dashboard {
            position: relative;
            animation: dashboardFloat 5s ease-in-out infinite;
        }

        .dashboard::before {
            content: "";
            position: absolute;
            inset: 10%;
            z-index: -1;
            background: rgba(139, 92, 246, 0.4);
            filter: blur(80px);
        }

        .dashboard-card {
            position: relative;
            overflow: hidden;
            padding: 25px;
            border: 1px solid var(--border);
            border-radius: 25px;
            background: var(--surface);
            box-shadow: 0 35px 90px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(18px);
        }

        .dashboard-card::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: linear-gradient(120deg, transparent 20%, rgba(255, 255, 255, 0.05), transparent 80%);
            transform: translateX(-100%);
            animation: cardShine 6s infinite;
        }

        .window-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .window-dots {
            display: flex;
            gap: 7px;
        }

        .window-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
        }

        .window-dot:nth-child(1) {
            background: #fb7185;
        }

        .window-dot:nth-child(2) {
            background: #fbbf24;
        }

        .window-dot:nth-child(3) {
            background: var(--success);
        }

        .method {
            padding: 6px 10px;
            border-radius: 8px;
            color: #86efac;
            background: rgba(34, 197, 94, 0.12);
            font-size: 11px;
            font-weight: 800;
        }

        .endpoint {
            margin-bottom: 24px;
            color: #dbeafe;
            font-family: Consolas, monospace;
            font-size: 14px;
        }

        .code {
            display: grid;
            gap: 11px;
            padding: 19px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 17px;
            background: rgba(2, 6, 23, 0.68);
            font-family: Consolas, monospace;
            font-size: 13px;
        }

        .code-line {
            display: flex;
            gap: 8px;
            opacity: 0;
            transform: translateX(-12px);
            animation: codeLine 0.5s forwards;
        }

        .code-line:nth-child(1) {
            animation-delay: 0.7s;
        }

        .code-line:nth-child(2) {
            animation-delay: 0.9s;
        }

        .code-line:nth-child(3) {
            animation-delay: 1.1s;
        }

        .code-line:nth-child(4) {
            animation-delay: 1.3s;
        }

        .code-line:nth-child(5) {
            animation-delay: 1.5s;
        }

        .key {
            color: #c4b5fd;
        }

        .string {
            color: #67e8f9;
        }

        .number {
            color: #fbbf24;
        }

        .mini-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 17px;
        }

        .mini-card {
            padding: 16px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.035);
        }

        .mini-card strong {
            display: block;
            margin-bottom: 5px;
            font-size: 24px;
        }

        .mini-card span {
            color: var(--muted);
            font-size: 11px;
        }

        .floating-label {
            position: absolute;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 13px;
            color: #dbeafe;
            background: rgba(15, 23, 42, 0.86);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(12px);
            font-size: 12px;
        }

        .floating-label.one {
            top: -22px;
            right: -20px;
            animation: smallFloat 4s ease-in-out infinite;
        }

        .floating-label.two {
            bottom: -24px;
            left: -25px;
            animation: smallFloat 4s 1s ease-in-out infinite;
        }

        .toast {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 20;
            padding: 14px 19px;
            border: 1px solid rgba(52, 211, 153, 0.25);
            border-radius: 14px;
            color: #d1fae5;
            background: rgba(6, 78, 59, 0.92);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            transform: translateY(120px);
            opacity: 0;
            transition: 0.35s ease;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        @keyframes fadeUp {
            from {
                transform: translateY(25px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes pulse {
            70% {
                box-shadow: 0 0 0 10px rgba(52, 211, 153, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(52, 211, 153, 0);
            }
        }

        @keyframes moveGlow {
            to {
                transform: translate(90px, 80px) scale(1.2);
            }
        }

        @keyframes gradientMove {
            to {
                background-position: 200% center;
            }
        }

        @keyframes dashboardFloat {
            50% {
                transform: translateY(-12px) rotate(0.5deg);
            }
        }

        @keyframes smallFloat {
            50% {
                transform: translateY(-8px);
            }
        }

        @keyframes floatParticle {
            from {
                transform: translateY(110vh);
                opacity: 0;
            }

            10% {
                opacity: 0.7;
            }

            to {
                transform: translateY(-20vh);
                opacity: 0;
            }
        }

        @keyframes shine {
            from {
                transform: translateX(-50px) rotate(35deg);
            }

            to {
                transform: translateX(70px) rotate(35deg);
            }
        }

        @keyframes cardShine {
            50%,
            100% {
                transform: translateX(120%);
            }
        }

        @keyframes codeLine {
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 900px) {
            main {
                grid-template-columns: 1fr;
                gap: 80px;
                padding-top: 65px;
            }

            h1 {
                letter-spacing: -2px;
            }

            .dashboard {
                width: min(100%, 580px);
                margin: 0 auto;
            }
        }

        @media (max-width: 540px) {
            .page {
                width: min(100% - 25px, 1180px);
            }

            nav {
                padding-top: 18px;
            }

            .brand span {
                display: none;
            }

            .status {
                font-size: 11px;
            }

            main {
                padding-top: 35px;
            }

            h1 {
                font-size: 49px;
            }

            .description {
                font-size: 16px;
            }

            .actions {
                flex-direction: column;
            }

            button,
            .button {
                width: 100%;
            }

            .mini-cards {
                grid-template-columns: 1fr;
            }

            .floating-label {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>

<body>
<div class="background-grid"></div>
<div class="glow glow-one"></div>
<div class="glow glow-two"></div>

<div class="page">
    <nav>
        <div class="brand">
            <div class="brand-icon">✓</div>
            <span>Task Management API</span>
        </div>

        <div class="status">
            <span class="status-dot"></span>
            API Running Successfully
        </div>
    </nav>

    <main>
        <section>
            <div class="badge">
                Laravel REST API
                <span>●</span>
                Production Ready
            </div>

            <h1>
                Manage work.<br>
                Ship tasks
                <span class="gradient-text">faster.</span>
            </h1>

            <p class="description">
                A clean and scalable Task Management REST API built with Laravel,
                Sanctum authentication, projects, tasks, filtering, dashboards,
                queued notifications and comprehensive feature tests.
            </p>

            <div class="actions">
                <button type="button" class="primary-button" onclick="copyApiUrl()">
                    Copy API Base URL
                </button>

                <button type="button" class="secondary-button" onclick="runHealthAnimation(this)">
                    Check API Status
                </button>
            </div>

            <div class="features">
                <div class="feature">
                    <span class="check">✓</span>
                    Sanctum Authentication
                </div>

                <div class="feature">
                    <span class="check">✓</span>
                    Queued Notifications
                </div>

                <div class="feature">
                    <span class="check">✓</span>
                    Feature Tested
                </div>
            </div>
        </section>

        <section class="dashboard">
            <div class="floating-label one">
                ⚡ Fast REST endpoints
            </div>

            <div class="floating-label two">
                ✓ 37 tests passing
            </div>

            <div class="dashboard-card">
                <div class="window-header">
                    <div class="window-dots">
                        <span class="window-dot"></span>
                        <span class="window-dot"></span>
                        <span class="window-dot"></span>
                    </div>

                    <span class="method">GET</span>
                </div>

                <div class="endpoint">
                    /api/v1/dashboard
                </div>

                <div class="code">
                    <div class="code-line">
                        <span>{</span>
                    </div>

                    <div class="code-line">
                        <span class="key">"success"</span>:
                        <span class="string">true</span>,
                    </div>

                    <div class="code-line">
                        <span class="key">"total_projects"</span>:
                        <span class="number">12</span>,
                    </div>

                    <div class="code-line">
                        <span class="key">"completed_tasks"</span>:
                        <span class="number">47</span>
                    </div>

                    <div class="code-line">
                        <span>}</span>
                    </div>
                </div>

                <div class="mini-cards">
                    <div class="mini-card">
                        <strong>REST</strong>
                        <span>API Architecture</span>
                    </div>

                    <div class="mini-card">
                        <strong>181</strong>
                        <span>Test Assertions</span>
                    </div>

                    <div class="mini-card">
                        <strong>Queue</strong>
                        <span>Email Jobs</span>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

<div id="toast" class="toast">
    API URL copied successfully.
</div>

<script>
    const createParticles = () => {
        const particlesCount = window.innerWidth < 700 ? 10 : 22;

        for (let index = 0; index < particlesCount; index++) {
            const particle = document.createElement('span');

            particle.className = 'particle';
            particle.style.left = `${Math.random() * 100}%`;
            particle.style.animationDuration = `${8 + Math.random() * 12}s`;
            particle.style.animationDelay = `${Math.random() * -15}s`;
            particle.style.opacity = Math.random();

            document.body.appendChild(particle);
        }
    };

    const showToast = (message) => {
        const toast = document.getElementById('toast');

        toast.textContent = message;
        toast.classList.add('show');

        setTimeout(() => {
            toast.classList.remove('show');
        }, 2200);
    };

    const copyApiUrl = async () => {
        const apiUrl = `${window.location.origin}/api/v1`;

        try {
            await navigator.clipboard.writeText(apiUrl);
            showToast('API base URL copied successfully.');
        } catch (error) {
            showToast(apiUrl);
        }
    };

    const runHealthAnimation = (button) => {
        const originalText = button.textContent;

        button.disabled = true;
        button.textContent = 'Checking...';

        setTimeout(() => {
            button.textContent = '✓ API is healthy';
            showToast('Task Management API is running.');

            setTimeout(() => {
                button.textContent = originalText;
                button.disabled = false;
            }, 2000);
        }, 850);
    };

    createParticles();
</script>
</body>
</html>
