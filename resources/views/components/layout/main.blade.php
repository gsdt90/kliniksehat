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
        <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width:0;">
            <x-layout.navbar></x-layout.navbar>
            <div class="p-3 p-lg-2 flex-grow-1">
                <div class="px-5 py-1">
                    <!-- For Sweetalert -->
                    <div class="flashData" data-flashdata="{{ session('success') }}"></div>
                    <div class="flashDataError" data-flashdataerror="{{ session('error') }}"></div>

                    {{ $slot }}
                </div>
            </div>
            <x-layout.footer />
        </div>
        {{-- End of Main --}}
    </div>
</body>

</html>
