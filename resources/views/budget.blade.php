@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $household ? $household->name : 'Personal budget' }}</p>
            <h1>Monthly budget</h1>
            <p class="muted">Set a spending limit for {{ now()->format('F Y') }}.</p>
        </div>
    </div>

    <section class="panel" style="max-width: 520px;">
        <form method="post" action="{{ route('budget.save') }}">
            @csrf
            <label>
                Budget Amount (₱)
                <input name="amount" type="number" step=".01" min=".01" value="{{ old('amount', $budget?->amount) }}" required placeholder="e.g. 15000.00" autofocus>
            </label>
            <div class="modal-footer">
                <a class="button secondary" href="{{ route('dashboard') }}">Cancel</a>
                <button type="submit" class="button">Save budget</button>
            </div>
        </form>
    </section>
@endsection
