<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Page Not Found</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            display: grid;
            min-height: 100vh;
            place-items: center;
            overflow: hidden;
            padding: 25px;
            color: #f8fafc;
            background:
                radial-gradient(circle at center, #172554 0%, #080d18 55%, #030712 100%);
            font-family: Inter, system-ui, sans-serif;
        }

        .stars,
        .stars::before,
        .stars::after {
            position: fixed;
            inset: 0;
            content: "";
            background-image:
                radial-gradient(circle, rgba(255, 255, 255, 0.8) 1px, transparent 1px);
            background-size: 80px 80px;
            animation: starsMove 18s linear infinite;
        }

        .stars::before {
            background-size: 130px 130px;
            animation-duration: 25s;
        }

        .stars::after {
            background-size: 190px 190px;
            animation-duration: 35s;
        }

        .content {
            position: relative;
            z-index: 2;
            max-width: 700px;
            text-align: center;
        }

        .planet-wrapper {
            position: relative;
            width: 240px;
            height: 240px;
            margin: 0 auto 35px;
        }

        .planet {
            position: absolute;
            inset: 35px;
            border-radius: 50%;
            background:
                radial-gradient(circle at 35% 30%, #67e8f9, #6366f1 45%, #312e81 72%);
            box-shadow:
                inset -20px -20px 40px rgba(0, 0, 0, 0.35),
                0 0 70px rgba(99, 102, 241, 0.38);
            animation: planetFloat 4s ease-in-out infinite;
        }

        .orbit {
            position: absolute;
            inset: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: rotate(-25deg);
            animation: orbitRotate 5s linear infinite;
        }

        .satellite {
            position: absolute;
            top: -8px;
            left: 50%;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #f8fafc;
            box-shadow: 0 0 20px #67e8f9;
        }

        h1 {
            color: transparent;
            background: linear-gradient(90deg, #a78bfa, #67e8f9);
            background-clip: text;
            -webkit-background-clip: text;
            font-size: clamp(85px, 18vw, 150px);
            line-height: 0.8;
            letter-spacing: -8px;
        }

        h2 {
            margin-top: 28px;
            font-size: clamp(24px, 5vw, 38px);
        }

        p {
            max-width: 560px;
            margin: 18px auto 30px;
            color: #94a3b8;
            font-size: 17px;
            line-height: 1.7;
        }

        a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 52px;
            padding: 0 25px;
            border-radius: 14px;
            color: white;
            background: linear-gradient(135deg, #8b5cf6, #4f46e5);
            box-shadow: 0 15px 45px rgba(99, 102, 241, 0.3);
            font-weight: 700;
            text-decoration: none;
            transition: 0.25s ease;
        }

        a:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 55px rgba(99, 102, 241, 0.45);
        }

        @keyframes planetFloat {
            50% {
                transform: translateY(-10px) rotate(4deg);
            }
        }

        @keyframes orbitRotate {
            to {
                transform: rotate(335deg);
            }
        }

        @keyframes starsMove {
            to {
                transform: translateY(-80px);
            }
        }

        @media (max-width: 500px) {
            .planet-wrapper {
                width: 190px;
                height: 190px;
            }

            h1 {
                letter-spacing: -4px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation: none !important;
            }
        }
    </style>
</head>

<body>
<div class="stars"></div>

<main class="content">
    <div class="planet-wrapper">
        <div class="planet"></div>

        <div class="orbit">
            <span class="satellite"></span>
        </div>
    </div>

    <h1>404</h1>

    <h2>Lost in the API universe</h2>

    <p>
        The page you are looking for does not exist or may have moved
        to another endpoint.
    </p>

    <a href="{{ route('landing') }}">
        Return to Home
    </a>
</main>
</body>
</html>
