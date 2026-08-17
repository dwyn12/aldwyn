@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $expense->exists ? 'Update transaction' : 'New transaction' }}</p>
            <h1>{{ $expense->exists ? 'Edit Expense' : 'Add Expense' }}</h1>
        </div>
        <a href="{{ route('expenses.index') }}" class="button secondary">Back to expenses</a>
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
                                {{ $category->name }}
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
                <button type="submit" class="button">{{ $expense->exists ? 'Save changes' : 'Save expense' }}</button>
            </div>
        </form>
    </section>
@endsection
