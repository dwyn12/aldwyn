@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $household ? $household->name : 'Personal budget' }}</p>
            <h1>Good day, {{ auth()->user()->name }}.</h1>
            <p class="muted">Here’s your spending snapshot for {{ now()->format('F j') }}.</p>
        </div>

        <a class="button" href="{{ route('expenses.create') }}">+ Add expense</a>
    </div>

    <section class="stats">
        <article>
            <small>Spent today</small>
            <strong>₱{{ number_format($todayTotal,2) }}</strong>
            <span>{{ $todayCount }} {{ Str::plural('expense',$todayCount) }}</span>
        </article>

        <article>
            <small>{{ $household ? 'Household this month' : 'This month' }}</small>
            <strong>₱{{ number_format($monthTotal,2) }}</strong>
            <span>{{ now()->format('F Y') }}</span>
        </article>

        <article>
            <small>Top category</small>
            <strong>{{ $top?->category?->name ?? '—' }}</strong>
            <span>{{ $top ? '₱'.number_format($top->total,2) : 'No expenses yet' }}</span>
        </article>

        <article>
            <div class="stats-head">
                <small>Remaining budget</small>
                @if(! $household || $household->owner_id === auth()->id())
                    <button type="button" class="budget-setter-btn" onclick="openBudgetModal()" title="{{ $budget ? 'Edit budget' : 'Set budget' }}">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        <span>{{ $budget ? 'Edit' : 'Set budget' }}</span>
                    </button>
                @endif
            </div>
            <strong>{{ $budget ? '₱'.number_format(max(0, $budget->amount - $monthTotal),2) : 'Not set' }}</strong>
            <span>{{ $budget && $monthTotal >= $budget->amount ? 'Budget reached' : 'Monthly budget' }}</span>
        </article>
    </section>

    <section class="grid">
        <article class="panel chart">
            <div class="panel-head">
                <div>
                    <h2>Spending trend</h2>
                </div>
                <div class="tabs">
                    <a @class(['active' => $range === 'daily']) href="{{ route('dashboard', ['range' => 'daily']) }}">Daily</a>
                    <a @class(['active' => $range === 'weekly']) href="{{ route('dashboard', ['range' => 'weekly']) }}">Weekly</a>
                    <a @class(['active' => $range === 'monthly']) href="{{ route('dashboard', ['range' => 'monthly']) }}">Monthly</a>
                </div>
            </div>

            <canvas id="trend"></canvas>
        </article>

        <article class="panel">
            <div class="panel-head">
                <h2>Budget</h2>
                <a href="{{ route('budget') }}">Manage</a>
            </div>

            @if($budget)
                <strong class="money">₱{{ number_format($budget->amount,2) }}</strong>
                <p class="muted">₱{{ number_format($monthTotal,2) }} used this month</p>
                <div class="progress">
                    <i style="width:{{ min(100, ($monthTotal / $budget->amount) * 100) }}%"></i>
                </div>

                @if($monthTotal >= $budget->amount)
                    <p class="warning">You’ve reached this month’s budget.</p>
                @endif
            @else
                <p class="empty">No budget set. <a href="{{ route('budget') }}">Set one now</a>.</p>
            @endif
        </article>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2>Recently added</h2>
                <p class="muted">Latest expenses you can access</p>
            </div>

            <a href="{{ route('expenses.index') }}">View all</a>
        </div>

        @forelse($recent as $expense)
            <a class="expense-row" href="{{ route('expenses.show', $expense) }}">
                <span class="category-icon">{{ $expense->category->icon }}</span>
                <span>
                    <b>{{ $expense->title }}</b>
                    <small>Added by {{ $expense->user->name }} · {{ $expense->expense_date->isToday() ? 'Today' : $expense->expense_date->format('M j') }}</small>
                </span>
                <strong>₱{{ number_format($expense->amount,2) }}</strong>
            </a>
        @empty
            <p class="empty">No expenses yet. <a href="{{ route('expenses.create') }}">Add your first expense</a>.</p>
        @endforelse
    </section>

    @if(! $household || $household->owner_id === auth()->id())
        <dialog id="budgetModal" class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>{{ $budget ? 'Edit Monthly Budget' : 'Set Monthly Budget' }}</h3>
                    <button type="button" class="close-btn" onclick="closeBudgetModal()">&times;</button>
                </div>
                <form method="post" action="{{ route('budget.save') }}">
                    @csrf
                    <div class="modal-body">
                        <label>
                            Budget amount (₱)
                            <input name="amount" type="number" step=".01" min=".01" value="{{ old('amount', $budget?->amount) }}" required placeholder="e.g. 1000.00">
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
            } else {
                window.location.href = "{{ route('budget') }}";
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

        new Chart(document.getElementById('trend'), {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                    data: @json($values),
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.08)',
                    fill: true,
                    tension: .35,
                }],
            },
            options: {
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: { beginAtZero: true },
                },
            },
        });
    </script>
@endsection
