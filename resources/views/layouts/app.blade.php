<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Order & Payment Dashboard')</title>
    @fonts
    @vite(['resources/css/app.css', ...($viteEntries ?? ['resources/js/app.js'])])
</head>
<body class="bg-slate-100 text-slate-900">
    @yield('content')

    <div id="loading-overlay" class="fixed inset-0 z-50 hidden bg-white/60 backdrop-blur-sm">
        <div class="flex h-full items-center justify-center">
            <div class="h-10 w-10 animate-spin rounded-full border-4 border-indigo-200 border-t-indigo-600"></div>
        </div>
    </div>
    <div id="toast" class="fixed bottom-6 right-6 z-50 hidden rounded-lg px-4 py-3 text-sm text-white shadow-lg"></div>
</body>
</html>
