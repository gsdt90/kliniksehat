<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }} | Sistem Administrasi</title>

</head>

<body class="d-flex flex-column" style="min-height:100vh;">
    <div class="flashData" data-flashdata="{{ session('success') }}"></div>
    <div class="flashDataError" data-flashdataerror="{{ session('error') }}"></div>

    {{ $slot }}
    <x-layout.footer />
</body>

</html>
