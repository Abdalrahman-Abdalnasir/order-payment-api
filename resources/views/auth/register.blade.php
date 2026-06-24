@extends('layouts.app', ['viteEntries' => ['resources/js/auth.js']])

@section('title', 'Register')

@section('content')
<div class="flex min-h-screen items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">OP</div>
            <h1 class="text-2xl font-bold text-slate-900">Create account</h1>
            <p class="mt-2 text-sm text-slate-500">Register to access the dashboard</p>
        </div>

        <div class="card p-6">
            <form id="register-form" class="space-y-4">
                <div>
                    <label class="label" for="auth-name">Name</label>
                    <input id="auth-name" type="text" class="input" placeholder="John Doe" required>
                </div>

                <div>
                    <label class="label" for="auth-email">Email</label>
                    <input id="auth-email" type="email" class="input" placeholder="you@example.com" required>
                </div>

                <div>
                    <label class="label" for="auth-password">Password</label>
                    <input id="auth-password" type="password" class="input" placeholder="Min. 8 characters" required>
                </div>

                <div>
                    <label class="label" for="auth-password-confirm">Confirm Password</label>
                    <input id="auth-password-confirm" type="password" class="input" required>
                </div>

                <div id="auth-errors"></div>

                <button type="submit" class="btn-primary w-full">Register</button>
            </form>

            <p class="mt-4 text-center text-sm text-slate-500">
                Already have an account?
                <a href="{{ url('/login') }}" class="font-medium text-indigo-600 hover:text-indigo-700">Sign in</a>
            </p>
        </div>
    </div>
</div>
@endsection
