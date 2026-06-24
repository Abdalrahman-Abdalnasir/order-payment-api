<div id="order-modal" class="fixed inset-0 z-40 hidden bg-slate-900/50 p-4">
    <div class="mx-auto mt-8 max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h3 class="text-lg font-semibold">Create Order</h3>
            <button data-close-modal class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>
        <form id="order-form" class="space-y-4 p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="order-customer-name">Customer Name</label>
                    <input id="order-customer-name" class="input" required>
                </div>
                <div>
                    <label class="label" for="order-customer-email">Email</label>
                    <input id="order-customer-email" type="email" class="input" required>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="order-customer-phone">Phone</label>
                    <input id="order-customer-phone" class="input">
                </div>
                <div>
                    <label class="label" for="order-status">Status</label>
                    <select id="order-status" class="input">
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-slate-800">Items</h4>
                    <button type="button" id="add-item-btn" class="text-sm text-indigo-600 hover:text-indigo-700">+ Add item</button>
                </div>
                <div id="order-items" class="space-y-3"></div>
            </div>

            <div id="order-form-errors"></div>

            <div class="flex justify-end gap-2 border-t border-slate-200 pt-4">
                <button type="button" data-close-modal class="btn-secondary">Cancel</button>
                <button type="submit" class="btn-primary">Create Order</button>
            </div>
        </form>
    </div>
</div>

<div id="order-detail-modal" class="fixed inset-0 z-40 hidden bg-slate-900/50 p-4">
    <div class="mx-auto mt-8 max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h3 class="text-lg font-semibold">Order Details</h3>
            <button data-close-modal class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>
        <div id="order-detail-content" class="p-6"></div>
    </div>
</div>

<div id="payment-modal" class="fixed inset-0 z-40 hidden bg-slate-900/50 p-4">
    <div class="mx-auto mt-16 w-full max-w-md rounded-xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h3 class="text-lg font-semibold">Process Payment</h3>
            <button data-close-modal class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>
        <form id="payment-form" class="space-y-4 p-6">
            <div>
                <label class="label" for="payment-method">Payment Method</label>
                <select id="payment-method" class="input">
                    <option value="credit_card">Credit Card</option>
                    <option value="paypal">PayPal</option>
                </select>
            </div>

            <div id="payment-meta-fields"></div>
            <div id="payment-form-errors"></div>

            <div class="flex justify-end gap-2 border-t border-slate-200 pt-4">
                <button type="button" data-close-modal class="btn-secondary">Cancel</button>
                <button type="submit" class="btn-primary">Process Payment</button>
            </div>
        </form>
    </div>
</div>
