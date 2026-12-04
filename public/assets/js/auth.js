(function () {
    'use strict';

    /**
     * Alterna entre password e text nos campos indicados por data-toggle-password.
     */
    function initPasswordToggles() {
        const toggles = document.querySelectorAll('[data-toggle-password]');

        toggles.forEach((button) => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-toggle-password');
                const input = targetId ? document.getElementById(targetId) : null;
                const icon = button.querySelector('i');

                if (!input) return;

                const showText = input.type === 'password';
                input.type = showText ? 'text' : 'password';

                if (icon) {
                    icon.classList.toggle('bi-eye', !showText);
                    icon.classList.toggle('bi-eye-slash', showText);
                }

                button.setAttribute(
                    'aria-label',
                    showText ? 'Ocultar senha' : 'Mostrar senha'
                );
            });
        });
    }

    /**
     * Cria ou atualiza a mensagem de erro logo abaixo do campo/grupo.
     */
    function setFieldError(input, message) {
        clearFieldError(input);

        input.classList.add('is-invalid');
        input.setAttribute('aria-invalid', 'true');

        const errorEl = document.createElement('span');
        errorEl.className = 'auth-error js-client-error';
        errorEl.textContent = message;

        const container = input.closest('.auth-password-wrap') || input;
        container.insertAdjacentElement('afterend', errorEl);
    }

    /**
     * Remove apenas erros gerados no cliente para não apagar erros vindos do Laravel.
     */
    function clearFieldError(input) {
        input.classList.remove('is-invalid');
        input.removeAttribute('aria-invalid');

        const container = input.closest('.auth-password-wrap') || input;
        const nextEl = container.nextElementSibling;

        if (nextEl && nextEl.classList.contains('js-client-error')) {
            nextEl.remove();
        }
    }

    function isValidEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
    }

    /**
     * Valida os campos do formulário antes do submit.
     */
    function validateForm(form) {
        let valid = true;
        let firstInvalid = null;

        const inputs = form.querySelectorAll('input.auth-input');
        inputs.forEach((input) => clearFieldError(input));

        const nameInput = form.querySelector('input[name="name"]');
        if (nameInput && !nameInput.value.trim()) {
            setFieldError(nameInput, 'Informe o seu nome completo.');
            valid = false;
            firstInvalid = firstInvalid || nameInput;
        }

        const emailInput = form.querySelector('input[name="email"]');
        if (emailInput) {
            const emailVal = emailInput.value.trim();
            if (!emailVal) {
                setFieldError(emailInput, 'Informe o seu endereço de e-mail.');
                valid = false;
                firstInvalid = firstInvalid || emailInput;
            } else if (!isValidEmail(emailVal)) {
                setFieldError(emailInput, 'Introduza um endereço de e-mail válido.');
                valid = false;
                firstInvalid = firstInvalid || emailInput;
            }
        }

        const passwordInput = form.querySelector('input[name="password"]');
        if (passwordInput && !passwordInput.value) {
            setFieldError(passwordInput, 'Informe a sua senha.');
            valid = false;
            firstInvalid = firstInvalid || passwordInput;
        }

        const confirmInput = form.querySelector('input[name="password_confirmation"]');
        if (confirmInput && passwordInput) {
            if (!confirmInput.value) {
                setFieldError(confirmInput, 'Confirme a sua senha.');
                valid = false;
                firstInvalid = firstInvalid || confirmInput;
            } else if (confirmInput.value !== passwordInput.value) {
                setFieldError(confirmInput, 'As senhas não coincidem.');
                valid = false;
                firstInvalid = firstInvalid || confirmInput;
            }
        }

        if (!valid && firstInvalid) {
            firstInvalid.focus();
        }

        return valid;
    }

    /**
     * Limpa o erro do campo assim que o utilizador começa a digitar.
     */
    function initLiveCleanup() {
        document.querySelectorAll('[data-auth-form] input.auth-input').forEach((input) => {
            input.addEventListener('input', () => clearFieldError(input));
        });
    }

    /**
     * Gere o envio dos formulários de autenticação.
     */
    function initAuthForms() {
        const forms = document.querySelectorAll('[data-auth-form]');

        forms.forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!validateForm(form)) {
                    event.preventDefault();
                    return;
                }

                const submitBtn = form.querySelector('[data-auth-submit]');
                if (submitBtn && !submitBtn.disabled) {
                    if (!submitBtn.dataset.originalText) {
                        submitBtn.dataset.originalText = submitBtn.textContent.trim();
                    }
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'A processar...';
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initPasswordToggles();
        initLiveCleanup();
        initAuthForms();
    });
})();