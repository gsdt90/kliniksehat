<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }} | Sistem Informasi Klinik</title>


</head>

<body>
    <div class="d-flex">
        <x-layout.sidebar></x-layout.sidebar>
        {{-- Main --}}
        <div class="flex-grow-1 d-flex flex-column p-3 p-lg-2" style="min-width:0;">
            <div class="flex-grow-1 container mt-0 mb-5">
                <x-layout.navbar></x-layout.navbar>
                <!-- For Sweetalert -->
                <div class="flashData" data-flashdata="{{ session('success') }}"></div>
                <div class="flashDataError" data-flashdataerror="{{ session('error') }}"></div>

                {{ $slot }}
            </div>
            <footer
                class="text-center py-3 px-4 d-flex justify-content-end align-items-center flex-wrap gap-2 border-top">
                <span class="small">Copyright © {{ now()->format('Y') }}. Seluruh hak cipta dilindungi.</span>
            </footer>

            {{-- <x-layout.footer /> --}}
        </div>
        {{-- End of Main --}}
    </div>
</body>

</html>
