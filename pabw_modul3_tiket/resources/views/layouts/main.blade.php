<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Pemesanan Tiket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Konten halaman --}}
    <div class="container mt-4">

        {{-- 🔔 Flash alert dari session (muncul setelah redirect with(...)) --}}
        @if (session('success'))
            <x-alert type="success" message="{{ session('success') }}" />
        @endif

        @if (session('error'))
            <x-alert type="danger" message="{{ session('error') }}" />
        @endif

        {{-- (opsional) tampilkan error validasi global --}}
        @if ($errors->any())
            <x-alert type="danger" message="Periksa kembali inputan kamu." />
        @endif

        @yield('content')
    </div>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Bootstrap JS untuk tombol close di alert --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
