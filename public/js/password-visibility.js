(() => {
    const eyeIcon = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M2.5 12s3.4-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.4 6.5-9.5 6.5S2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/></svg>';
    const eyeOffIcon = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 3 18 18M10.6 5.7A9.8 9.8 0 0 1 12 5.5c6.1 0 9.5 6.5 9.5 6.5a16.4 16.4 0 0 1-3.1 3.7M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.4 6.5 9.5 6.5c1.4 0 2.7-.4 3.8-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>';

    function addToggle(input) {
        if (input.dataset.passwordToggleReady === 'true' || input.disabled) return;

        const wrapper = document.createElement('span');
        wrapper.className = 'password-field';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);
        input.classList.add('password-field__input');
        input.dataset.passwordToggleReady = 'true';

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'password-visibility-toggle';
        button.setAttribute('aria-label', 'Afficher le mot de passe');
        button.setAttribute('aria-pressed', 'false');
        button.title = 'Afficher le mot de passe';
        button.innerHTML = eyeIcon;

        button.addEventListener('click', () => {
            const reveal = input.type === 'password';
            input.type = reveal ? 'text' : 'password';
            button.setAttribute('aria-label', reveal ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            button.setAttribute('aria-pressed', String(reveal));
            button.title = reveal ? 'Masquer le mot de passe' : 'Afficher le mot de passe';
            button.innerHTML = reveal ? eyeOffIcon : eyeIcon;
        });

        wrapper.appendChild(button);
    }

    function initialize(root = document) {
        root.querySelectorAll('input[type="password"]').forEach(addToggle);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => initialize(), { once: true });
    } else {
        initialize();
    }

    document.addEventListener('focusin', (event) => {
        if (event.target instanceof HTMLInputElement && event.target.type === 'password') {
            addToggle(event.target);
        }
    });
})();
