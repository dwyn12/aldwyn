@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $expense->category->name }} · {{ $expense->expense_date->format('F j, Y') }}</p>
            <h1>{{ $expense->title }}</h1>
        </div>
        <a href="{{ route('expenses.index') }}" class="button secondary">Back to expenses</a>
    </div>

    <section class="detail">
        <article class="panel">
            <strong class="hero-money">₱{{ number_format($expense->amount, 2) }}</strong>
            <dl>
                <dt>Category</dt>
                <dd>{{ $expense->category->name }}</dd>

                <dt>Added By</dt>
                <dd>{{ $expense->user->name }}</dd>

                <dt>Date Recorded</dt>
                <dd>{{ $expense->expense_date->format('F j, Y') }}</dd>
            </dl>

            <h2>Description & Notes</h2>
            <p style="color: var(--text-main); font-size: 15px;">{{ $expense->notes ?: 'No description provided.' }}</p>

            @if($expense->receipt_path)
                <h2 style="margin-top: 28px;">Proof of Purchase</h2>
                <img class="receipt" src="{{ route('expenses.receipt', $expense) }}" alt="Expense receipt">
            @endif
        </article>

        <aside class="panel">
            <h2>Actions</h2>
            @if($expense->user_id === auth()->id() || auth()->user()->isAdmin())
                <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 16px;">
                    <a class="button secondary" href="{{ route('expenses.edit', $expense) }}" style="justify-content: center;">Edit expense</a>
                    <form method="post" action="{{ route('expenses.delete', $expense) }}" onsubmit="return confirm('Delete this expense? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button danger" style="width: 100%;">Delete expense</button>
                    </form>
                </div>
            @else
                <p class="muted">You do not have administrative permission to modify this expense record.</p>
            @endif
        </aside>
    </section>
@endsection
