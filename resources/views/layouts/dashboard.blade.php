<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Business Management</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen app-bg text-slate-900">
    <div class="min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 shadow-sm backdrop-blur">
            <div class="container mx-auto flex flex-wrap items-center justify-between gap-4 px-4 py-4">
                <a href="{{ route('dashboard') }}" class="text-xl font-semibold tracking-tight text-slate-900">Business Management</a>

                <nav class="flex flex-wrap items-center gap-3 text-slate-700">
                    <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'menu-link-active' : '' }}">Dashboard</a>
                    <a href="{{ route('companies.index') }}" class="menu-link {{ request()->routeIs('companies.*') ? 'menu-link-active' : '' }}">Empresas</a>
                    <a href="{{ route('users.assign-company') }}" class="menu-link {{ request()->routeIs('users.assign-company*') ? 'menu-link-active' : '' }}">Asignar Empresa</a>
                    <a href="{{ route('reports.pdf') }}" class="menu-link {{ request()->routeIs('reports.pdf') ? 'menu-link-active' : '' }}">PDF</a>
                </nav>

                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-600">{{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:-translate-y-0.5 hover:bg-slate-700">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 container mx-auto px-4 py-6">
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
