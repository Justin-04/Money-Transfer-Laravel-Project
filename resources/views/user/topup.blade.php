<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top-Up Wallet - MoneyMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; color: #2d3748; }
        .navbar { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1rem 0; margin-bottom: 2rem; }
        .navbar-brand { font-weight: 700; color: #3b82f6; font-size: 1.3rem; }
        .container-main { max-width: 600px; margin: 0 auto; padding: 0 1.5rem 2rem; }
        .page-title { font-size: 1.8rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
        .page-subtitle { color: #64748b; margin-bottom: 2rem; }
        .card { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 1rem; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; font-weight: 500; color: #475569; margin-bottom: 0.5rem; font-size: 0.9rem; }
        input, select { width: 100%; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; }
        input:focus, select:focus { outline: none; border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1); }
        .btn { padding: 0.875rem 1.5rem; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s; width: 100%; font-size: 1rem; text-decoration: none; display: block; text-align: center; }
        .btn-primary { background: #f59e0b; color: white; }
        .btn-primary:hover { background: #d97706; transform: translateY(-1px); }
        .btn-back { background: #e2e8f0; color: #475569; margin-top: 1rem; }
        .btn-back:hover { background: #cbd5e1; }
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container-main">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span class="navbar-brand">💰 MoneyMe</span>
            <a href="{{ route('user.user_dashboard') }}" style="color: #64748b; text-decoration: none; font-weight: 500;">← Back</a>
        </div>
    </div>
</nav>

<div class="container-main">
    <h1 class="page-title">⚡ Top-Up Wallet</h1>
    <p class="page-subtitle">Add money to any of your wallets</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <form action="{{ route('user.topup.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="iban">Select Wallet</label>
                <select name="iban" id="iban" required>
                    <option value="">Choose your wallet</option>
                    @foreach(Auth::user()->getAccounts as $acc)
                        <option value="{{ $acc->iban }}">
                            {{ $acc->iban }} — {{ $acc->currency }} (Balance: {{ number_format($acc->balance,2) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="amount">Amount (in USD)</label>
                <input type="number" name="amount" id="amount" step="0.01" min="1" placeholder="0.00" required>
            </div>

            <button type="submit" class="btn btn-primary">Proceed to Payment</button>
        </form>
    </div>

    <a href="{{ route('user.user_dashboard') }}" class="btn btn-back">⬅ Back to Dashboard</a>
</div>
</body>
</html>