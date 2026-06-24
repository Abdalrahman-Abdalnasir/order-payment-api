import { api, escapeHtml, formatMoney, statusBadgeClass } from './api';
import { setLoading, showErrors, showToast } from './ui';

const state = {
    view: 'orders',
    user: null,
    orders: [],
    payments: [],
    selectedOrder: null,
};

const els = {};

function $(id) {
    return document.getElementById(id);
}

async function bootstrap() {
    if (!api.isAuthenticated()) {
        window.location.href = '/login';
        return;
    }

    bindElements();
    bindEvents();

    setLoading(true);

    try {
        state.user = await api.me();
        els.userName.textContent = state.user.name;
        await loadOrders();
    } catch {
        api.setToken('');
        window.location.href = '/login';
    } finally {
        setLoading(false);
    }
}

function bindElements() {
    els.userName = $('user-name');
    els.logoutBtn = $('logout-btn');
    els.navOrders = $('nav-orders');
    els.navPayments = $('nav-payments');
    els.ordersPanel = $('orders-panel');
    els.paymentsPanel = $('payments-panel');
    els.ordersTable = $('orders-table-body');
    els.paymentsTable = $('payments-table-body');
    els.orderFilter = $('order-filter');
    els.refreshOrders = $('refresh-orders');
    els.refreshPayments = $('refresh-payments');
    els.createOrderBtn = $('create-order-btn');
    els.orderModal = $('order-modal');
    els.orderForm = $('order-form');
    els.orderFormErrors = $('order-form-errors');
    els.orderItems = $('order-items');
    els.addItemBtn = $('add-item-btn');
    els.paymentModal = $('payment-modal');
    els.paymentForm = $('payment-form');
    els.paymentFormErrors = $('payment-form-errors');
    els.paymentMethod = $('payment-method');
    els.paymentMetaFields = $('payment-meta-fields');
    els.orderDetailModal = $('order-detail-modal');
    els.orderDetailContent = $('order-detail-content');
}

function bindEvents() {
    els.logoutBtn.addEventListener('click', handleLogout);
    els.navOrders.addEventListener('click', () => switchView('orders'));
    els.navPayments.addEventListener('click', () => switchView('payments'));
    els.orderFilter.addEventListener('change', loadOrders);
    els.refreshOrders.addEventListener('click', loadOrders);
    els.refreshPayments.addEventListener('click', loadPayments);
    els.createOrderBtn.addEventListener('click', openCreateOrderModal);
    els.addItemBtn.addEventListener('click', () => addOrderItemRow());
    els.orderForm.addEventListener('submit', handleCreateOrder);
    els.paymentForm.addEventListener('submit', handleProcessPayment);
    els.paymentMethod.addEventListener('change', renderPaymentMetaFields);

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => closeModals());
    });

    [els.orderModal, els.paymentModal, els.orderDetailModal].forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModals();
        });
    });
}

async function handleLogout() {
    setLoading(true);

    try {
        await api.logout();
    } catch {
        // token may already be invalid
    }

    api.setToken('');
    window.location.href = '/login';
}

function switchView(view) {
    state.view = view;
    els.navOrders.classList.toggle('bg-indigo-600', view === 'orders');
    els.navOrders.classList.toggle('text-white', view === 'orders');
    els.navOrders.classList.toggle('text-slate-700', view !== 'orders');
    els.navPayments.classList.toggle('bg-indigo-600', view === 'payments');
    els.navPayments.classList.toggle('text-white', view === 'payments');
    els.navPayments.classList.toggle('text-slate-700', view !== 'payments');
    els.ordersPanel.classList.toggle('hidden', view !== 'orders');
    els.paymentsPanel.classList.toggle('hidden', view !== 'payments');

    if (view === 'payments') {
        loadPayments();
    }
}

function extractList(response) {
    return Array.isArray(response?.data) ? response.data : [];
}

function upsertOrder(order) {
    if (!order?.id) {
        return;
    }

    const index = state.orders.findIndex((item) => item.id === order.id);

    if (index >= 0) {
        state.orders[index] = order;
    } else {
        state.orders.unshift(order);
    }

    renderOrders();
}

function removeOrder(orderId) {
    state.orders = state.orders.filter((order) => order.id !== orderId);
    renderOrders();
}

function upsertPayment(payment) {
    if (!payment?.payment_id) {
        return;
    }

    const index = state.payments.findIndex((item) => item.payment_id === payment.payment_id);

    if (index >= 0) {
        state.payments[index] = payment;
    } else {
        state.payments.unshift(payment);
    }

    renderPayments();
}

async function loadOrders({ silent = false } = {}) {
    if (!silent) {
        setLoading(true);
    }

    try {
        const params = {};
        if (els.orderFilter.value) {
            params.status = els.orderFilter.value;
        }

        const response = await api.getOrders(params);
        state.orders = extractList(response);
        renderOrders();
    } catch (error) {
        showToast(error.message, 'error');
    } finally {
        if (!silent) {
            setLoading(false);
        }
    }
}

async function loadPayments({ silent = false } = {}) {
    if (!silent) {
        setLoading(true);
    }

    try {
        const response = await api.getPayments();
        state.payments = extractList(response);
        renderPayments();
    } catch (error) {
        showToast(error.message, 'error');
    } finally {
        if (!silent) {
            setLoading(false);
        }
    }
}

function renderOrders() {
    if (!state.orders.length) {
        els.ordersTable.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No orders found.</td></tr>`;
        return;
    }

    els.ordersTable.innerHTML = state.orders.map((order) => `
        <tr class="border-t border-slate-100 hover:bg-slate-50">
            <td class="px-4 py-3 text-sm font-medium text-slate-900">#${order.id}</td>
            <td class="px-4 py-3 text-sm text-slate-700">${escapeHtml(order.customer_name)}</td>
            <td class="px-4 py-3 text-sm text-slate-600">${escapeHtml(order.customer_email)}</td>
            <td class="px-4 py-3"><span class="${statusBadgeClass(order.status)}">${order.status}</span></td>
            <td class="px-4 py-3 text-sm font-medium text-slate-900">${formatMoney(order.total)}</td>
            <td class="px-4 py-3 text-right">
                <button data-action="view-order" data-id="${order.id}" class="btn-secondary px-3 py-1.5 text-xs">View</button>
            </td>
        </tr>
    `).join('');

    els.ordersTable.querySelectorAll('[data-action="view-order"]').forEach((btn) => {
        btn.addEventListener('click', () => openOrderDetail(btn.dataset.id));
    });
}

function renderPayments() {
    if (!state.payments.length) {
        els.paymentsTable.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No payments found.</td></tr>`;
        return;
    }

    els.paymentsTable.innerHTML = state.payments.map((payment) => `
        <tr class="border-t border-slate-100 hover:bg-slate-50">
            <td class="px-4 py-3 text-xs font-mono text-slate-600">${escapeHtml(payment.payment_id)}</td>
            <td class="px-4 py-3 text-sm text-slate-700">#${payment.order_id}</td>
            <td class="px-4 py-3 text-sm capitalize text-slate-600">${payment.payment_method.replace('_', ' ')}</td>
            <td class="px-4 py-3"><span class="${statusBadgeClass(payment.status)}">${payment.status}</span></td>
            <td class="px-4 py-3 text-sm font-medium text-slate-900">${formatMoney(payment.amount)}</td>
            <td class="px-4 py-3 text-sm text-slate-500">${payment.gateway}</td>
        </tr>
    `).join('');
}

function openCreateOrderModal() {
    els.orderForm.reset();
    els.orderFormErrors.innerHTML = '';
    els.orderItems.innerHTML = '';
    addOrderItemRow();
    els.orderModal.classList.remove('hidden');
}

function addOrderItemRow(values = {}) {
    const row = document.createElement('div');
    row.className = 'grid gap-3 rounded-lg border border-slate-200 p-3 md:grid-cols-4';
    row.innerHTML = `
        <div class="md:col-span-2">
            <label class="label">Product</label>
            <input type="text" name="product_name" class="input" value="${escapeHtml(values.product_name || '')}" required>
        </div>
        <div>
            <label class="label">Qty</label>
            <input type="number" name="quantity" class="input" min="1" value="${values.quantity || 1}" required>
        </div>
        <div>
            <label class="label">Price</label>
            <input type="number" name="price" class="input" min="0.01" step="0.01" value="${values.price || ''}" required>
        </div>
    `;
    els.orderItems.appendChild(row);
}

async function handleCreateOrder(e) {
    e.preventDefault();
    els.orderFormErrors.innerHTML = '';

    const items = [...els.orderItems.children].map((row) => ({
        product_name: row.querySelector('[name="product_name"]').value,
        quantity: Number(row.querySelector('[name="quantity"]').value),
        price: Number(row.querySelector('[name="price"]').value),
    }));

    setLoading(true);

    try {
        const response = await api.createOrder({
            customer_name: $('order-customer-name').value,
            customer_email: $('order-customer-email').value,
            customer_phone: $('order-customer-phone').value || null,
            status: $('order-status').value,
            items,
        });

        closeModals();
        els.orderFilter.value = '';
        upsertOrder(response.data);
        showToast('Order created successfully.', 'success');
    } catch (error) {
        showErrors(error, els.orderFormErrors);
    } finally {
        setLoading(false);
    }

    loadOrders({ silent: true });
}

async function openOrderDetail(id) {
    setLoading(true);

    try {
        const response = await api.getOrder(id);
        state.selectedOrder = response.data;
        renderOrderDetail();
        els.orderDetailModal.classList.remove('hidden');
    } catch (error) {
        showToast(error.message, 'error');
    } finally {
        setLoading(false);
    }
}

function renderOrderDetail() {
    const order = state.selectedOrder;
    if (!order) return;

    const itemsHtml = (order.items || []).map((item) => `
        <tr class="border-t border-slate-100">
            <td class="px-3 py-2 text-sm">${escapeHtml(item.product_name)}</td>
            <td class="px-3 py-2 text-sm text-center">${item.quantity}</td>
            <td class="px-3 py-2 text-sm text-right">${formatMoney(item.unit_price)}</td>
            <td class="px-3 py-2 text-sm text-right font-medium">${formatMoney(item.subtotal)}</td>
        </tr>
    `).join('');

    const paymentsHtml = (order.payments || []).length
        ? order.payments.map((p) => `
            <div class="flex items-center justify-between rounded-lg border border-slate-200 px-3 py-2 text-sm">
                <span class="font-mono text-xs text-slate-600">${escapeHtml(p.payment_id)}</span>
                <span class="${statusBadgeClass(p.status)}">${p.status}</span>
                <span class="font-medium">${formatMoney(p.amount)}</span>
            </div>
        `).join('')
        : '<p class="text-sm text-slate-500">No payments yet.</p>';

    const canPay = order.status === 'confirmed';
    const canDelete = !(order.payments || []).length;

    els.orderDetailContent.innerHTML = `
        <div class="space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Order #${order.id}</h3>
                    <p class="text-sm text-slate-500">${escapeHtml(order.customer_name)} · ${escapeHtml(order.customer_email)}</p>
                </div>
                <span class="${statusBadgeClass(order.status)}">${order.status}</span>
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <div class="card p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Total</p>
                    <p class="mt-1 text-xl font-semibold text-slate-900">${formatMoney(order.total)}</p>
                </div>
                <div class="card p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Items</p>
                    <p class="mt-1 text-xl font-semibold text-slate-900">${(order.items || []).length}</p>
                </div>
                <div class="card p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Payments</p>
                    <p class="mt-1 text-xl font-semibold text-slate-900">${(order.payments || []).length}</p>
                </div>
            </div>

            <div>
                <h4 class="mb-2 text-sm font-semibold text-slate-800">Items</h4>
                <div class="overflow-hidden rounded-lg border border-slate-200">
                    <table class="min-w-full">
                        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-3 py-2">Product</th>
                                <th class="px-3 py-2 text-center">Qty</th>
                                <th class="px-3 py-2 text-right">Price</th>
                                <th class="px-3 py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>${itemsHtml}</tbody>
                    </table>
                </div>
            </div>

            <div>
                <h4 class="mb-2 text-sm font-semibold text-slate-800">Payments</h4>
                <div class="space-y-2">${paymentsHtml}</div>
            </div>

            <div class="flex flex-wrap gap-2 border-t border-slate-200 pt-4">
                ${order.status === 'pending' ? `<button id="confirm-order-btn" class="btn-success">Confirm Order</button>` : ''}
                ${canPay ? `<button id="pay-order-btn" class="btn-primary">Process Payment</button>` : ''}
                ${canDelete ? `<button id="delete-order-btn" class="btn-danger">Delete Order</button>` : ''}
            </div>
        </div>
    `;

    $('confirm-order-btn')?.addEventListener('click', () => updateOrderStatus('confirmed'));
    $('pay-order-btn')?.addEventListener('click', openPaymentModal);
    $('delete-order-btn')?.addEventListener('click', deleteSelectedOrder);
}

async function updateOrderStatus(status) {
    setLoading(true);

    try {
        const response = await api.updateOrder(state.selectedOrder.id, { status });
        closeModals();
        upsertOrder(response.data);
        showToast(`Order marked as ${status}.`, 'success');
    } catch (error) {
        showToast(error.message, 'error');
    } finally {
        setLoading(false);
    }

    loadOrders({ silent: true });
}

async function deleteSelectedOrder() {
    if (!confirm('Delete this order?')) return;

    setLoading(true);

    try {
        const orderId = state.selectedOrder.id;
        await api.deleteOrder(orderId);
        closeModals();
        removeOrder(orderId);
        showToast('Order deleted.', 'success');
    } catch (error) {
        showToast(error.message, 'error');
    } finally {
        setLoading(false);
    }
}

function openPaymentModal() {
    els.paymentForm.reset();
    els.paymentFormErrors.innerHTML = '';
    renderPaymentMetaFields();
    els.paymentModal.classList.remove('hidden');
}

function renderPaymentMetaFields() {
    const method = els.paymentMethod.value;

    if (method === 'credit_card') {
        els.paymentMetaFields.innerHTML = `
            <div>
                <label class="label">Card Number</label>
                <input id="meta-card-number" class="input" placeholder="4242424242424242" required>
                <p class="mt-1 text-xs text-slate-500">Use 4242424242424242 for success, 4111111111111111 for decline.</p>
            </div>
        `;
    } else {
        els.paymentMetaFields.innerHTML = `
            <div>
                <label class="label">PayPal Email</label>
                <input id="meta-paypal-email" type="email" class="input" placeholder="buyer@example.com" required>
            </div>
        `;
    }
}

async function handleProcessPayment(e) {
    e.preventDefault();
    els.paymentFormErrors.innerHTML = '';

    const method = els.paymentMethod.value;
    const metadata = method === 'credit_card'
        ? { card_number: $('meta-card-number').value }
        : { paypal_email: $('meta-paypal-email').value };

    setLoading(true);

    try {
        const response = await api.processPayment(state.selectedOrder.id, {
            payment_method: method,
            metadata,
        });

        const isSuccess = response.data?.status === 'successful';
        closeModals();
        upsertPayment(response.data);

        const orderResponse = await api.getOrder(state.selectedOrder.id);
        upsertOrder(orderResponse.data);

        showToast(response.message, isSuccess ? 'success' : 'error');
    } catch (error) {
        showErrors(error, els.paymentFormErrors);
    } finally {
        setLoading(false);
    }

    loadOrders({ silent: true });
    if (state.view === 'payments') {
        loadPayments({ silent: true });
    }
}

function closeModals() {
    els.orderModal.classList.add('hidden');
    els.paymentModal.classList.add('hidden');
    els.orderDetailModal.classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', bootstrap);
