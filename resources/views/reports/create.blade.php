@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Help & Support</p>
            <h1>Report a Problem</h1>
            <p class="muted">Share an issue with the Xpend support administrator. Please do not include passwords or confidential details.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <form method="post" action="{{ route('reports.store') }}">
            @csrf

            <label>
                Subject
                <input name="subject" required maxlength="140" value="{{ old('subject') }}" placeholder="Brief summary of the issue">
            </label>

            <label>
                Problem Description
                <textarea name="message" required maxlength="3000" placeholder="Please describe what happened and steps to reproduce...">{{ old('message') }}</textarea>
            </label>

            <button type="submit" class="button">Submit report</button>
        </form>
    </section>
@endsection
