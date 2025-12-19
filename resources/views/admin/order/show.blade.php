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

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <!-- Theme CSS -->
    <!-- <link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}" /> -->

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-M8S4MT3EYG"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() {
            dataLayer.push(arguments);
        }
        gtag("js", new Date());

        gtag("config", "G-M8S4MT3EYG");
    </script>
    <script type="text/javascript">
        (function (c, l, a, r, i, t, y) {
            c[a] =
                c[a] ||
                function () {
                    (c[a].q = c[a].q || []).push(arguments);
                };
            t = l.createElement(r);
            t.async = 1;
            t.src = "https://www.clarity.ms/tag/" + i;
            y = l.getElementsByTagName(r)[0];
            y.parentNode.insertBefore(t, y);
        })(window, document, "clarity", "script", "kuc8w5o9nt");
    </script>
    <script src="assets/js/vendors/validation.js"></script>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Navbar -->
        <nav>
            @include('layouts.adminNavBar')
        </nav>

        <!-- Grid layout -->
        <div class="flex flex-1 bg-gray-100">
            <!-- Sidebar -->
            <aside class="w-auto p-4 shadow-lg border-r bg-white">
                @include('layouts.adminSideBar')
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-6 h-full">
                <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="relative">
                        <div class="max-w-6xl mx-auto px-6 py-8">
                            <!-- Order Header -->
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                                <div>
                                    <h1 class="text-3xl font-semibold text-gray-800">Order #{{ $order->id }}</h1>
                                    <p class="text-gray-500 text-sm">Placed on:
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                                <span class="mt-4 md:mt-0 inline-block px-4 py-1 rounded-full text-sm font-medium
                                            {{ match ($order->status) {
    'pending' => 'bg-yellow-100 text-yellow-800',
    'processing' => 'bg-blue-100 text-blue-800',
    'completed' => 'bg-green-100 text-green-800',
    'cancelled' => 'bg-red-100 text-red-800',
    default => 'bg-gray-100 text-gray-800'
} }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>

                            <!-- Info Cards -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                                <!-- Customer Card -->
                                <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
                                    <h2 class="text-lg font-semibold text-gray-700 mb-4">Customer Info</h2>
                                    <ul class="space-y-2 text-gray-600 text-sm">
                                        <li><strong>Name:</strong> {{ $order->user->name ?? 'Guest' }}</li>
                                        <li><strong>Email:</strong> {{ $order->user->email ?? '-' }}</li>
                                    </ul>
                                </div>

                                <!-- Order Card -->
                                <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6">
                                    <h2 class="text-lg font-semibold text-gray-700 mb-4">Order Summary</h2>
                                    <ul class="space-y-2 text-gray-600 text-sm">
                                        <li><strong>Status:</strong> {{ ucfirst($order->status) }}</li>
                                        <li><strong>Item Subtotal:</strong>
                                            {{ number_format($order->subtotal, 2) }}</span>
                                            $</li>
                                        <li><strong>Shipping fee:</strong> {{ number_format($order->shipping_fee, 2) }}
                                            $</li>
                                        <li><strong>Service Fee:</strong> {{ number_format($order->service_fee, 2) }} $
                                        </li>
                                        <li><strong>Total:</strong> {{ number_format($order->total, 2) }} $</li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Products Table -->
                            <div class="bg-white border border-gray-200 rounded-xl shadow overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-100 text-sm">
                                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                                        <tr>
                                            <th class="px-6 py-3 text-left">Product</th>
                                            <th class="px-6 py-3 text-left">Quantity</th>
                                            <th class="px-6 py-3 text-left">Price</th>
                                            <th class="px-6 py-3 text-left">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 text-gray-700">
                                        @foreach ($order->items as $item)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-6 py-4">{{ $item->product->name ?? '—' }}</td>
                                                <td class="px-6 py-4">{{ $item->quantity }}</td>
                                                <td class="px-6 py-4">{{ number_format($item->price, 2) }} $</td>
                                                <td class="px-6 py-4">{{ number_format($item->price * $item->quantity, 2) }}
                                                    $</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Back Button -->
                            <div class="mt-8">
                                <a href="{{ route('admin.order.index') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-700 text-gray-100 text-sm font-medium rounded hover:bg-gray-500 transition">
                                    ← Back to Orders
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>

</html>