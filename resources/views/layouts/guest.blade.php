<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') · {{ setting_value('app_name', config('app.name')) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-700 via-brand-500 to-cyan-400">
<div class="flex min-h-screen items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-brand-500 text-xl font-bold text-white">T</div>
            <h1 class="text-xl font-bold text-slate-800">{{ setting_value('app_name', config('app.name')) }}</h1>
            <p class="text-sm text-slate-500">@yield('subtitle', 'Silakan masuk untuk melanjutkan')</p>
        </div>
        @include('partials.flash')
        @yield('content')
    </div>
</div>
</body>
</html>
