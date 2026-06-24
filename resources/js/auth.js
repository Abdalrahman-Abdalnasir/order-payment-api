import { api } from './api';
import { showErrors, showToast, setLoading } from './ui';

function $(id) {
    return document.getElementById(id);
}

document.addEventListener('DOMContentLoaded', () => {
    if (api.isAuthenticated()) {
        window.location.href = '/dashboard';
        return;
    }

    const loginForm = $('login-form');
    const registerForm = $('register-form');

    loginForm?.addEventListener('submit', handleLogin);
    registerForm?.addEventListener('submit', handleRegister);
});

async function handleLogin(e) {
    e.preventDefault();
    const errors = $('auth-errors');
    errors.innerHTML = '';

    setLoading(true);

    try {
        const response = await api.login({
            email: $('auth-email').value,
            password: $('auth-password').value,
        });

        api.setToken(response.access_token);
        showToast('Welcome back!', 'success');
        window.location.href = '/dashboard';
    } catch (error) {
        showErrors(error, errors);
    } finally {
        setLoading(false);
    }
}

async function handleRegister(e) {
    e.preventDefault();
    const errors = $('auth-errors');
    errors.innerHTML = '';

    setLoading(true);

    try {
        const response = await api.register({
            name: $('auth-name').value,
            email: $('auth-email').value,
            password: $('auth-password').value,
            password_confirmation: $('auth-password-confirm').value,
        });

        api.setToken(response.access_token);
        showToast('Account created successfully.', 'success');
        window.location.href = '/dashboard';
    } catch (error) {
        showErrors(error, errors);
    } finally {
        setLoading(false);
    }
}
