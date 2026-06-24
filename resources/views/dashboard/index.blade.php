@extends('layouts.app', ['viteEntries' => ['resources/js/dashboard.js']])

@section('title', 'Dashboard')

@section('content')
<div class="flex min-h-screen">
    <aside class="hidden w-64 flex-col border-r border-slate-200 bg-white lg:flex">
        <div class="border-b border-slate-200 px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600 text-sm font-bold text-white">OP</div>
                <div>
                    <p class="font-semibold text-slate-900">OrderPay</p>
                    <p class="text-xs text-slate-500">Management Dashboard</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 space-y-1 p-4">
            <button id="nav-orders" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium bg-indigo-600 text-white">
                <span>Orders</span>
            </button>
            <button id="nav-payments" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                <span>Payments</span>
            </button>
        </nav>

        <div class="border-t border-slate-200 p-4">
            <p id="user-name" class="truncate text-sm font-medium text-slate-900">User</p>
            <button id="logout-btn" class="mt-2 text-sm text-slate-500 hover:text-red-600">Sign out</button>
        </div>
    </aside>

    <main class="flex-1">
        <header class="border-b border-slate-200 bg-white px-4 py-4 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-semibold text-slate-900">Dashboard</h1>
                    <p class="text-sm text-slate-500">Manage orders and process payments via the API</p>
                </div>
                <div class="flex gap-2 lg:hidden">
                    <button onclick="document.getElementById('nav-orders').click()" class="btn-secondary text-xs">Orders</button>
                    <button onclick="document.getElementById('nav-payments').click()" class="btn-secondary text-xs">Payments</button>
                </div>
            </div>
        </header>

        <div class="p-4 lg:p-8">
            <section id="orders-panel">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <select id="order-filter" class="input w-auto">
                            <option value="">All statuses</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <button id="refresh-orders" class="btn-secondary">Refresh</button>
                    </div>
                    <button id="create-order-btn" class="btn-primary">+ New Order</button>
                </div>

                <div class="card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Customer</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Total</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="orders-table-body"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <section id="payments-panel" class="hidden">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-900">All Payments</h2>
                    <button id="refresh-payments" class="btn-secondary">Refresh</button>
                </div>

                <div class="card overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Payment ID</th>
                                    <th class="px-4 py-3">Order</th>
                                    <th class="px-4 py-3">Method</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Amount</th>
                                    <th class="px-4 py-3">Gateway</th>
                                </tr>
                            </thead>
                            <tbody id="payments-table-body"></tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>

@include('dashboard.partials.modals')
@endsection
