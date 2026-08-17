@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Administration</p>
            <h1>Problem Reports</h1>
        </div>
    </div>

    @include('admin._nav')

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Report Issue</th>
                    <th>Reported By</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td>
                            <b style="display: block; font-size: 15px; color: var(--text-main);">{{ $report->subject }}</b>
                            <small>{{ $report->message }}</small>
                        </td>
                        <td>{{ $report->user->name }}</td>
                        <td>{{ $report->created_at->format('M j, Y') }}</td>
                        <td>
                            <form method="post" action="{{ route('admin.reports.update', $report) }}">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" style="margin: 0; padding: 6px 10px; width: auto; font-size: 13px;">
                                    <option value="open" @selected($report->status === 'open')>Open</option>
                                    <option value="in_progress" @selected($report->status === 'in_progress')>In Progress</option>
                                    <option value="resolved" @selected($report->status === 'resolved')>Resolved</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">No reports submitted yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="padding: 16px;">
            {{ $reports->links() }}
        </div>
    </section>
@endsection
