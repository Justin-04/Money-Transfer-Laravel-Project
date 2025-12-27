
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoneyMe - Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; color: #2d3748; }
        .navbar { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1rem 0; }
        .navbar-brand { font-weight: 700; color: #3b82f6 !important; font-size: 1.3rem; }
        .nav-link { color: #64748b !important; font-weight: 500; margin: 0 0.5rem; transition: color 0.2s; }
        .nav-link:hover { color: #3b82f6 !important; }
        .btn-logout { background: transparent; border: 1px solid #e2e8f0; color: #64748b; padding: 0.5rem 1.2rem; border-radius: 8px; font-weight: 500; transition: all 0.2s; }
        .btn-logout:hover { background: #fee; border-color: #fcc; color: #dc2626; }
        .container-main { max-width: 1200px; margin: 2rem auto; padding: 0 1.5rem; }
        .welcome-section h1 { font-size: 1.8rem; font-weight: 700; color: #1e293b; margin-bottom: 0.3rem; }
        .welcome-section p { color: #64748b; font-size: 0.95rem; }
        .status-badge { display: inline-block; padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
        .status-active { background: #d1fae5; color: #065f46; }
        .status-inactive { background: #fee2e2; color: #991b1b; }
        .wallet-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; padding: 2rem; color: white; margin: 2rem 0; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3); position: relative; overflow: hidden; }
        .wallet-card::before { content: ''; position: absolute; top: -50%; right: -20%; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .wallet-label { font-size: 0.85rem; opacity: 0.9; margin-bottom: 0.5rem; }
        .wallet-balance { font-size: 2.5rem; font-weight: 700; margin-bottom: 1.5rem; }
        .wallet-details { display: flex; justify-content: space-between; font-size: 0.9rem; opacity: 0.95; }
        .action-buttons { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .action-btn { background: white; border: none; border-radius: 12px; padding: 1.2rem; text-align: center; text-decoration: none; color: #1e293b; font-weight: 600; box-shadow: 0 1px 3px rgba(0,0,0,0.08); transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
        .action-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.12); color: #3b82f6; }
        .action-btn.primary { background: #3b82f6; color: white; }
        .action-btn.primary:hover { background: #2563eb; color: white; }
        .action-btn.success { background: #10b981; color: white; }
        .action-btn.success:hover { background: #059669; color: white; }
        .section-title { font-size: 1.2rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; }
        .wallets-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .wallet-item { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .wallet-item-currency { font-size: 0.85rem; color: #64748b; margin-bottom: 0.5rem; }
        .wallet-item-balance { font-size: 1.8rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
        .wallet-item-iban { font-size: 0.8rem; color: #94a3b8; font-family: monospace; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container-main">
        <div class="d-flex justify-content-between align-items-center w-100">
            <span class="navbar-brand">💰 MoneyMe</span>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('user.user_dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('user.transactions') }}" class="nav-link">Transactions</a>
                <a href="{{ route('beneficiaries.index') }}" class="nav-link">Beneficiaries</a>
                @if(!Auth::user()->is_active)
                    <span class="status-badge status-inactive">Inactive</span>
                @else
                    <span class="status-badge status-active">Active</span>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
<div class="container-main">
    <div class="welcome-section">
        <h1>Welcome back, {{ Auth::user()->first_name }}! 👋</h1>
        <p>Manage your wallets and transactions</p>
    </div>
    @if(session('success'))
        <div class="alert alert-success" style="border-radius: 12px; border: none;">{{ session('success') }}</div>
    @endif
    @if(!Auth::user()->is_active)
        <div class="alert alert-warning" style="border-radius: 12px; border: none;">
            <strong>⚠️ Account Not Active</strong> - <a href="{{ route('apply.for.activation') }}" style="color: #d97706; text-decoration: underline;">Click here to activate</a>
        </div>
    @endif
    @php $primaryAccount = Auth::user()->getAccounts->first(); @endphp
    @if($primaryAccount)
    <div class="wallet-card">
        <div class="wallet-label">Your Main Balance</div>
        <div class="wallet-balance">{{ $primaryAccount->currency }} {{ number_format($primaryAccount->balance, 2) }}</div>
        <div class="wallet-details">
            <div>
                <div style="opacity: 0.8; font-size: 0.8rem;">Card Number</div>
                <div style="font-family: monospace;">{{ substr($primaryAccount->iban, 0, 4) }} •••• •••• {{ substr($primaryAccount->iban, -4) }}</div>
            </div>
            <div class="text-end">
                <div style="opacity: 0.8; font-size: 0.8rem;">Currency</div>
                <div>{{ $primaryAccount->currency }}</div>
            </div>
        </div>
    </div>
    @endif
    <div class="action-buttons">
        <a href="{{ route('transfer.wallet') }}" class="action-btn primary"><span>💸</span> Transfer Between Wallets</a>
        <a href="{{ route('transfer.person.form') }}" class="action-btn success"><span>🧍</span> Send Money</a>
        <a href="{{ route('user.topup') }}" class="action-btn"><span>⚡</span> Top-Up Wallet</a>
    </div>
    <h2 class="section-title">All Your Wallets</h2>
    <div class="wallets-grid">
        @foreach(Auth::user()->getAccounts as $acc)
        <div class="wallet-item">
            <div class="wallet-item-currency">{{ $acc->currency }} Wallet</div>
            <div class="wallet-item-balance">{{ number_format($acc->balance, 2) }}</div>
            <div class="wallet-item-iban">{{ $acc->iban }}</div>
        </div>
        @endforeach
    </div>
    <div class="action-buttons">
        <a href="{{ route('user.transactions') }}" class="action-btn"><span>📜</span> View All Transactions</a>
        <button class="action-btn" data-bs-toggle="modal" data-bs-target="#ratingModal"><span>⭐</span> Rate Our Service</button>
        <a href="{{ route('user.maps') }}" class="action-btn"><span>📍</span> Find Nearby Agents</a>
    </div>
</div>
<div class="modal fade" id="ratingModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 16px; border: none;">
        <div class="modal-header" style="border-bottom: 1px solid #e2e8f0;">
            <h5 class="modal-title" style="font-weight: 600;">Rate Our Service ⭐</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form action="{{ route('user.rate.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <label class="mb-2" style="font-weight: 500;">Your Rating</label>
                <select name="rating" class="form-select" style="border-radius: 8px;" required>
                    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                    <option value="4">⭐⭐⭐⭐ Very Good</option>
                    <option value="3">⭐⭐⭐ Good</option>
                    <option value="2">⭐⭐ Needs Improvement</option>
                    <option value="1">⭐ Very Bad</option>
                </select>
                <label class="mt-3 mb-2" style="font-weight: 500;">Your Feedback (Optional)</label>
                <textarea name="review" class="form-control" style="border-radius: 8px;" rows="3"></textarea>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #e2e8f0;">
                <button type="submit" class="btn btn-primary w-100" style="border-radius: 8px; font-weight: 600;">Submit Rating</button>
            </div>
        </form>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://js.pusher.com/8.2/pusher.min.js"></script>
<script src="https://js.pusher.com/beams/2.1.0/push-notifications-cdn.js"></script>
<script>
    Pusher.logToConsole = true;
    const pusher = new Pusher("{{ env('PUSHER_APP_KEY') }}", { cluster: "{{ env('PUSHER_APP_CLUSTER') }}", authEndpoint: "/broadcasting/auth", auth: { headers: { 'X-CSRF-Token': '{{ csrf_token() }}' } } });
    const accountIds = @json(auth()->user()->getAccounts->pluck('id'));
    accountIds.forEach(id => { const channel = pusher.subscribe(`private-transfer-channel.${id}`); channel.bind('transfer.broadcast', function(data) { alert(`📩 ${data.message}`); }); });
    const beamsTokenProvider = new PusherPushNotifications.TokenProvider({ url: "/pusher/beams-auth", queryParams: { someQueryParam: {{ Auth()->user()->id }} }, headers: { someHeader: "header-content", 'X-CSRF-Token': '{{ csrf_token() }}' } });
    const beamsClient = new PusherPushNotifications.Client({ instanceId: "{{ env('PUSHER_BEAMS_INSTANCE_ID') }}" });
    beamsClient.start().then(() => beamsClient.setUserId("{{ Auth()->user()->id }}", beamsTokenProvider)).catch(console.error);
</script>
</body>
</html>
