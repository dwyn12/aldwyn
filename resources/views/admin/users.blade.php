@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>User Accounts</h1>
        </div>
    </div>

    @include('admin._nav')

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Usage Mode</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td style="font-weight: 700;">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span style="text-transform: capitalize;">{{ $user->usage_mode }}</span></td>
                        <td><span class="badge {{ $user->status }}">{{ ucfirst($user->status) }}</span></td>
                        <td style="text-align: right;">
                            @if($user->id !== auth()->id())
                                <form method="post" action="{{ route('admin.users.destroy', $user) }}" style="display: inline-block;" onsubmit="return confirm('Delete this user? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button secondary" style="padding: 6px 12px; font-size: 13px;">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="padding: 16px;">
            {{ $users->links() }}
        </div>
    </section>
@endsection
