<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Dashboard - MoneyMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; color: #2d3748; }
        .navbar { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1rem 0; }
        .navbar-brand { font-weight: 700; color: #10b981; font-size: 1.3rem; }
        .nav-link { color: #64748b; font-weight: 500; margin: 0 0.5rem; padding: 0.5rem 1rem; text-decoration: none; border-radius: 6px; transition: all 0.2s; display: inline-block; }
        .nav-link:hover, .nav-link.active { background: #f0fdf4; color: #10b981; }
        .container-main { max-width: 1200px; margin: 2rem auto; padding: 0 1.5rem; }
        .page-title { font-size: 1.8rem; font-weight: 700; color: #1e293b; margin-bottom: 2rem; }
        .cards-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .card-title { font-size: 1.1rem; font-weight: 600; color: #1e293b; margin-bottom: 1rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-weight: 500; color: #475569; margin-bottom: 0.5rem; font-size: 0.9rem; }
        input { width: 100%; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; }
        input:focus { outline: none; border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
        .btn { padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s; width: 100%; }
        .btn-primary { background: #10b981; color: white; }
        .btn-primary:hover { background: #059669; transform: translateY(-1px); }
        .btn-logout { background: #fee; color: #dc2626; border: 1px solid #fcc; padding: 0.5rem 1.2rem; }
        .btn-logout:hover { background: #fcc; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th { background: #f8fafc; color: #64748b; font-weight: 600; padding: 0.75rem; text-align: left; font-size: 0.85rem; }
        td { padding: 0.75rem; border-bottom: 1px solid #f1f5f9; }
        tr:hover { background: #f8fafc; }
        .alert { padding: 0.875rem 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container-main">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span class="navbar-brand">💰 MoneyMe Agent</span>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <a href="{{ route('agent.agent_dashboard') }}" class="nav-link active">Dashboard</a>
                <a href="{{ route('agent.incoming_transfers') }}" class="nav-link">Incoming</a>
                <a href="{{ route('agent.transactions') }}" class="nav-link">Transactions</a>
                <a href="{{ route('agent.commissions') }}" class="nav-link">Commissions</a>
                <a href="{{ route('agent.maps') }}" class="nav-link">📍 Location</a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="container-main">
    <h1 class="page-title">Agent Dashboard</h1>

    <div class="cards-grid">
        <div class="card">
            <h3 class="card-title">Cashout Transfer</h3>
            <form action="{{ route('agent.cashout') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="mtc_code">Enter MTC Code</label>
                    <input type="text" id="mtc_code" name="mtc_code" value="{{ request('mtc') }}" placeholder="MTC-XXXXXXX" required>
                </div>
                @error('mtc_code')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <button type="submit" class="btn btn-primary">Submit Cashout</button>
            </form>
        </div>

        <div class="card">
            <h3 class="card-title">Cash-In Operation</h3>
            <form action="{{ route('agent.cashin') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="user_iban">User IBAN</label>
                    <input type="text" id="user_iban" name="user_iban" placeholder="Enter user IBAN" required>
                </div>
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input type="number" id="amount" name="amount" step="0.01" placeholder="0.00" required>
                </div>
                <button type="submit" class="btn btn-primary">Submit Cash-In</button>
            </form>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Your Cashout Transactions</h3>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sender</th>
                        <th>IBAN</th>
                        <th>Receiver</th>
                        <th>Amount</th>
                        <th>Fee (2%)</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cashouts as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->sender_full_name }}</td>
                        <td style="font-family: monospace; font-size: 0.85rem;">{{ $c->sender_iban }}</td>
                        <td>{{ $c->receiver_full_name }}</td>
                        <td>{{ $c->amount }} {{ $c->currency }}</td>
                        <td style="color: #10b981; font-weight: 600;">{{ $c->agent_fee }} {{ $c->currency }}</td>
                        <td>{{ $c->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>



