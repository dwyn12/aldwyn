@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Shared spending</p>
            <h1>Household</h1>
        </div>
    </div>

    @if(! $household)
        <section class="panel form-panel">
            <h2>Create a shared household</h2>
            <p class="muted">
                {{ auth()->user()->isPartner()
                    ? 'Create a partner household for you and one other person.'
                    : (auth()->user()->isFamily()
                        ? 'Create a shared household for your family to track spending together.'
                        : 'Create a space for your partner or family to track spending together.') }}
            </p>

            <form method="post" action="{{ route('household.create') }}">
                @csrf

                <label>
                    Household name
                    <input name="name" required maxlength="100" placeholder="e.g. Galope Family">
                </label>

                <button>Create household</button>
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
                        <small>{{ $member->pivot->role }}</small>

                        @if(auth()->id() === $household->owner_id && $member->id !== $household->owner_id)
                            <form method="post" action="{{ route('household.remove', [$household, $member->id]) }}">
                                @csrf
                                <button class="link danger-text" onclick="return confirm('Remove this member?')">
                                    Remove
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </article>

            @if(auth()->id() === $household->owner_id)
                <article class="panel form-panel">
                    <h2>Invite a member</h2>
                    <p class="muted">
                        {{ auth()->user()->isPartner()
                            ? 'Partner households can only include one additional member.'
                            : 'They can accept the invitation when signed in to this email.' }}
                    </p>

                    <form method="post" action="{{ route('household.invite', $household) }}">
                        @csrf

                        <label>
                            Email
                            <input name="email" type="email" required>
                        </label>

                        <button>Create invitation</button>
                    </form>
                </article>
            @endif
        </section>
    @endif

    @if($invitations->isNotEmpty())
        <section class="panel">
            <h2>Pending invitations</h2>

            @foreach($invitations as $invitation)
                <div class="member">
                    <b>{{ $invitation->household->name }}</b>
                    <small>Expires {{ $invitation->expires_at->format('M j') }}</small>
                    <form method="post" action="{{ route('invitations.accept', $invitation) }}">
                        @csrf
                        <button>Join</button>
                    </form>
                </div>
            @endforeach
        </section>
    @endif
@endsection
