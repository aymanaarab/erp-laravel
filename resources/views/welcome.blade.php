<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #2563eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .welcome-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 4rem;
            text-align: center;
            max-width: 600px;
            width: 90%;
            animation: fadeIn 1s ease;
        }
        .welcome-card .icon {
            font-size: 4rem;
            color: #60a5fa;
            margin-bottom: 1rem;
        }
        .welcome-card h1 {
            color: #ffffff;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .welcome-card p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            margin-bottom: 2.5rem;
        }
        .welcome-card .btn-lg {
            padding: 0.75rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .welcome-card .btn-primary {
            background: #2563eb;
            border: none;
        }
        .welcome-card .btn-primary:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
        }
        .welcome-card .btn-outline-light:hover {
            transform: translateY(-2px);
        }
        .welcome-card .divider {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #60a5fa, #a78bfa);
            border-radius: 2px;
            margin: 0 auto 2rem;
        }
        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 0;
        }
        .floating-shapes span {
            position: absolute;
            display: block;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite;
        }
        .floating-shapes span:nth-child(1) { width: 300px; height: 300px; background: #60a5fa; top: -100px; left: -100px; animation-delay: 0s; }
        .floating-shapes span:nth-child(2) { width: 200px; height: 200px; background: #a78bfa; bottom: -50px; right: -50px; animation-delay: -5s; }
        .floating-shapes span:nth-child(3) { width: 150px; height: 150px; background: #34d399; top: 50%; right: 10%; animation-delay: -10s; }
        .welcome-card .btn-group { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes float { 0%, 100% { transform: translateY(0) rotate(0deg); } 50% { transform: translateY(-30px) rotate(180deg); } }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <span></span><span></span><span></span>
    </div>
    <div class="welcome-card position-relative">
        <div class="icon"><i class="bi bi-briefcase-fill"></i></div>
        <h1>ERP System</h1>
        <div class="divider"></div>
        <p>Enterprise Resource Planning solution to manage your business operations, projects, documents, and more.</p>
        @if(Route::has('login'))
            <div class="btn-group">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Register
                        </a>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</body>
</html>
