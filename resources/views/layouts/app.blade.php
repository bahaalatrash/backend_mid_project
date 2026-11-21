<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <style>
            :root { --brand: #3157d5; --brand-dark: #2445b5; --ink: #172033; --muted: #64748b; --surface: #ffffff; --page: #f3f6fb; }
            body { font-family: 'Inter', sans-serif; background: var(--page); color: var(--ink); }
            main { min-height: calc(100vh - 72px); padding: 1.75rem 0; }
            main > div, main .py-12 { padding-top: 1rem !important; padding-bottom: 1rem !important; }
            main .max-w-7xl { max-width: 1440px; margin-inline: auto; padding-inline: 1.25rem; }
            main .bg-white, main .dark\:bg-gray-800 { background: var(--surface) !important; border: 1px solid #e7ebf2; border-radius: 1rem; box-shadow: 0 10px 30px rgba(25, 42, 70, .06); }
            main h1, main h2, main h3 { color: var(--ink); font-weight: 700; }
            main h2 { letter-spacing: -.025em; }
            .table-responsive { border-radius: .8rem; }
            .table { --bs-table-bg: transparent; font-size: .92rem; }
            .table thead th { background: #f4f7fc; color: #526079; border-bottom: 1px solid #e4e9f2; font-size: .76rem; text-transform: uppercase; letter-spacing: .055em; white-space: nowrap; padding: .95rem .85rem; }
            .table tbody td { padding: .9rem .85rem; color: #34415a; vertical-align: middle; }
            .table-striped>tbody>tr:nth-of-type(odd)>* { --bs-table-bg-type: #fafbfe; }
            .form-control, .form-select { border-color: #dce3ee; border-radius: .65rem; padding: .68rem .85rem; min-height: 44px; box-shadow: none; }
            .form-control:focus, .form-select:focus { border-color: #8da5f4; box-shadow: 0 0 0 .22rem rgba(49,87,213,.12); }
            .form-label { color: #34415a; margin-bottom: .4rem; }
            .btn { border-radius: .65rem; padding: .62rem 1rem; font-weight: 600; transition: .18s ease; }
            .btn-primary, .bg-blue-500 { background: var(--brand) !important; border-color: var(--brand) !important; }
            .btn-primary:hover, .bg-blue-500:hover { background: var(--brand-dark) !important; border-color: var(--brand-dark) !important; }
            .bg-yellow-500 { background: #e7a528 !important; border-color: #e7a528 !important; }
            .bg-red-500 { background: #dc4c58 !important; border-color: #dc4c58 !important; }
            a { text-decoration: none; }
            main a:not(.btn):hover { color: var(--brand-dark); }
            .alert, [role=alert] { border-radius: .7rem; }
            @media (max-width: 767px) { main .max-w-7xl { padding-inline: .75rem; } .table { font-size: .84rem; } }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="container-fluid">
                {{ $slot }}
            </main>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
