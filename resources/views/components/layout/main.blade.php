<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }} | Sistem Informasi Klinik</title>


</head>

<body>
    <div class="d-flex">
        <x-layout.sidebar></x-layout.sidebar>
        {{-- Main --}}
        <div class="flex-grow-1 p-3 p-lg-2" style="min-width: 0 min-height:100vh;">
            <div class="container mt-0 mb-5">
                <x-layout.navbar></x-layout.navbar>
                <!-- For Sweetalert -->
                <div class="flashData" data-flashdata="{{ session('success') }}"></div>
                {{ $slot }}
            </div>
        </div>
        {{-- End of Main --}}
    </div>
    <x-layout.footer />
</body>

</html>
