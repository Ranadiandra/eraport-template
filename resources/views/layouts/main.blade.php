<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LSP-ERAPORT</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
    <div class="header">
        <img class="badge" src="{{ asset('assets/img/smkn1cibinong.png') }}" alt="" />
        <img class="banner" src="{{ asset('assets/img/smkhebat.jpg') }}" alt="" />
    </div>

    <div class="sidebar">
        @if (session('role') == 'Walas')
        <a href="/nilai-raport/create">INPUT NILAI</a>
        <a href="/nilai-raport/index">REKAP NILAI</a>
        @else
        <a href="/nilai-raport/show">REKAP NILAI</a>
        @endif
        <a href="/logout">LOGOUT</a>
    </div>
    <!-- Form Login Siswa -->
    <div class="container">
        @yield('name')
        <div class="greet">
            <h3>Halo {{ session('nama') }}</h3>
        </div>
    </div>
    <div style="text-align: center;">
        @yield('content')
    </div>
</body>
</html>