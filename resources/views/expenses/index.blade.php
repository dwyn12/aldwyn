@extends('layouts.app') @section('content')<div class="page-head">
    <div>
        <p class="eyebrow">Transactions</p>
        <h1>Expenses</h1>
    </div>
    <a class="button" href="{{route('expenses.create')}}">+ Add expense</a>
</div>

<form class="filters" method="get">
    <input name="search" placeholder="Search expense name" value="{{request('search')}}">
    <select name="category">
        <option value="">All categories</option>@foreach($categories as $category)
        <option value="{{$category->id}}" @selected(request('category')==$category->id)>{{$category->name}}</option>@endforeach
    </select>
    <input name="person" placeholder="Added by" value="{{request('person')}}">
    <input name="amount" type="number" step=".01" placeholder="Exact amount" value="{{request('amount')}}">
    <button>Filter</button>
    <a href="{{route('expenses.index')}}">Clear</a>
</form><section class="panel table-wrap">
    <table>
        <thead>
            <tr>
                <th>Expense</th>
                <th>Category</th>
                <th>Date</th>
                <th>Added by</th>
                <th>Proof</th>
                <th>Amount</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
                <tr>
                    <td><a href="{{route('expenses.show',$expense)}}"><b>{{$expense->title}}</b><small>{{$expense->notes}}</small></a></td>
                    <td>{{$expense->category->name}}</td>
                    <td>{{$expense->expense_date->format('M j, Y')}}</td>
                    <td>{{$expense->user->name}}</td>
                    <td>{{$expense->receipt_path?'Attached':'—'}}</td>
                    <td><b>₱{{number_format($expense->amount,2)}}</b></td>
                    <td><a href="{{route('expenses.show',$expense)}}">View</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">No matching expenses.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{$expenses->links()}}
</section>
@endsection
