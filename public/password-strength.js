'use strict';

document.querySelectorAll('[data-password-strength]').forEach((checker) => {
    const input = document.getElementById(checker.dataset.passwordFor);

    if (!input) {
        return;
    }

    const tests = {
        length: (value) => value.length >= 14,
        lowercase: (value) => /[a-z]/.test(value),
        uppercase: (value) => /[A-Z]/.test(value),
        number: (value) => /\d/.test(value),
        special: (value) => /[^A-Za-z0-9\s]/.test(value),
    };
    const labels = ['Start typing', 'Weak', 'Weak', 'Fair', 'Good', 'Strong'];
    const label = checker.querySelector('[data-strength-label]');
    const meter = checker.querySelector('[data-strength-meter]');
    const track = checker.querySelector('[data-strength-track]');
    const status = checker.querySelector('[data-strength-status]');

    const updateStrength = () => {
        const value = input.value;
        let score = 0;

        Object.entries(tests).forEach(([rule, test]) => {
            const isMet = test(value);
            const item = checker.querySelector(`[data-password-rule="${rule}"]`);

            item.classList.toggle('is-met', isMet);
            score += isMet ? 1 : 0;
        });

        checker.dataset.score = value ? score : 0;
        label.textContent = value ? labels[score] : labels[0];
        meter.style.width = `${score * 20}%`;
        track.setAttribute('aria-valuenow', score);
        status.textContent = `${score} of 5 password requirements met.`;

        input.setCustomValidity(value && score < 5
            ? 'Use at least 14 characters with uppercase and lowercase letters, a number, and a special character.'
            : '');
    };

    input.addEventListener('input', updateStrength);
    updateStrength();
});
