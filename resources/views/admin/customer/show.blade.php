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
                        <div class="max-w-4xl mx-auto px-6 py-8">
                            <!-- Customer Info Only -->
                            <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-6">
                                <h2 class="text-xl font-semibold text-gray-800 mb-4">Customer Info</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">ID</label>
                                        <input type="text" value="{{ $customer->user->id }}" readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Username</label>
                                        <input type="text" value="{{ $customer->user->username }}" readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">First Name</label>
                                        <input type="text" value="{{ $customer->user->firstName }}" readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Last Name</label>
                                        <input type="text" value="{{ $customer->user->lastName }}" readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div class="col-span-1 md:col-span-2">
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                                        <div class="flex items-center space-x-2">
                                            <input type="text" value="{{ $customer->user->email }}" readonly
                                                class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                            @if ($customer->user->email_verified_at)
                                                <span
                                                    class="inline-block bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full">
                                                    Verified
                                                </span>
                                            @else
                                                <span
                                                    class="inline-block bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-0.5 rounded-full">
                                                    Not Verified
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Phone</label>
                                        <input type="text" value="{{ $customer->phone }}" readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Gender</label>
                                        <input type="text" value="{{ ucfirst($customer->gender) }}" readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Date of
                                            Birth</label>
                                        <input type="text"
                                            value="{{ \Carbon\Carbon::parse($customer->birth_date)->format('d M Y') }}"
                                            readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Address</label>
                                        <input type="text" value="{{ $customer->address }}" readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">City:</label>
                                        <input type="text"
                                            value="{{ $customer->city }}, {{ $customer->state }}, {{ $customer->country }}"
                                            readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Postal Code</label>
                                        <input type="text" value="{{ $customer->postal_code }}" readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Joined Date</label>
                                        <input type="text"
                                            value="{{ \Carbon\Carbon::parse($customer->user->created_at)->format('d M Y h:i:s') }}"
                                            readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>

                                    <div>
                                        <label class="block mb-1 text-sm font-medium text-gray-700">Number of
                                            Orders</label>
                                        <input type="text" value="{{ $customer->user->orders->count() }}" readonly
                                            class="w-full rounded-lg border border-gray-300 bg-gray-100 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />
                                    </div>
                                </div>

                            </div>
                            <!-- Back Button -->
                            <div class="mt-8">
                                <a href="{{ route('admin.customer.index') }}"
                                    class="inline-flex items-center px-4 py-2 bg-gray-700 text-gray-100 text-sm font-medium rounded hover:bg-gray-500 transition">
                                    ← Back to customers
                                </a>
                            </div>
                        </div>
                    </div>
        </div>
        </section>
        </main>
    </div>
    </div>
</body>

</html>