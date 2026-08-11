@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $expense->exists ? 'Update transaction' : 'New transaction' }}</p>
            <h1>{{ $expense->exists ? 'Edit Expense' : 'Add Expense' }}</h1>
        </div>
        <a href="{{ route('expenses.index') }}" class="button secondary">&larr; Back to expenses</a>
    </div>

    <section class="panel form-panel">
        <form method="post" enctype="multipart/form-data" action="{{ $expense->exists ? route('expenses.update', $expense) : route('expenses.store') }}">
            @csrf
            @if($expense->exists)
                @method('PUT')
            @endif

            <label>
                Expense Title
                <input name="title" value="{{ old('title', $expense->title) }}" required maxlength="120" placeholder="e.g. Groceries at Supermarket">
            </label>

            <div class="two">
                <label>
                    Amount (₱)
                    <input name="amount" type="number" min=".01" step=".01" value="{{ old('amount', $expense->amount) }}" required placeholder="0.00">
                </label>

                <label>
                    Category
                    <select name="category_id" required>
                        <option value="">Choose category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $expense->category_id) == $category->id)>
                                {{ $category->icon }} {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>

            <label>
                Expense Date
                <input value="{{ now()->format('F j, Y') }}" disabled>
                <span class="hint">Set automatically by system for today's date.</span>
            </label>

            <label>
                Notes & Details
                <textarea name="notes" maxlength="2000" placeholder="Add optional details or items bought...">{{ old('notes', $expense->notes) }}</textarea>
            </label>

            <label>
                Proof of Purchase (Receipt Image)
                <input name="receipt" type="file" accept="image/jpeg,image/png,image/webp" onchange="const p=document.getElementById('preview'); p.src=URL.createObjectURL(this.files[0]); p.hidden=false;">
                <span class="hint">JPG, JPEG, PNG, or WebP &middot; 5 MB maximum.</span>
            </label>

            <img id="preview" class="preview" hidden alt="Receipt preview">
            @if($expense->receipt_path)
                <div style="margin-bottom: 16px;">
                    <p class="hint" style="font-weight: 700; margin-bottom: 6px;">Current receipt attached:</p>
                    <img class="preview" src="{{ route('expenses.receipt', $expense) }}" alt="Current receipt">
                </div>
            @endif

            <div style="margin-top: 24px;">
                <button type="submit" class="button">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    <span>{{ $expense->exists ? 'Save Changes' : 'Save Expense' }}</span>
                </button>
            </div>
        </form>
    </section>
@endsection
