@extends('layouts.app') @section('content')

<div class="page-head">
    <div><p class="eyebrow">{{ $expense->exists?'Update transaction':'New transaction' }}</p>
    <h1>{{ $expense->exists?'Edit expense':'Add expense' }}</h1>
</div>

<a href="{{route('expenses.index')}}">Back to expenses</a>
</div>
<section class="panel form-panel">
    <form method="post" enctype="multipart/form-data" action="{{$expense->exists?route('expenses.update',$expense):route('expenses.store')}}">@csrf @if($expense->exists)@method('PUT')@endif
        <label>Expense name<input name="title" value="{{old('title',$expense->title)}}" required maxlength="120">
    </label><div class="two">
        <label>Amount<input name="amount" type="number" min=".01" step=".01" value="{{old('amount',$expense->amount)}}" required></label>
        <label>Category<select name="category_id" required><option value="">Choose category</option>
        @foreach($categories as $category)
        <option value="{{$category->id}}" @selected(old('category_id',$expense->category_id)==$category->id)>{{$category->icon}} {{$category->name}}</option>
        @endforeach
    </select>
</label>
</div>
<label>Date<input value="{{now()->format('F j, Y')}}" disabled><span class="hint">Set by the server; expenses can only be recorded today.
</span>
</label>
<label>Notes<textarea name="notes" maxlength="2000">{{old('notes',$expense->notes)}}</textarea>
</label>
<label>Photo or receipt<input name="receipt" type="file" accept="image/jpeg,image/png,image/webp" onchange="preview.src=URL.createObjectURL(this.files[0]); preview.hidden=false"><span class="hint">JPG, JPEG, PNG, or WebP · 5 MB maximum.</span></label><img id="preview" class="preview" hidden alt="Receipt preview">@if($expense->receipt_path)<img class="preview" src="{{route('expenses.receipt',$expense)}}" alt="Current receipt">@endif<button>{{$expense->exists?'Save changes':'Add expense'}}</button></form></section>@endsection
