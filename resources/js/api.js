const API_BASE = '/api';

class ApiClient {
    constructor() {
        this.token = localStorage.getItem('access_token') || '';
    }

    setToken(token) {
        this.token = token;
        if (token) {
            localStorage.setItem('access_token', token);
        } else {
            localStorage.removeItem('access_token');
        }
    }

    isAuthenticated() {
        return Boolean(this.token);
    }

    async request(method, path, body = null) {
        const headers = {
            Accept: 'application/json',
            'Content-Type': 'application/json',
        };

        if (this.token) {
            headers.Authorization = `Bearer ${this.token}`;
        }

        const options = { method, headers };

        if (body !== null) {
            options.body = JSON.stringify(body);
        }

        const response = await fetch(`${API_BASE}${path}`, options);
        let data = null;

        try {
            data = await response.json();
        } catch {
            data = null;
        }

        if (!response.ok) {
            const error = new Error(data?.message || 'Request failed');
            error.status = response.status;
            error.errors = data?.errors || {};
            throw error;
        }

        return data;
    }

    register(payload) {
        return this.request('POST', '/auth/register', payload);
    }

    login(payload) {
        return this.request('POST', '/auth/login', payload);
    }

    logout() {
        return this.request('POST', '/auth/logout');
    }

    me() {
        return this.request('GET', '/auth/me');
    }

    getOrders(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request('GET', `/orders${query ? `?${query}` : ''}`);
    }

    getOrder(id) {
        return this.request('GET', `/orders/${id}`);
    }

    createOrder(payload) {
        return this.request('POST', '/orders', payload);
    }

    updateOrder(id, payload) {
        return this.request('PUT', `/orders/${id}`, payload);
    }

    deleteOrder(id) {
        return this.request('DELETE', `/orders/${id}`);
    }

    getPayments(params = {}) {
        const query = new URLSearchParams(params).toString();
        return this.request('GET', `/payments${query ? `?${query}` : ''}`);
    }

    processPayment(orderId, payload) {
        return this.request('POST', `/orders/${orderId}/payments`, payload);
    }
}

export const api = new ApiClient();

export function formatMoney(value) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(Number(value));
}

export function statusBadgeClass(status) {
    const map = {
        pending: 'badge-pending',
        confirmed: 'badge-confirmed',
        cancelled: 'badge-cancelled',
        successful: 'badge-successful',
        failed: 'badge-failed',
    };

    return map[status] || 'badge-pending';
}

export function escapeHtml(value) {
    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}
