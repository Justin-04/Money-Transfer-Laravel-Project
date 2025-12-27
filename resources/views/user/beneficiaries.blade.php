@extends('layouts.moneyme')

@section('title', 'Your Beneficiaries')

@section('content')

<div class="page-container">

    <h2 class="mb-1" style="color:#ffd700;">👥 Your Beneficiaries</h2>
    <p class="text-light-50">Saved recipients for faster Wallet → Person transfers</p>

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- ============================
            ADD BENEFICIARY FORM
       ============================ --}}
    <div class="card bg-dark mt-4 p-3 shadow-lg rounded">
        <h4 style="color:#ffd700;">➕ Add New Beneficiary</h4>

        <form action="{{ route('beneficiaries.store') }}" method="POST" class="row g-3 mt-2">
            @csrf

            <div class="col-md-6">
                <label class="form-label text-light">Full Name</label>
                <input type="text" name="full_name" class="form-control bg-dark text-light border-secondary"
                       value="{{ old('full_name') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label text-light">Email</label>
                <input type="email" name="email" class="form-control bg-dark text-light border-secondary"
                       value="{{ old('email') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label text-light">Nickname (optional)</label>
                <input type="text" name="nickname" class="form-control bg-dark text-light border-secondary"
                       value="{{ old('nickname') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label text-light">Preferred Currency</label>
                <select name="currency" class="form-select bg-dark text-light border-secondary" required>
                    <option value="">Choose currency…</option>
                    <option value="USD" @selected(old('currency') === 'USD')>🇺🇸 USD</option>
                    <option value="EUR" @selected(old('currency') === 'EUR')>🇪🇺 EUR</option>
                    <option value="LL"  @selected(old('currency') === 'LL')>🇱🇧 LL</option>
                </select>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-outline-gold w-100 fw-bold mt-2">
                    Save Beneficiary
                </button>
            </div>
        </form>
    </div>


    {{-- ============================
            LIST OF BENEFICIARIES
       ============================ --}}
    <h3 class="mt-5" style="color:#ffd700;">📋 Saved Beneficiaries</h3>

    @if($beneficiaries->count() === 0)
        <p class="text-light mt-2">You don’t have any beneficiaries yet.</p>
    @else
        <div class="table-responsive mt-3">
            <table class="table table-dark table-hover align-middle">
                <thead class="table-gold">
                    <tr>
                        <th>Nickname</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Currency</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($beneficiaries as $b)
                    <tr>
                        <td>{{ $b->nickname ?? '—' }}</td>
                        <td>{{ $b->full_name }}</td>
                        <td>{{ $b->email }}</td>
                        <td>
                            @if($b->currency === 'USD') 🇺🇸 USD
                            @elseif($b->currency === 'EUR') 🇪🇺 EUR
                            @else 🇱🇧 LL
                            @endif
                        </td>

                        <td class="d-flex gap-1">

                            {{-- SEND MONEY BUTTON --}}
                            <a href="{{ route('transfer.person.form', ['beneficiary_id' => $b->id]) }}"
                                class="btn btn-gold btn-sm">
                                Send Money
                            </a>

                            {{-- DELETE BUTTON --}}
                            <form action="{{ route('beneficiaries.destroy', $b->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Remove this beneficiary?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    Remove
                                </button>
                            </form>

                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    @endif


    <a href="{{ route('user.user_dashboard') }}"
       class="btn btn-outline-gold w-100 mt-4 py-2 fs-5">
        ⬅ Back
    </a>

</
