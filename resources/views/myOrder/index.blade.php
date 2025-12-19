<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ session('theme', 'light') }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('Profile', 'Profile') }}</title>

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

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ __('Profile') }}
    </h2>
</x-slot>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        <nav class="bg-white">
            @include('layouts.navigation')
            @include('layouts.nav1')
        </nav>
        <div class="min-h-screen bg-gray-100 flex">
            <!-- Sidebar -->
            <aside class="w-full sm:w-64 bg-white border-r shadow-md">
                @include('layouts.userSideBar')
            </aside>

            <!-- Main content -->
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-12">
                <div>
                    <label for="table-search" class="sr-only">Search</label>
                    <div class="grid grid-cols-[1fr_auto] gap-4 items-center">
                        <div class="relative max-w-md mb-4">
                            <input type="search" id="searchInput"
                                class="w-full pl-4 pr-10 py-2 mt-4 border border-gray-300 rounded-md text-sm text-gray-900 dark:text-white dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-600"
                                placeholder="Search for orders" />
                            <button
                                class="absolute inset-y-0 mt-4 right-0 flex items-center pr-3 text-gray-500 dark:text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="max-w-7xl mx-auto space-y-8">

                    <div class="overflow-x-auto shadow-md sm:rounded-lg">
                        @if ($orders->isEmpty())
                            <!-- Empty Banner -->
                            <div
                                class="flex flex-col items-center justify-center py-16 bg-gray-50 rounded-lg border border-gray-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-400 mb-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h18M9 3v18m6-18v18M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                                <p class="text-gray-500 text-lg">You don’t have any orders yet.</p>
                            </div>
                        @else
                            <table class="w-full text-sm text-left rtl:text-right text-gray-800">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-300">
                                    <tr>
                                        <th class="px-6 py-3">ID</th>
                                        <th class="px-6 py-3">Items</th>
                                        <th class="px-6 py-3">Date</th>
                                        <th class="px-6 py-3">Status</th>
                                        <th class="px-6 py-3">Total</th>
                                        <th class="px-6 py-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    @foreach ($orders as $order)
                                                                <tr class="hover:bg-gray-100">
                                                                    <td class="px-6 py-4">{{ $order->id }}</td>
                                                                    <td class="px-6 py-4">
                                                                        @foreach ($order->items as $item)
                                                                            <div class="mb-1">
                                                                                {{ $item->product->name }} x {{ $item->quantity }}
                                                                            </div>
                                                                        @endforeach
                                                                    </td>
                                                                    <td class="px-6 py-4">{{ $order->created_at->format('Y-m-d h:m:s')}}</td>
                                                                    <td class="px-6 py-4 capitalize"><span class="mt-4 md:mt-0 inline-block px-4 py-1 rounded-full text-sm font-medium
                                                                                                                                                                                                                                            {{ match ($order->status) {
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800'
                                        } }}">
                                                                            {{ ucfirst($order->status) }}
                                                                        </span></td>
                                                                    <td class="px-6 py-4">{{ number_format($order->total, 2) }} $</td>
                                                                    <td class="px-6 py-4"><a href="{{ route('myOrder.show', $order->id) }}"
                                                                            class="font-medium text-blue-600 hover:underline">View</a></td>
                                                                </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="col-span-1 bg-white rounded-lg p-4">
                                <div class="mt-8">
                                    {!! $orders->links() !!}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </main>
        </div>

    </div>

</body>
<script>
    const searchInput = document.getElementById("searchInput");

    function filterTable() {
        const filter = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll("table tbody tr");

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = filter === "" || text.includes(filter) ? "" : "none";
        });
    }

    // Trigger on keyup
    searchInput.addEventListener("keyup", filterTable);

    // Trigger on input (to catch clear button events)
    searchInput.addEventListener("input", filterTable);


</script>

</html>