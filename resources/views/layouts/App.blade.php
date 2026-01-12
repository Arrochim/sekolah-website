<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Darel Azhar')</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@stack('styles')


</head>
<body>

    {{-- HEADER --}}
    @include('partials.header')

    {{-- ISI HALAMAN --}}
    <main>
        @yield('content')
    </main>

    {{-- SECTION INFO SEKOLAH (BARU) --}}
    @include('partials.info')

    {{-- FOOTER --}}
    @include('partials.footer')

</body>
</html>
