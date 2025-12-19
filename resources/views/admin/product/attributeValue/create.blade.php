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
    <script src="{{ asset('assets/js/vendors/validation.js') }}"></script>
    <!-- Include Alpine.js (add in your layout if not already) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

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
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Attribute Values</h2>
                            <div class="container mt-5 bg-white overflow-x-auto shadow-md sm:rounded-lg p-6">
                                <!-- Catégorie principale -->
                                <div class="mb-3">
                                    <label class="block mb-1 text-sm font-medium text-gray-700">Main Category</label>
                                    <select id="mainCategory"
                                        class="w-full rounded-lg border border-gray-300 bg-white p-2.5 text-gray-900 text-sm focus:ring-freshGreen focus:border-freshGreen">
                                        <option value="">-- Choose Main Category --</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Sous-catégorie -->
                                <div class="mb-3">
                                    <label class="block mb-1 text-sm font-medium text-gray-700">Subcategory</label>
                                    <select id="subCategory"
                                        class="w-full rounded-lg border border-gray-300 bg-white p-2.5 text-gray-900 text-sm focus:ring-freshGreen focus:border-freshGreen"
                                        disabled>
                                        <option value="">-- Choose Subcategory --</option>
                                    </select>
                                </div>

                                <!-- Produits -->
                                <div class="mb-3">
                                    <label class="block mb-1 text-sm font-medium text-gray-700">Product</label>
                                    <select id="productSelect"
                                        class="w-full rounded-lg border border-gray-300 bg-white p-2.5 text-gray-900 text-sm focus:ring-freshGreen focus:border-freshGreen"
                                        disabled>
                                        <option value="">-- Choose Product --</option>
                                    </select>
                                </div>
                                <form id="attributeForm" action="{{ route("admin.attributeValue.store") }}"
                                    method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" id="selectedProductId" />

                                    <!-- Attributs dynamiques -->
                                    <div id="attributesContainer" class="mt-4"></div>

                                </form>
                                @if(session('success'))
                                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                                        x-transition
                                        class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded relative">
                                        {{ session('success') }}
                                    </div>
                                @endif
                            </div>
                            <a href="{{ route('admin.attributeValue.index') }}"
                                class="inline-flex items-center px-4 mt-4 py-2 bg-gray-700 text-gray-100 text-sm font-medium rounded hover:bg-gray-500 transition">
                                ← Back to Attribute Values list </a>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            // Chargement des sous-catégories
            $('#mainCategory').on('change', function () {
                const categoryId = $(this).val();
                $('#subCategory').html('<option>Chargement...</option>').prop('disabled', true);
                $('#productSelect').html('<option>-- Choisir un produit --</option>').prop('disabled', true);
                $('#attributesContainer').html('');

                if (categoryId) {
                    $.get('/admin/subcategories/' + categoryId, function (data) {
                        let options = '<option value="">-- Choisir une sous-catégorie --</option>';
                        data.forEach(sc => {
                            options += `<option value="${sc.id}">${sc.name}</option>`;
                        });
                        $('#subCategory').html(options).prop('disabled', false);
                    });
                }
            });
            $('#productSelect').on('change', function () {
                const productId = $(this).val();
                $('#selectedProductId').val(productId); // ✅ Set the hidden input value
            });
            // Chargement des produits + attributs
            $('#subCategory').on('change', function () {
                const subCatId = $(this).val();
                $('#productSelect').html('<option>Chargement des produits...</option>').prop('disabled', true);
                $('#attributesContainer').html('');

                if (subCatId) {
                    // load products 
                    $.get('/admin/products/' + subCatId, function (data) {
                        let options = '<option value="">-- Choisir un produit --</option>';
                        if (data.length === 0) {
                            options += '<option disabled>Aucun produit trouvé</option>';
                        } else {
                            data.forEach(p => {
                                options += `<option value="${p.id}">${p.name}</option>`;
                            });
                        }
                        $('#productSelect').html(options).prop('disabled', false);
                    });
                    // load Attributes
                    $('#productSelect').on('change', function () {
                        const productId = $(this).val();
                        $('#selectedProductId').val(productId);

                        const subCatId = $('#subCategory').val();

                        if (subCatId && productId) {
                            $.get('/admin/subcategory-available-attributes/' + subCatId, function (data) {
                                let html = '';

                                if (data.length > 0) {
                                    data.forEach((attr, index) => {
                                        html += `<div class="mb-3" id="attribute-group-${index}">`;
                                        html += `<label class="block mb-1 text-sm font-medium text-gray-700">${attr.name}</label>`;

                                        if (attr.value_type === 'list') {
                                            html += `
                        <div id="list-inputs-${index}">
                            <input type="text" name="attribute[${attr.id}][]" class="flex-grow rounded-lg mr-1 mb-1 border border-gray-300 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" placeholder="Valeur 1" />
                        </div>
                        <button type="button" class="bg-freshGreen text-white mt-2 text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-700" onclick="addListInput(${index}, 'attribute[${attr.id}]')">
                            + Add value
                        </button>
                    `;
                                        } else {
                                            html += `<input type="${attr.value_type}" name="attribute[${attr.id}][]" class="flex-grow rounded-lg border mr-2 border-gray-300 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen" />`;
                                        }

                                        html += `</div>`;
                                    });

                                    // Show submit button only if attributes are found
                                    html += `
                <div class="flex items-center justify-end">
                    <button type="submit" class="bg-freshGreen text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-700">
                        Save
                    </button>
                </div>
            `;
                                } else {
                                    html += `<div class="text-gray-500 text-sm italic">No attribute value available to fill.</div>`;
                                }

                                $('#attributesContainer').html(html);
                            });


                        }
                    });




                }
            });
        });

        function addListInput(index, name) {
            const container = document.getElementById('list-inputs-' + index);
            const inputCount = container.querySelectorAll('input').length + 1;
            const input = document.createElement('input');

            input.type = 'text';
            input.name = name + '[]'; // name = "attribute[2][]", par exemple
            input.placeholder = 'Valeur ' + inputCount;
            input.className = 'flex-grow rounded-lg border mr-2 mb-1 border-gray-300 p-2.5 text-sm text-gray-900 focus:ring-freshGreen focus:border-freshGreen';

            container.appendChild(input);
        }

    </script>
</body>

</html>