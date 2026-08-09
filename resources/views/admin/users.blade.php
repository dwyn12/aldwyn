@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>User accounts</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}">Back</a>
    </div>

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->usage_mode }}</td>
                        <td><span class="badge {{ $user->status }}">{{ $user->status }}</span></td>
                        <td>
                            @if($user->id !== auth()->id())
                                <form method="post" action="{{ route('admin.users.toggle', $user) }}">
                                    @csrf
                                    <button class="secondary">{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $users->links() }}
    </section>
@endsection
