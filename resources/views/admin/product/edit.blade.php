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

    <!-- Scripts & CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="{{ asset('assets/libs/slick-carousel/slick/slick.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/slick-carousel/slick/slick-theme.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/tiny-slider/dist/tiny-slider.css') }}" rel="stylesheet" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon/favicon.ico') }}" />
    <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/feather-webfont/dist/feather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/simplebar/dist/simplebar.min.css') }}" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-M8S4MT3EYG"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                        <div class="overflow-x-auto sm:rounded-lg">
                            <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Product</h1>
                            <form action="{{ route('admin.product.update', $product) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                @if ($errors->any())
                                    <div class=" bg-red-100 text-red-800 p-4 rounded mb-4">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>• {{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="grid gap-y-4 items-start">
                                    <div class="col-span-2 rounded-md p-4">
                                        <fieldset
                                            class="grid grid-cols-2 gap-6 p-6 bg-white rounded-2xl shadow-md border border-gray-200">

                                            <!-- Hidden inputs -->
                                            <input type="hidden" name="variants" id="hiddenVariants"
                                                value="{{ old('variants', $product->variants ?? '') }}">
                                            <input type="hidden" name="details" id="hiddenDetails"
                                                value="{{ old('details', $product->details ?? '') }}">

                                            <!-- Product Name -->
                                            <div class="col-span-1">
                                                <label for="name"
                                                    class="block mb-1 text-sm font-medium text-gray-700">Product
                                                    Name</label>
                                                <input type="text" id="name" name="name"
                                                    value="{{ old('name', $product->name) }}"
                                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5"
                                                    required>
                                            </div>

                                            <!-- Price -->
                                            <div class="col-span-1">
                                                <label for="price"
                                                    class="block mb-1 text-sm font-medium text-gray-700">Price</label>
                                                <input type="number" id="price" name="price" step="0.01"
                                                    value="{{ old('price', $product->price) }}"
                                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5"
                                                    required>
                                            </div>

                                            <!-- Old Price -->
                                            <div class="col-span-1">
                                                <label for="old_price"
                                                    class="block mb-1 text-sm font-medium text-gray-700">Old
                                                    Price</label>
                                                <input type="number" id="old_price" name="old_price" step="0.01"
                                                    value="{{ old('old_price', $product->old_price) }}"
                                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5">
                                            </div>

                                            <!-- SKU -->
                                            <div class="col-span-1">
                                                <label for="sku"
                                                    class="block mb-1 text-sm font-medium text-gray-700">SKU</label>
                                                <input type="text" id="sku" name="sku"
                                                    value="{{ old('sku', $product->sku) }}"
                                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5"
                                                    required>
                                            </div>

                                            <!-- Stock -->
                                            <div class="col-span-1">
                                                <label for="stock"
                                                    class="block mb-1 text-sm font-medium text-gray-700">Stock</label>
                                                <input type="number" id="stock" name="stock"
                                                    value="{{ old('stock', $product->stock) }}"
                                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5"
                                                    required>
                                            </div>

                                            <!-- Main Category -->
                                            <div class="col-span-1">
                                                <label class="block mb-1 text-sm font-medium text-gray-700">Main
                                                    Category</label>
                                                <select id="mainCategory" name="category_id"
                                                    class="w-full rounded-lg border border-gray-300 bg-white p-2.5 text-gray-900 text-sm focus:ring-freshGreen focus:border-freshGreen"
                                                    required>
                                                    <option value="">-- Choose Main Category --</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ (int) old('category_id', $product->category_id) === $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Subcategory -->
                                            <div class="col-span-1">
                                                <label
                                                    class="block mb-1 text-sm font-medium text-gray-700">Subcategory</label>
                                                <select id="subCategory" name="subcategory_id"
                                                    class="w-full rounded-lg border border-gray-300 bg-white p-2.5 text-gray-900 text-sm focus:ring-freshGreen focus:border-freshGreen"
                                                    required>
                                                    <option value="">-- Choose Subcategory --</option>
                                                </select>
                                            </div>

                                            <!-- Suppliers -->
                                            <div class="col-span-1">
                                                <label
                                                    class="block mb-1 text-sm font-medium text-gray-700">Supplier</label>
                                                <select id="supplier" name="supplier_id"
                                                    class="w-full rounded-lg border border-gray-300 bg-white p-2.5 text-gray-900 text-sm focus:ring-freshGreen focus:border-freshGreen"
                                                    required>
                                                    <option value="">-- Choose Supplier --</option>
                                                    @foreach($suppliers as $supplier)
                                                        <option value="{{ $supplier->id }}"
                                                            {{ (int) old('supplier_id', $product->supplier_id) === $supplier->id ? 'selected' : '' }}>
                                                            {{ $supplier->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Quantity Sold -->
                                            <div class="col-span-1">
                                                <label for="qty_vendu"
                                                    class="block mb-1 text-sm font-medium text-gray-700">Quantité
                                                    vendue</label>
                                                <input type="number" id="qty_vendu" name="qty_vendu" min="0"
                                                    value="{{ old('qty_vendu', $product->qty_vendu) }}"
                                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5">
                                            </div>

                                            <!-- Existing Images -->
                                            <div class="col-span-2">
                                                

                                                <label for="images"
                                                    class="block mb-1 text-sm font-medium text-gray-700">Product
                                                    Images </label>
                                                <input type="file" id="images" name="images[]" accept="image/*"
                                                    multiple
                                                    class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-freshGreen file:text-white hover:file:bg-green-700" />
                                            </div>

                                            <!-- Description -->
                                            <div class="col-span-2">
                                                <label for="description"
                                                    class="block mb-1 text-sm font-medium text-gray-700">Product
                                                    Description</label>
                                                <textarea name="description" id="description" rows="5"
                                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5">{{ old('description', $product->description) }}</textarea>
                                            </div>

                                        </fieldset>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('admin.product.index') }}"
                                        class="inline-flex items-center px-4 py-2 bg-gray-700 text-gray-100 text-sm font-medium rounded hover:bg-gray-500 transition">
                                        ← Back to Products list </a>
                                    <button type="submit"
                                        class="bg-freshGreen hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                        Update
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            </main>
        </div>
</body>

<script>
    $(document).ready(function () {
        function loadSubcategories(categoryId, selectedSubId = null) {
            if (!categoryId) {
                $('#subCategory').html('<option value="">-- Choose Subcategory --</option>').prop('disabled', true);
                return;
            }
            $('#subCategory').html('<option>Loading...</option>').prop('disabled', true);
            $.get('/admin/subcategories/' + categoryId, function (data) {
                let options = '<option value="">-- Choose Subcategory --</option>';
                data.forEach(sc => {
                    const selected = selectedSubId && selectedSubId == sc.id ? 'selected' : '';
                    options += `<option value="${sc.id}" ${selected}>${sc.name}</option>`;
                });
                $('#subCategory').html(options).prop('disabled', false);
            });
        }

        // On main category change
        $('#mainCategory').on('change', function () {
            const categoryId = $(this).val();
            loadSubcategories(categoryId);
        });

        // Initial load with current selections
        const initialCategory = '{{ old("category_id", $product->category_id) }}';
        const initialSubcategory = '{{ old("subcategory_id", $product->subcategory_id) }}';
        if (initialCategory) {
            loadSubcategories(initialCategory, initialSubcategory);
        }
    });
</script>

</html>
