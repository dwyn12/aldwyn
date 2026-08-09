@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>Households</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}">Back</a>
    </div>

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Owner</th>
                    <th>Members</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groups as $group)
                    <tr>
                        <td>{{ $group->name }}</td>
                        <td>{{ $group->owner->name }}</td>
                        <td>{{ $group->members_count }}</td>
                        <td>{{ $group->created_at->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">No households yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $groups->links() }}
    </section>
@endsection
