@extends('layouts.moneyme')

@section('title', 'Incoming Transfers')

@section('content')
<div class="page-container">

    <h2>Pending Transfers (Payout Requests)</h2>

    <table class="table table-dark table-striped mt-4">
        <thead>
            <tr>
                <th>ID</th>
                <th>Sender</th>
                <th>Receiver</th>
                <th>Amount</th>
                <th>Currency</th>
                <th>MTC Code</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($receipts as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->sender_full_name }}</td>
                <td>{{ $r->receiver_full_name }}</td>
                <td>{{ $r->amount }}</td>
                <td>{{ $r->currency }}</td>
                <td>{{ $r->mtc_code }}</td>
                <td>
                    <a href="{{ route('agent.agent_dashboard') }}?mtc={{ $r->mtc_code }}"
                       class="btn btn-gold btn-sm">
                        Process Payout
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
<div class="mt-3">
    {{ $receipts->links('pagination::bootstrap-5') }}
</div>

</div>
