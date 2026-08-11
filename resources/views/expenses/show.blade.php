@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $expense->category->icon }} {{ $expense->category->name }} &middot; {{ $expense->expense_date->format('F j, Y') }}</p>
            <h1>{{ $expense->title }}</h1>
        </div>
        <a href="{{ route('expenses.index') }}" class="button secondary">&larr; Back to expenses</a>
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
                    <a class="button secondary" href="{{ route('expenses.edit', $expense) }}" style="justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                        <span>Edit expense</span>
                    </a>
                    <form method="post" action="{{ route('expenses.delete', $expense) }}" onsubmit="return confirm('Delete this expense? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="button danger" style="width: 100%;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            <span>Delete expense</span>
                        </button>
                    </form>
                </div>
            @else
                <p class="muted">You do not have administrative permission to modify this expense record.</p>
            @endif
        </aside>
    </section>
@endsection
