<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ $title }}</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    </head>

    <body class="bg-gray-100 font-sans">
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="ml-20">
            @include('layouts.topbar')

            <!-- Content -->
            <main class="p-6 min-h-[calc(100vh-128px)]">
                @yield('content')
            </main>

            @include('layouts.footer')
        </div>
    </body>
</html>
