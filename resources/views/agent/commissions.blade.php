@extends('layouts.moneyme')

@section('title', 'Commission Summary')

@section('content')
<div class="page-container">

    <h2>Commission Summary</h2>

    <div class="mt-4 p-3" style="background:#222; border-radius:12px;">
        <h4>Total Earnings (All Time)</h4>
        <h2 class="text-success">{{ $total }} USD</h2>
    </div>

    <div class="mt-4 p-3" style="background:#222; border-radius:12px;">
        <h4>Total Earnings (This Month)</h4>
        <h2 class="text-warning">{{ $monthly_total }} USD</h2>
    </div>

    <div class="mt-4 p-3" style="background:#222; border-radius:12px;">
        <h4>Total Number of Transactions</h4>
        <h2 class="text-info">{{ $transaction_count }}</h2>
    </div>



</div>
