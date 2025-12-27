@extends('layouts.moneyme')

@section('title', 'Transactions')

@section('content')
<div class="page-container">

    <h2>Agent Transactions</h2>

    {{-- Tabs --}}
    <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="cashout-tab" data-bs-toggle="tab" data-bs-target="#cashout" type="button">
                Cash-Outs
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="cashin-tab" data-bs-toggle="tab" data-bs-target="#cashin" type="button">
                Cash-Ins
            </button>
        </li>
    </ul>

    <div class="tab-content mt-4">

        {{-- Cashouts Tab --}}
        <div class="tab-pane fade show active" id="cashout">
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Sender</th>
                        <th>Receiver</th>
                        <th>Amount</th>
                        <th>Fee</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cashouts as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->sender_full_name }}</td>
                        <td>{{ $c->receiver_full_name }}</td>
                        <td>{{ $c->amount }}</td>
                        <td>{{ $c->agent_fee }}</td>
                        <td>{{ $c->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $cashouts->links('pagination::bootstrap-5') }}
        </div>

        {{-- Cashins Tab --}}
        <div class="tab-pane fade" id="cashin">
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User IBAN</th>
                        <th>Amount</th>
                        <th>Fee</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cashins as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td>{{ $c->user_iban }}</td>
                        <td>{{ $c->amount }}</td>
                        <td>{{ $c->agent_fee }}</td>
                        <td>{{ $c->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $cashins->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>
