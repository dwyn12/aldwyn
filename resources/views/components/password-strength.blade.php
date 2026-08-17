<div
    id="{{ $inputId }}-strength"
    class="password-strength"
    data-password-strength
    data-password-for="{{ $inputId }}"
>
    <div class="password-strength__heading">
        <span>Password strength</span>
        <span data-strength-label>Start typing</span>
    </div>

    <div
        class="password-strength__track"
        role="progressbar"
        aria-label="Password requirements met"
        aria-valuemin="0"
        aria-valuemax="5"
        aria-valuenow="0"
        data-strength-track
    >
        <span data-strength-meter></span>
    </div>

    <ul class="password-requirements" aria-label="Password requirements">
        <li data-password-rule="length">At least 14 characters</li>
        <li data-password-rule="lowercase">One lowercase letter</li>
        <li data-password-rule="uppercase">One uppercase letter</li>
        <li data-password-rule="number">One number</li>
        <li data-password-rule="special">One special character</li>
    </ul>

    <span class="visually-hidden" aria-live="polite" data-strength-status>
        0 of 5 password requirements met.
    </span>
</div>
