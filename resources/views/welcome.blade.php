<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to MoneyMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; color: white; }
        .navbar { padding: 1.5rem 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
        .nav-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.5rem; font-weight: 700; }
        .nav-buttons { display: flex; gap: 1rem; }
        .btn { padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
        .btn-outline { background: transparent; color: white; border: 2px solid white; }
        .btn-outline:hover { background: white; color: #667eea; }
        .btn-solid { background: white; color: #667eea; }
        .btn-solid:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .hero { text-align: center; padding: 6rem 0; }
        .hero h1 { font-size: 3.5rem; font-weight: 800; margin-bottom: 1.5rem; line-height: 1.2; }
        .hero p { font-size: 1.3rem; margin-bottom: 2.5rem; opacity: 0.95; }
        .hero-buttons { display: flex; gap: 1rem; justify-content: center; }
        .features { padding: 4rem 0; }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; }
        .feature-card { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 16px; padding: 2rem; text-align: center; transition: all 0.3s; }
        .feature-card:hover { transform: translateY(-5px); background: rgba(255,255,255,0.15); }
        .feature-icon { font-size: 3rem; margin-bottom: 1rem; }
        .feature-title { font-size: 1.3rem; font-weight: 700; margin-bottom: 0.75rem; }
        .feature-desc { opacity: 0.9; line-height: 1.6; }
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .hero p { font-size: 1.1rem; }
            .nav-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container">
        <div class="nav-content">
            <div class="logo">💰 MoneyMe</div>
            <div class="nav-buttons">
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                <a href="{{ route('signup.form') }}" class="btn btn-solid">Sign Up</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <div class="hero">
        <h1>Your Money, Simplified</h1>
        <p>Send, receive, and manage your money with ease. Fast, secure, and reliable.</p>
        <div class="hero-buttons">
            <a href="{{ route('signup.form') }}" class="btn btn-solid" style="font-size: 1.1rem; padding: 1rem 2rem;">Get Started Free</a>
            <a href="{{ route('login') }}" class="btn btn-outline" style="font-size: 1.1rem; padding: 1rem 2rem;">Sign In</a>
        </div>
    </div>

    <div class="features">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">💸</div>
                <h3 class="feature-title">Instant Transfers</h3>
                <p class="feature-desc">Send money between wallets instantly with zero hassle</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🌍</div>
                <h3 class="feature-title">Multi-Currency</h3>
                <p class="feature-desc">Support for USD, EUR, and LL currencies</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3 class="feature-title">Secure & Safe</h3>
                <p class="feature-desc">Bank-level security to protect your money</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📍</div>
                <h3 class="feature-title">Find Agents</h3>
                <p class="feature-desc">Locate nearby agents for cash transactions</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3 class="feature-title">Quick Top-Up</h3>
                <p class="feature-desc">Add funds to your wallet in seconds</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3 class="feature-title">Track Everything</h3>
                <p class="feature-desc">Monitor all your transactions in real-time</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>

