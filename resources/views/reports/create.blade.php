@extends('layouts.app')
@section('content')
<div class="page-head"><div><p class="eyebrow">Support</p><h1>Report a problem</h1><p class="muted">Share an issue with the Xpend administrator. Do not include passwords or sensitive payment information.</p></div></div>
<section class="panel form-panel"><form method="post" action="{{ route('reports.store') }}">@csrf<label>Subject<input name="subject" required maxlength="140" value="{{ old('subject') }}"></label><label>What happened?<textarea name="message" required maxlength="3000">{{ old('message') }}</textarea></label><button>Send report</button></form></section>
@endsection
