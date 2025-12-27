<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - MoneyMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; color: #2d3748; }
        .navbar { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1rem 0; margin-bottom: 2rem; }
        .navbar-brand { font-weight: 700; color: #3b82f6; font-size: 1.3rem; }
        .container-main { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem 2rem; }
        .page-header { margin-bottom: 2rem; }
        .page-title { font-size: 1.8rem; font-weight: 700; color: #1e293b; margin-bottom: 0.3rem; }
        .page-subtitle { color: #64748b; }
        .section-title { font-size: 1.2rem; font-weight: 700; color: #1e293b; margin: 2rem 0 1rem; }
        .card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: #64748b; font-weight: 600; padding: 0.75rem; text-align: left; font-size: 0.85rem; }
        td { padding: 0.75rem; border-bottom: 1px solid #f1f5f9; }
        tr:hover { background: #f8fafc; }
        .badge { padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .btn { padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s; text-decoration: none; display: inline-block; }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.85rem; }
        .btn-warning { background: #fbbf24; color: white; }
        .btn-warning:hover { background: #f59e0b; }
        .btn-back { background: #3b82f6; color: white; padding: 0.75rem 1.5rem; width: 100%; text-align: center; margin-top: 2rem; }
        .btn-back:hover { background: #2563eb; }
        .empty-state { text-align: center; padding: 3rem 1rem; color: #94a3b8; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="container-main">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span class="navbar-brand">💰 MoneyMe</span>
            <a href="{{ route('user.user_dashboard') }}" class="btn btn-sm" style="background: #e2e8f0; color: #475569;">← Back to Dashboard</a>
        </div>
    </div>
</nav>

<div class="container-main">
    <div class="page-header">
        <h1 class="page-title">📜 Your Transactions</h1>
        <p class="page-subtitle">All outgoing and incoming activity</p>
    </div>

    <h2 class="section-title">💸 Wallet → Wallet Transfers</h2>
    @if($walletTransfers->count() == 0)
        <div class="card empty-state">No wallet transfers yet.</div>
    @else
    <div class="card">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Currency</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Status</th>
                        <th>Refund</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($walletTransfers as $tx)
                    <tr>
                        <td>{{ ucfirst($tx->type) }}</td>
                        <td style="font-weight: 600;">{{ number_format($tx->amount, 2) }}</td>
                        <td>{{ $tx->currency }}</td>
                        <td style="font-family: monospace; font-size: 0.85rem;">{{ substr($tx->getSenderAccount->iban, 0, 10) }}...</td>
                        <td style="font-family: monospace; font-size: 0.85rem;">{{ substr($tx->getReceiverAccount->iban, 0, 10) }}...</td>
                        <td><span class="badge badge-success">{{ ucfirst($tx->status) }}</span></td>
                        <td>
                            @if($tx->refundRequest)
                                <span class="badge badge-warning">{{ ucfirst($tx->refundRequest->status) }}</span>
                            @else
                                <form action="{{ route('refund.request', $tx->id) }}" method="POST" onsubmit="return confirm('Request refund for this transaction?');" style="display: inline;">
                                    @csrf
                                    <button class="btn btn-sm btn-warning">Request Refund</button>
                                </form>
                            @endif
                        </td>
                        <td>{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <h2 class="section-title">🧍 Wallet → Person Transfers</h2>
    @if($personTransfers->count() == 0)
        <div class="card empty-state">No Wallet → Person transfers yet.</div>
    @else
    <div class="card">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Receiver Name</th>
                        <th>Email</th>
                        <th>MTC Code</th>
                        <th>Amount</th>
                        <th>Currency</th>
                        <th>Status</th>
                        <th>Refund</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($personTransfers as $p)
                    @php
                        $tx = \App\Models\Transaction::where('reference_id', $p->id)->where('type', 'wtp-transfer')->with('refundRequest')->first();
                    @endphp
                    <tr>
                        <td>{{ $p->receiver_full_name }}</td>
                        <td>{{ $p->receiver_email }}</td>
                        <td style="font-family: monospace; font-weight: 600; color: #3b82f6;">{{ $p->mtc_code }}</td>
                        <td style="font-weight: 600;">{{ number_format($p->amount, 2) }}</td>
                        <td>{{ $p->currency }}</td>
                        <td><span class="badge badge-warning">{{ ucfirst($p->status) }}</span></td>
                        <td>
                            @if($tx)
                                @if($tx->refundRequest)
                                    <span class="badge badge-warning">{{ ucfirst($tx->refundRequest->status) }}</span>
                                @else
                                    <form action="{{ route('refund.request', $tx->id) }}" method="POST" onsubmit="return confirm('Request refund for this transaction?');" style="display: inline;">
                                        @csrf
                                        <button class="btn btn-sm btn-warning">Request Refund</button>
                                    </form>
                                @endif
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $p->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <a href="{{ route('user.user_dashboard') }}" class="btn btn-back">⬅ Back to Dashboard</a>
</div>
</body>
</html>
