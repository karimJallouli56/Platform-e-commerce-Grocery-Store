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
    <!-- Include Alpine.js (add in your layout if not already) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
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
                        <div class="max-w-3xl mx-auto py-10">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Product Attributes</h2>
                            <div class="bg-white overflow-x-auto shadow-md sm:rounded-lg p-6">
                                <form x-data="attributeForm()" @submit.prevent="submitForm"
                                    class="max-w-md mx-auto space-y-4 p-4" action="{{ route('admin.attribute.store') }}"
                                    method="POST">
                                    @csrf

                                    <!-- Sub Category Dropdown -->
                                    <div>
                                        <label for="subcategory"
                                            class="block mb-1 text-sm font-medium text-gray-700">Subcategory</label>
                                        <select x-model="selectedSubCategory" id="subcategory" name="category_id"
                                            class="w-full rounded-lg border border-gray-300 bg-white p-2.5 text-gray-900 text-sm focus:ring-freshGreen focus:border-freshGreen"
                                            required>
                                            <option value="">-- Select Sub Category --</option>
                                            @foreach ($subcategories as $subcategory)
                                                <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Value Type Radios -->
                                    <div class="flex items-center space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" x-model="valueType" value="text" name="value_type"
                                                class="text-freshGreen focus:ring-freshGreen" required />
                                            <span class="ml-1 text-gray-800">Text</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" x-model="valueType" value="number" name="value_type"
                                                class="text-freshGreen focus:ring-freshGreen" />
                                            <span class="ml-1 text-gray-800">Number</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" x-model="valueType" value="list" name="value_type"
                                                class="text-freshGreen focus:ring-freshGreen" />
                                            <span class="ml-1 text-gray-800">List</span>
                                        </label>
                                    </div>

                                    <!-- Attribute Input -->
                                    <div>
                                        <label for="attribute"
                                            class="block mb-1 text-sm font-medium text-gray-700">Attribute</label>
                                        <div class="flex gap-2">
                                            <input x-model="attributeName" id="attribute" name="name" type="text"
                                                class="flex-grow rounded-lg border border-gray-300 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen"
                                                placeholder="Name" required />
                                            <button type="submit"
                                                class="bg-freshGreen text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-700">
                                                +Add attribute
                                            </button>

                                        </div>

                                    </div>

                                    <!-- Success Alert -->
                                    <div x-show="success" x-transition
                                        class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded relative">
                                        Attribute added successfully!
                                    </div>
                                </form>

                            </div>
                            <a href="{{ route('admin.attribute.index') }}"
                                class="inline-flex items-center px-4 mt-4 py-2 bg-gray-700 text-gray-100 text-sm font-medium rounded hover:bg-gray-500 transition">
                                ← Back to Attributes list </a>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

</body>

<script>
    function attributeForm() {
        return {
            selectedSubCategory: '',
            valueType: '',
            attributeName: '',
            success: false,

            submitForm() {
                if (!this.selectedSubCategory || !this.valueType || !this.attributeName.trim()) {
                    alert("Please fill out all fields correctly");
                    return;
                }

                fetch("{{ route('admin.attribute.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        name: this.attributeName,
                        value_type: this.valueType,
                        category_id: this.selectedSubCategory,
                    }),
                })
                    .then(res => res.json())
                    .then(data => {
                        this.attributeName = '';
                        this.valueType = '';
                        this.success = true;

                        setTimeout(() => this.success = false, 2000);
                    })
                    .catch(err => {
                        console.error("Error submitting form", err);
                        alert("Something went wrong.");
                    });
            }

        };
    }

</script>

</html>