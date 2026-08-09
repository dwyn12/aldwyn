@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $household ? $household->name : 'Personal budget' }}</p>
            <h1>Monthly budget</h1>
            <p class="muted">Set a spending limit for {{ now()->format('F Y') }}.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <form method="post" action="{{ route('budget.save') }}">
            @csrf

            <label>
                Budget amount
                <input name="amount" type="number" step=".01" min=".01" value="{{ old('amount', $household?->budget?->amount) }}" required>
            </label>

            <button>Save budget</button>
        </form>
    </section>
@endsection
