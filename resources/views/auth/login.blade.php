@extends('layouts.app', ['viteEntries' => ['resources/js/auth.js']])

@section('title', 'Login')

@section('content')
<div class="flex min-h-screen items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">OP</div>
            <h1 class="text-2xl font-bold text-slate-900">Order & Payment API</h1>
            <p class="mt-2 text-sm text-slate-500">Sign in to manage orders and payments</p>
        </div>

        <div class="card p-6">
            <h2 class="text-lg font-semibold text-slate-900">Sign in</h2>
            <p class="mt-1 text-sm text-slate-500">Use your account credentials to continue.</p>

            <div class="mt-4 rounded-lg border border-indigo-100 bg-indigo-50 px-4 py-3 text-sm text-indigo-900">
                <p class="font-medium">Demo account</p>
                <p class="mt-1">Email: <code class="rounded bg-white px-1">admin@example.com</code></p>
                <p>Password: <code class="rounded bg-white px-1">password</code></p>
            </div>

            <form id="login-form" class="mt-6 space-y-4">
                <div>
                    <label class="label" for="auth-email">Email</label>
                    <input id="auth-email" type="email" class="input" value="admin@example.com" required>
                </div>

                <div>
                    <label class="label" for="auth-password">Password</label>
                    <input id="auth-password" type="password" class="input" value="password" required>
                </div>

                <div id="auth-errors"></div>

                <button type="submit" class="btn-primary w-full">Sign in</button>
            </form>

            <p class="mt-4 text-center text-sm text-slate-500">
                Don't have an account?
                <a href="{{ url('/register') }}" class="font-medium text-indigo-600 hover:text-indigo-700">Register</a>
            </p>
        </div>
    </div>
</div>
@endsection
