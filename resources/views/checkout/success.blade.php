<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ session('theme', 'light') }}">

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
    <link href="{{ asset('assets/libs/slick-carousel/slick/slick.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/slick-carousel/slick/slick-theme.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/tiny-slider/dist/tiny-slider.css') }}" rel="stylesheet" />


    <!-- Favicon icon-->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" />

    <!-- Libs CSS -->
    <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/feather-webfont/dist/feather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <!-- Theme CSS -->
    <!-- <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}" /> -->

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-M8S4MT3EYG"></script>
    <script src="assets/js/vendors/validation.js"></script>
    <style>
        /* Supprimer les flèches sur Chrome */
        input[type=number].no-spinner::-webkit-inner-spin-button,
        input[type=number].no-spinner::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="bg-white">
        @include('layouts.navigation')
        @include('layouts.nav1')
    </nav>
    <main class="max-w-9xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="max-w-3xl mx-auto px-6 py-10 text-center">
            <div class="bg-green-100 text-green-800 p-6 rounded-lg shadow">
                <svg class="mx-auto w-16 h-16 mb-4 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <h1 class="text-2xl font-bold mb-2">Order Placed Successfully!</h1>
                <p class="mb-4">Thank you for your purchase. Your order has been successfully recorded.</p>

                @if ($order)
                    <p class="mb-2">Order Number: <strong>#{{ $order->id }}</strong></p>
                    <p class="mb-2">Total Paid: <strong>{{ number_format($order->total, 2) }} $</strong></p>
                    <p>Date: {{ $order->created_at->format('m/d/Y H:i') }}</p>
                @endif

                <div class="mt-6">
                    <a href="{{ route('home') }}"
                        class="inline-block px-5 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>


    </main>
</body>
<script>
    function changeQty(button, step) {
        const wrapper = button.closest('.inline-flex');
        const input = wrapper.querySelector('input[name="quantity"]');
        let value = parseInt(input.value);

        if (!isNaN(value)) {
            value += step;
            if (value >= parseInt(input.min) && value <= parseInt(input.max)) {
                input.value = value;
            }
        }
    }
</script>

</html>