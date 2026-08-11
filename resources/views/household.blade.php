@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Shared Spending</p>
            <h1>Household Management</h1>
        </div>
    </div>

    @if(! $household)
        <section class="panel form-panel">
            <h2>Create a Shared Household</h2>
            <p class="muted">
                {{ auth()->user()->isPartner()
                    ? 'Create a shared household for you and one other person.'
                    : 'Create a space for your partner or family to track spending together.' }}
            </p>

            <form method="post" action="{{ route('household.create') }}">
                @csrf

                <label>
                    Household Name
                    <input name="name" required maxlength="100" placeholder="e.g. Galope Household">
                </label>

                <button type="submit" class="button">Create household</button>
            </form>
        </section>
    @else
        <section class="grid">
            <article class="panel">
                <div class="panel-head">
                    <div>
                        <h2>{{ $household->name }}</h2>
                        <p class="muted">Owned by {{ $household->owner->name }}</p>
                    </div>
                </div>

                <h3>Members</h3>

                @foreach($household->members as $member)
                    <div class="member">
                        <span>{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                        <b>{{ $member->name }}</b>
                        <small>{{ ucfirst($member->pivot->role) }}</small>

                        @if(auth()->id() === $household->owner_id && $member->id !== $household->owner_id)
                            <form method="post" action="{{ route('household.remove', [$household, $member->id]) }}">
                                @csrf
                                <button type="submit" class="link danger-text" onclick="return confirm('Remove this member?')">
                                    Remove
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </article>

            @if(auth()->id() === $household->owner_id)
                <article class="panel form-panel">
                    <h2>Invite a Member</h2>
                    <p class="muted">
                        {{ auth()->user()->isPartner()
                            ? 'Shared households can include one additional member.'
                            : 'They can accept the invitation when signed in with this email.' }}
                    </p>

                    <form method="post" action="{{ route('household.invite', $household) }}">
                        @csrf

                        <label>
                            Member Email Address
                            <input name="email" type="email" required placeholder="partner@example.com">
                        </label>

                        <button type="submit" class="button">Send invitation</button>
                    </form>
                </article>
            @endif
        </section>
    @endif

    @if($invitations->isNotEmpty())
        <section class="panel">
            <h2>Pending Household Invitations</h2>

            @foreach($invitations as $invitation)
                <div class="member">
                    <b>{{ $invitation->household->name }}</b>
                    <small>Expires {{ $invitation->expires_at->format('M j, Y') }}</small>
                    <form method="post" action="{{ route('invitations.accept', $invitation) }}">
                        @csrf
                        <button type="submit" class="button">Join household</button>
                    </form>
                </div>
            @endforeach
        </section>
    @endif
@endsection
