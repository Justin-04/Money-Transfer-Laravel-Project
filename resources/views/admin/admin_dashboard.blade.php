


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MoneyMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; color: #2d3748; }
        .navbar { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1rem 0; margin-bottom: 2rem; }
        .navbar-content { max-width: 1400px; margin: 0 auto; padding: 0 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { font-weight: 700; color: #3b82f6; font-size: 1.3rem; }
        .container-main { max-width: 1400px; margin: 0 auto; padding: 0 1.5rem 2rem; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-title { font-size: 1.8rem; font-weight: 700; color: #1e293b; }
        .btn-group { display: flex; gap: 0.75rem; align-items: center; }
        .btn { padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s; text-decoration: none; display: inline-block; }
        .btn-primary { background: #3b82f6; color: white; }
        .btn-primary:hover { background: #2563eb; }
        .btn-logout { background: #fee; color: #dc2626; border: 1px solid #fcc; }
        .btn-logout:hover { background: #fcc; }
        .card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .card-title { font-size: 1.2rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; }
        .search-box { width: 100%; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.95rem; margin-bottom: 1rem; }
        .search-box:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: #64748b; font-weight: 600; padding: 0.75rem; text-align: left; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0; }
        td { padding: 0.75rem; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
        tr:hover { background: #f8fafc; }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.85rem; border-radius: 6px; margin: 0 0.2rem; }
        .btn-success { background: #10b981; color: white; }
        .btn-success:hover { background: #059669; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
        .status-active { background: #d1fae5; color: #065f46; }
        .status-inactive { background: #fee2e2; color: #991b1b; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-declined { background: #fee2e2; color: #991b1b; }
        .charts-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        .chart-wrapper { height: 300px; position: relative; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: white; border-radius: 12px; padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .stat-value { font-size: 2rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem; }
        .stat-label { color: #64748b; font-size: 0.9rem; }
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="navbar-content">
        <span class="navbar-brand">💰 MoneyMe Admin</span>
        <div class="btn-group">
            <a href="{{ route('user.maps') }}" class="btn btn-primary">📍 View Agent Map</a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button class="btn btn-logout">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container-main">
    <div class="top-bar">
        <h1 class="page-title">Admin Dashboard</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $activeCount }}</div>
            <div class="stat-label">Active Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $inactiveCount }}</div>
            <div class="stat-label">Inactive Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $users->count() }}</div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $refunds->where('status', 'pending')->count() }}</div>
            <div class="stat-label">Pending Refunds</div>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">User Management</h2>
        <input type="text" id="searchUser" class="search-box" placeholder="🔍 Search users by name, email, or role...">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>DOB</th>
                        <th>Gender</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTable">
                    @foreach($users as $user)
                    <tr class="user-row">
                        <td style="font-weight: 600;">{{ $user->id }}</td>
                        <td style="font-weight: 500;">{{ $user->first_name }} {{ $user->last_name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span style="text-transform: capitalize; font-weight: 500;">{{ $user->role }}</span></td>
                        <td>
                            @if($user->is_active)
                                <span class="status-badge status-active">Active</span>
                            @else
                                <span class="status-badge status-inactive">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $user->date_of_birth ?? '—' }}</td>
                        <td>{{ $user->gender ?? '—' }}</td>
                        <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $user->address ?? '—' }}</td>
                        <td>
                            @if(!$user->is_active)
                                <form action="{{ route('users.activate', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Activate</button>
                                </form>
                            @else
                                <form action="{{ route('users.deactivate', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button class="btn btn-sm btn-danger">Deactivate</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Refund Requests</h2>
        <input type="text" id="searchRefund" class="search-box" placeholder="🔍 Search refunds by user, transaction ID, or status...">
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Transaction ID</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Amount</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="refundsTable">
                    @foreach($refunds as $refund)
                    <tr class="refund-row">
                        <td style="font-weight: 600;">{{ $refund->id }}</td>
                        <td style="font-family: monospace; color: #3b82f6;">{{ $refund->transaction_id }}</td>
                        <td style="font-weight: 500;">{{ $refund->first_name }} {{ $refund->last_name }}</td>
                        <td>{{ $refund->email }}</td>
                        <td style="font-weight: 600;">${{ number_format($refund->amount, 2) }}</td>
                        <td style="text-transform: capitalize;">{{ str_replace('-', ' ', $refund->type) }}</td>
                        <td>
                            @if($refund->status === 'pending')
                                <span class="status-badge status-pending">Pending</span>
                            @elseif($refund->status === 'approved')
                                <span class="status-badge status-approved">Approved</span>
                            @else
                                <span class="status-badge status-declined">Declined</span>
                            @endif
                        </td>
                        <td>{{ $refund->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            @if($refund->status === 'pending')
                                <form action="{{ route('refunds.update', $refund->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="action" value="approve">
                                    <button class="btn btn-sm btn-success">Approve</button>
                                </form>
                                <form action="{{ route('refunds.update', $refund->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="action" value="decline">
                                    <button class="btn btn-sm btn-danger">Decline</button>
                                </form>
                            @else
                                <span style="color: #94a3b8;">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Analytics Overview</h2>
        <div class="charts-grid">
            <div>
                <h3 style="font-size: 1rem; color: #64748b; margin-bottom: 1rem;">User Status Distribution</h3>
                <div class="chart-wrapper"><canvas id="statusChart"></canvas></div>
            </div>
            <div>
                <h3 style="font-size: 1rem; color: #64748b; margin-bottom: 1rem;">Users by Role</h3>
                <div class="chart-wrapper"><canvas id="roleChart"></canvas></div>
            </div>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Transactions Per Day</h2>
        <div style="height: 350px; position: relative;"><canvas id="transactionsDailyChart"></canvas></div>
    </div>
</div>

<script>
    document.getElementById("searchUser").addEventListener("keyup", function() {
        let filter = this.value.toLowerCase();
        document.querySelectorAll("#usersTable .user-row").forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? "" : "none";
        });
    });

    document.getElementById("searchRefund").addEventListener("keyup", function() {
        let filter = this.value.toLowerCase();
        document.querySelectorAll("#refundsTable .refund-row").forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? "" : "none";
        });
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Active Users', 'Inactive Users'],
            datasets: [{
                data: [{{ $activeCount }}, {{ $inactiveCount }}],
                backgroundColor: ['#10b981', '#ef4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: { size: 12, family: 'Inter' }
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('roleChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($usersPerRole->pluck('role')->map(function($role) { return ucfirst($role); })) !!},
            datasets: [{
                label: 'Number of Users',
                data: {!! json_encode($usersPerRole->pluck('total')) !!},
                backgroundColor: '#3b82f6',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    new Chart(document.getElementById('transactionsDailyChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($transactionsPerDay->pluck('date')) !!},
            datasets: [
                {
                    label: 'Deposits',
                    data: {!! json_encode($transactionsPerDay->pluck('deposit')) !!},
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2
                },
                {
                    label: 'Wallet → Wallet',
                    data: {!! json_encode($transactionsPerDay->pluck('wtw')) !!},
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2
                },
                {
                    label: 'Wallet → Person',
                    data: {!! json_encode($transactionsPerDay->pluck('wtp')) !!},
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        padding: 15,
                        font: { size: 12, family: 'Inter' }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>
</body>
</html>
