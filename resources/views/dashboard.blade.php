@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $household ? $household->name : 'Personal Budget' }}</p>
            <h1>Good day, {{ auth()->user()->name }}.</h1>
            <p class="muted">Here’s your spending snapshot for {{ now()->format('F j, Y') }}.</p>
        </div>

        <a class="button" href="{{ route('expenses.create') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Add expense</span>
        </a>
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
                    <a class="budget-setter-btn" href="{{ route('budget.edit') }}" title="{{ $budget ? 'Edit budget' : 'Add budget' }}">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        <span>{{ $budget ? 'Edit' : 'Add' }}</span>
                    </a>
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
                    <p class="warning">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        <span>You’ve reached your monthly budget limit.</span>
                    </p>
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

            <a href="{{ route('expenses.index') }}" style="font-weight: 700;">View all &rarr;</a>
        </div>

        @forelse($recent as $expense)
            <a class="expense-row" href="{{ route('expenses.show', $expense) }}">
                <span class="category-icon">
                    @if($expense->category->icon)
                        {{ $expense->category->icon }}
                    @else
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                    @endif
                </span>
                <span>
                    <b>{{ $expense->title }}</b>
                    <small>Added by {{ $expense->user->name }} &middot; {{ $expense->expense_date->isToday() ? 'Today' : $expense->expense_date->format('M j, Y') }}</small>
                </span>
                <strong style="font-size: 16px; font-weight: 800; color: var(--text-main);">₱{{ number_format($expense->amount, 2) }}</strong>
            </a>
        @empty
            <div class="empty">
                <p>No expenses logged yet. <a href="{{ route('expenses.create') }}">Add your first expense</a>.</p>
            </div>
        @endforelse
    </section>

    @if(! $household || $household->owner_id === auth()->id())
        <dialog id="budgetModal" class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>{{ $budget ? 'Edit Monthly Budget' : 'Add Monthly Budget' }}</h3>
                    <button type="button" class="close-btn" onclick="closeBudgetModal()">&times;</button>
                </div>
                <form method="post" action="{{ route('budget.save') }}">
                    @csrf
                    <div class="modal-body">
                        <label>
                            Budget Amount (₱)
                            <input name="amount" type="number" step=".01" min=".01" value="{{ old('amount', $budget?->amount) }}" required placeholder="e.g. 15000.00">
                        </label>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="secondary" onclick="closeBudgetModal()">Cancel</button>
                        <button type="submit" class="button">Save budget</button>
                    </div>
                </form>
            </div>
        </dialog>
    @endif

    <script>
        function openBudgetModal() {
            const modal = document.getElementById('budgetModal');
            if (modal && modal.showModal) {
                modal.showModal();
            }
        }

        function closeBudgetModal() {
            const modal = document.getElementById('budgetModal');
            if (modal) {
                modal.close();
            }
        }

        document.getElementById('budgetModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeBudgetModal();
            }
        });

        const ctx = document.getElementById('trend')?.getContext('2d');
        if (ctx) {
            const gradient = ctx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, 'rgba(79, 70, 229, 0.25)');
            gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        data: @json($values),
                        borderColor: '#4f46e5',
                        borderWidth: 2.5,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#4f46e5',
                        pointHoverRadius: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            cornerRadius: 8,
                            titleFont: { family: 'Plus Jakarta Sans', weight: '700' },
                            bodyFont: { family: 'Plus Jakarta Sans' },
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
                            grid: { color: '#f1f5f9' },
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
