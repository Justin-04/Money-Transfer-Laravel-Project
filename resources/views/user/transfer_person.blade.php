<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Money - MoneyMe</title>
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
        input:focus, select:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
        .btn { padding: 0.875rem 1.5rem; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s; width: 100%; font-size: 1rem; text-decoration: none; display: block; text-align: center; }
        .btn-primary { background: #10b981; color: white; }
        .btn-primary:hover { background: #059669; transform: translateY(-1px); }
        .btn-back { background: #e2e8f0; color: #475569; margin-top: 1rem; }
        .btn-back:hover { background: #cbd5e1; }
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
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
    <h1 class="page-title">🧍 Send Money to Person</h1>
    <p class="page-subtitle">Send money to someone outside MoneyMe</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <form action="{{ route('transfer.person') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="sender_iban">Your Wallet</label>
                <select name="sender_iban" id="sender_iban" required>
                    @foreach(Auth::user()->getAccounts as $acc)
                        <option value="{{ $acc->iban }}">
                            {{ $acc->iban }} — {{ $acc->currency }} (Balance: {{ number_format($acc->balance,2) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="receiver_full_name">Receiver Full Name</label>
                <input type="text" name="receiver_full_name" id="receiver_full_name" value="{{ $selected? $selected->full_name : '' }}" placeholder="John Doe" required>
            </div>

            <div class="form-group">
                <label for="receiver_email">Receiver Email</label>
                <input type="email" name="receiver_email" id="receiver_email" value="{{ $selected? $selected->email : '' }}" placeholder="john@example.com" required>
            </div>

            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" name="amount" id="amount" step="0.01" min="0.01" placeholder="0.00" required>
            </div>

            <button type="submit" class="btn btn-primary">Send Money</button>
        </form>
    </div>

    <a href="{{ route('user.user_dashboard') }}" class="btn btn-back">⬅ Back to Dashboard</a>
</div>
</body>
</html>




