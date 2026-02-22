<!DOCTYPE html>
<html lang="az">

<head>
    <meta charset="UTF-8">
    <title>@yield('page-title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('css')
</head>

<body>

    <div class="layout">

        @include('includes.navbar')

        <div class="body">

            @include('includes.sidebar')

            <!-- MAIN CONTENT -->
            <main class="content">
                @yield('content')
            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/dropdown.js') }}"></script>
    <script src="{{ asset('assets/js/sidebar.js') }}"></script>
    <script src="{{ asset('assets/js/modal.js') }}"></script>
    <script src="{{ asset('assets/js/file-upload.js') }}"></script>
    <script src="{{ asset('assets/js/forms.js') }}"></script>
    <script src="{{ asset('assets/js/charts.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    @stack('js')

</body>

</html>
