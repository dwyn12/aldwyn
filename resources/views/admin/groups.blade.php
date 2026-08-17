@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>Households</h1>
        </div>
    </div>

    @include('admin._nav')

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Household Name</th>
                    <th>Owner</th>
                    <th>Members</th>
                    <th>Created On</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groups as $group)
                    <tr>
                        <td style="font-weight: 700;">{{ $group->name }}</td>
                        <td>{{ $group->owner->name }}</td>
                        <td><span class="badge active">{{ $group->members_count }} {{ Str::plural('member', $group->members_count) }}</span></td>
                        <td>{{ $group->created_at->format('M j, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">No households registered yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="padding: 16px;">
            {{ $groups->links() }}
        </div>
    </section>
@endsection
