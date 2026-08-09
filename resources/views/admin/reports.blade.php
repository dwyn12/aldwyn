@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>Problem reports</h1>
        </div>
        <a href="{{ route('admin.dashboard') }}">Back</a>
    </div>

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Reported by</th>
                    <th>Created</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td>
                            <b>{{ $report->subject }}</b>
                            <small>{{ $report->message }}</small>
                        </td>
                        <td>{{ $report->user->name }}</td>
                        <td>{{ $report->created_at->format('M j, Y') }}</td>
                        <td>
                            <form method="post" action="{{ route('admin.reports.update', $report) }}">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()">
                                    <option value="open" @selected($report->status === 'open')>Open</option>
                                    <option value="in_progress" @selected($report->status === 'in_progress')>In progress</option>
                                    <option value="resolved" @selected($report->status === 'resolved')>Resolved</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">No reports submitted.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $reports->links() }}
    </section>
@endsection
