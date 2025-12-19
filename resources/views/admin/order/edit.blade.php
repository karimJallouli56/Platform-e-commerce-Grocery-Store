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
                        <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Order : {{ $order->id }}</h1>
                        <div class="pb-4 mt-8 bg-white p-6 shadow-lg rounded-lg">
                            <!-- Add Category Form -->


                            <fieldset>
                                <form action="{{ route('admin.order.update', $order->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="space-y-4">

                                        <!-- Nom client -->
                                        <div>
                                            <label for="customer_name"
                                                class="block text-sm font-medium text-gray-700">Customer Name</label>
                                            <input type="text" id="customer_name" name="customer_name"
                                                value="{{ old('customer_name', $order->user->firstName) . ' ' . $order->user->lastName }}"
                                                disabled
                                                class="w-full mt-1 border border-gray-300 rounded-lg p-2 text-gray-800 focus:outline-none focus:ring focus:ring-freshGreen">
                                        </div>

                                        <!-- Email -->
                                        <div>
                                            <label for="email"
                                                class="block text-sm font-medium text-gray-700">Email</label>
                                            <input type="email" id="email" name="email"
                                                value="{{ old('email', $order->user->email) }}" disabled
                                                class="w-full mt-1 border border-gray-300 rounded-lg p-2 text-gray-800 focus:outline-none focus:ring focus:ring-freshGreen">
                                        </div>
                                        <!-- Statut -->
                                        <div>
                                            <label for="status"
                                                class="block text-sm font-medium text-gray-700">Status</label>
                                            <select name="status" id="status"
                                                class="w-full mt-1 border border-gray-300 rounded-lg p-2 text-gray-800 focus:outline-none focus:ring focus:ring-freshGreen">
                                                @foreach (['pending', 'processing', 'completed', 'cancelled'] as $status)
                                                    <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                                        {{ ucfirst($status) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>


                                        <!-- Submit -->
                                        <div class="flex pt-4 justify-end">
                                            <button type="submit"
                                                class="px-6 py-2 bg-freshGreen text-white rounded-lg hover:bg-green-700 transition">
                                                Update Order
                                            </button>
                                        </div>

                                    </div>
                                </form>
                            </fieldset>


                        </div>
                    </div>
            </main>
        </div>
</body>

</html>