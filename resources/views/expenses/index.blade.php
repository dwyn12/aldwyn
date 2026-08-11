@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Transactions</p>
            <h1>Expense Log</h1>
        </div>
        <a class="button" href="{{ route('expenses.create') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Add expense</span>
        </a>
    </div>

    <form class="filters" method="get">
        <input name="search" placeholder="Search expense name..." value="{{ request('search') }}">
        <select name="category">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->icon }} {{ $category->name }}</option>
            @endforeach
        </select>
        <input name="person" placeholder="Added by..." value="{{ request('person') }}">
        <input name="amount" type="number" step=".01" placeholder="Exact amount" value="{{ request('amount') }}">
        <button type="submit" class="button">Filter</button>
        <a href="{{ route('expenses.index') }}" class="button secondary">Clear</a>
    </form>

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Expense</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Added By</th>
                    <th>Proof</th>
                    <th>Amount</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td>
                            <a href="{{ route('expenses.show', $expense) }}" style="text-decoration: none;">
                                <b style="color: var(--text-main); font-size: 15px;">{{ $expense->title }}</b>
                                @if($expense->notes)
                                    <small>{{ $expense->notes }}</small>
                                @endif
                            </a>
                        </td>
                        <td>
                            <span class="badge" style="background: var(--surface-subtle); border: 1px solid var(--border); color: var(--text-main);">
                                {{ $expense->category->icon }} {{ $expense->category->name }}
                            </span>
                        </td>
                        <td>{{ $expense->expense_date->format('M j, Y') }}</td>
                        <td>{{ $expense->user->name }}</td>
                        <td>
                            @if($expense->receipt_path)
                                <span class="badge active">Attached</span>
                            @else
                                <span class="muted">&mdash;</span>
                            @endif
                        </td>
                        <td><b style="font-size: 16px; font-weight: 800; color: var(--text-main);">₱{{ number_format($expense->amount, 2) }}</b></td>
                        <td style="text-align: right;">
                            <a href="{{ route('expenses.show', $expense) }}" class="button secondary" style="padding: 6px 12px; font-size: 13px;">View details</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">No matching expenses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="padding: 16px;">
            {{ $expenses->links() }}
        </div>
    </section>
@endsection
