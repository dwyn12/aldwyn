@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $household ? $household->name : 'Personal Budget' }}</p>
            <h1>Good day, {{ auth()->user()->name }}.</h1>
            <p class="muted">Here’s your spending snapshot for {{ now()->format('F j, Y') }}.</p>
        </div>

        <a class="button" href="{{ route('expenses.create') }}">Add expense</a>
    </div>

    <section class="stats">
        <article>
            <small>Spent Today</small>
            <strong>₱{{ number_format($todayTotal, 2) }}</strong>
            <span>{{ $todayCount }} {{ Str::plural('expense', $todayCount) }}</span>
        </article>

        <article>
            <small>{{ $household ? 'Household This Month' : 'This Month' }}</small>
            <strong>₱{{ number_format($monthTotal, 2) }}</strong>
            <span>{{ now()->format('F Y') }}</span>
        </article>

        <article>
            <small>Top Category</small>
            <strong>{{ $top?->category?->name ?? '—' }}</strong>
            <span>{{ $top ? '₱'.number_format($top->total, 2) : 'No expenses yet' }}</span>
        </article>

        <article>
            <div class="stats-head">
                <small>Remaining Budget</small>
                @if(! $household || (int) $household->owner_id === (int) auth()->id())
                    <a class="budget-setter-btn" href="{{ route('budget.edit') }}">{{ $budget ? 'Edit' : 'Add' }}</a>
                @endif
            </div>
            <strong>{{ $budget ? '₱'.number_format(max(0, $budget->amount - $monthTotal), 2) : 'Not set' }}</strong>
            <span>{{ $budget && $monthTotal >= $budget->amount ? 'Budget reached' : 'Monthly limit' }}</span>
        </article>
    </section>

    <section class="grid">
        <article class="panel chart">
            <div class="panel-head">
                <div>
                    <h2>Spending Trend</h2>
                    <p class="muted" style="margin: 0;">Overview over time</p>
                </div>
                <div class="tabs">
                    <a @class(['active' => $range === 'daily']) href="{{ route('dashboard', ['range' => 'daily']) }}">Daily</a>
                    <a @class(['active' => $range === 'weekly']) href="{{ route('dashboard', ['range' => 'weekly']) }}">Weekly</a>
                    <a @class(['active' => $range === 'monthly']) href="{{ route('dashboard', ['range' => 'monthly']) }}">Monthly</a>
                </div>
            </div>

            <canvas id="trend" style="max-height: 250px;"></canvas>
        </article>

        <article class="panel">
            <div class="panel-head">
                <h2>Monthly Budget</h2>
            </div>

            @if($budget)
                <strong class="money">₱{{ number_format($budget->amount, 2) }}</strong>
                <p class="muted" style="margin-top: 4px;">₱{{ number_format($monthTotal, 2) }} used of ₱{{ number_format($budget->amount, 2) }}</p>
                <div class="progress">
                    <i style="width:{{ min(100, ($monthTotal / $budget->amount) * 100) }}%"></i>
                </div>

                @if($monthTotal >= $budget->amount)
                    <p class="warning">You’ve reached your monthly budget limit.</p>
                @endif
            @else
                <div class="empty">
                    <p style="margin-bottom: 12px;">No budget configured yet.</p>
                    <a class="button secondary" href="{{ route('budget.edit') }}">Set Monthly Budget</a>
                </div>
            @endif
        </article>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Recently Added</h2>
                <p class="muted" style="margin: 0;">Latest expenses in your space</p>
            </div>

            <a class="text-link" href="{{ route('expenses.index') }}">View all expenses</a>
        </div>

        @forelse($recent as $expense)
            <a class="expense-row" href="{{ route('expenses.show', $expense) }}">
                <span>
                    <b>{{ $expense->title }}</b>
                    <small>{{ $expense->category->name }} · {{ $expense->user->name }} · {{ $expense->expense_date->isToday() ? 'Today' : $expense->expense_date->format('M j, Y') }}</small>
                </span>
                <strong style="font-size: 16px; font-weight: 800; color: var(--text-main);">₱{{ number_format($expense->amount, 2) }}</strong>
            </a>
        @empty
            <div class="empty">
                <p>No expenses logged yet. <a href="{{ route('expenses.create') }}">Add your first expense</a>.</p>
            </div>
        @endforelse
    </section>

    <script>
        const ctx = document.getElementById('trend')?.getContext('2d');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        data: @json($values),
                        borderColor: '#146c5a',
                        borderWidth: 2.5,
                        backgroundColor: '#146c5a',
                        fill: false,
                        tension: 0.25,
                        pointBackgroundColor: '#fffdf9',
                        pointBorderColor: '#146c5a',
                        pointBorderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#20342d',
                            padding: 12,
                            cornerRadius: 4,
                            titleFont: { family: 'Segoe UI', weight: '700' },
                            bodyFont: { family: 'Segoe UI' },
                            callbacks: {
                                label: function(context) {
                                    return ' ₱' + Number(context.raw).toLocaleString('en-US', {minimumFractionDigits: 2});
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#e4e2db' },
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value;
                                }
                            }
                        },
                    },
                },
            });
        }
    </script>
@endsection
