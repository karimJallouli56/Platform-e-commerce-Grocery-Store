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
                        <div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">
                            <h2 class="text-2xl font-semibold mb-6">Edit Supplier</h2>

                            <form action="{{ route('admin.supplier.update', $supplier->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-4">
                                    <label for="name" class="block mb-1 text-sm font-medium text-gray-700">Name</label>
                                    <input type="text" name="name" id="name" value="{{ $supplier->name }}"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5"
                                        required>
                                </div>

                                <div class="mb-4">
                                    <label for="email"
                                        class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="email" id="email" value="{{ $supplier->email }}"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5">
                                </div>

                                <div class="mb-4">
                                    <label for="phone"
                                        class="block mb-1 text-sm font-medium text-gray-700">Phone</label>
                                    <input type="number" name="phone" id="phone" value="{{ $supplier->phone }}"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5">
                                </div>

                                <div class="mb-4">
                                    <label for="address"
                                        class="block mb-1 text-sm font-medium text-gray-700">Address</label>
                                    <textarea name="address" id="address"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5">  {{ $supplier->address }}</textarea>
                                </div>
                                <div class="mb-4">
                                    <label for="country"
                                        class="block mb-1 text-sm font-medium text-gray-700">Country</label>
                                    <input type="text" name="country" id="country" value="{{ $supplier->country  }}"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5">
                                </div>
                                <div class="mb-4">
                                    <label for="city" class="block mb-1 text-sm font-medium text-gray-700">City</label>
                                    <input type="text" name="city" id="city" value="{{ $supplier->city }}"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5">
                                </div>
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('admin.supplier.index') }}"
                                        class="inline-flex items-center px-4 py-2 bg-gray-700 text-gray-100 text-sm font-medium rounded hover:bg-gray-500 transition">
                                        ← Back to Suppliers list </a>
                                    <button type="submit"
                                        class="bg-freshGreen hover:bg-green-700 text-white font-bold py-2 px-4 rounded-md focus:outline-none focus:shadow-outline">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

</body>


</html>