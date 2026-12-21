const setPasswordVisibility = (toggle) => {
    const input = document.getElementById(toggle.dataset.passwordToggle);

    if (!input) {
        return;
    }

    const isVisible = input.type === 'text';
    const nextLabel = isVisible ? 'نمایش رمز عبور' : 'پنهان کردن رمز عبور';

    input.type = isVisible ? 'password' : 'text';
    toggle.setAttribute('aria-label', nextLabel);
    toggle.setAttribute('title', nextLabel);
    toggle.setAttribute('aria-pressed', String(!isVisible));

    const icon = toggle.querySelector('.ti');
    icon?.classList.toggle('ti-eye', isVisible);
    icon?.classList.toggle('ti-eye-off', !isVisible);
};

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-password-toggle]');

    if (toggle) {
        setPasswordVisibility(toggle);
    }
});
