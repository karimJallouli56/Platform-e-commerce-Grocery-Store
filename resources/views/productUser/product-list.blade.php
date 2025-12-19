<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ session('theme', 'light') }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Tailwind + Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Icons only (not full Bootstrap styles) -->
    <link href="{{ asset('assets/libs/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/libs/feather-webfont/dist/feather-icons.css') }}" rel="stylesheet" />

    <!-- AlpineJS -->
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <!-- Thumb Styling -->
    <style>
        input[type=range] {
            pointer-events: none;
            /* Optional: add track height if needed */
            height: 30px;
        }

        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none;
            pointer-events: auto;
            height: 20px;
            width: 20px;
            background: white;
            border: 2px solid green;
            border-radius: 9999px;
            box-shadow: 0 0 2px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            margin-top: -20px;
            /* ⬅️ Lower the thumb */
        }

        input[type=range]::-moz-range-thumb {
            pointer-events: auto;
            height: 20px;
            width: 20px;
            background: white;
            border: 2px solid green;
            border-radius: 9999px;
            cursor: pointer;
        }
    </style>
</head>

<body class="font-sans antialiased bg-white">
    <!-- Navigation -->
    <nav class="bg-white shadow">
        @include('layouts.navigation')
        @include('layouts.nav1')
    </nav>
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Sidebar -->
            <form id="filterForm" method="GET" action="{{ route('product.product-list') }}">
                <aside class="col-span-1 bg-white rounded-lg p-4 -ml-4">
                    <div class="mb-6">
                        <!-- Categories -->
                        <h2 class="text-2xl font-bold mb-4">Categories</h2>
                        @foreach ($categories as $category)
    @php
        // Check if any of the subcategories are selected
        $subcategoriesSelected = $category->children->pluck('id')->intersect((array) request('categories'))->isNotEmpty();
    @endphp

    <div x-data="{ open: {{ $subcategoriesSelected ? 'true' : 'false' }} }" class="border-b border-gray-200 py-2">
        <!-- Parent category -->
        <div class="flex justify-between items-center cursor-pointer" @click="open = !open">
            <label class="font-semibold text-gray-800 hover:text-green-600 cursor-pointer">
                <input type="checkbox"
                       name="categories[]"
                       value="{{ $category->id }}"
                       class="mr-2 accent-green-600 rounded-md text-freshGreen cursor-pointer focus:ring-0"
                       onchange="submitFilterForm()"
                       {{ in_array($category->id, (array) request('categories')) ? 'checked' : '' }}>
                {{ $category->name }}
            </label>
            <svg :class="{ 'rotate-180': open }"
                 class="w-4 h-4 text-gray-600 transition-transform transform"
                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

        <!-- Subcategories -->
        @if($category->children->count())
            <div x-show="open" x-collapse class="pl-6 mt-2 space-y-1">
                @foreach ($category->children as $child)
                    <label class="block text-sm text-gray-700 cursor-pointer hover:text-green-600">
                        <input type="checkbox"
                               name="categories[]"
                               value="{{ $child->id }}"
                               class="mr-2 accent-green-500 rounded-md text-freshGreen cursor-pointer focus:ring-0"
                               onchange="submitFilterForm()"
                               {{ in_array($child->id, (array) request('categories')) ? 'checked' : '' }}>
                        {{ $child->name }}
                    </label>
                @endforeach
            </div>
        @endif
    </div>
@endforeach


                        <!-- Hidden category input (updated by JS) -->
                        <input type="hidden" name="category" id="categoryInput" value="{{ request('category') }}">

                        <!-- Filtre Prix -->
                        <div class="w-full max-w-md mx-auto mt-6">
                            <h2 class="text-2xl font-bold mb-4">Price</h2>

                            <!-- Slider container -->
                            <div class="relative h-2 bg-gray-200 rounded mb-4">
                                <!-- Range bar -->
                                <div id="range-bar" class="absolute h-2 bg-green-500 rounded"></div>

                                <!-- Max Range -->
                                <input type="range" id="maxRange" name="max" min="0" max="200"
                                    value="{{ request('max', 200) }}"
                                    class="absolute w-full h-2 bg-transparent appearance-none pointer-events-none z-10"
                                    oninput="updateSlider(); submitFilterForm();">

                                <!-- Min Range -->
                                <input type="range" id="minRange" name="min" min="0" max="200"
                                    value="{{ request('min', 0) }}"
                                    class="absolute w-full h-2 bg-transparent appearance-none pointer-events-none z-20"
                                    oninput="updateSlider(); submitFilterForm();">
                            </div>
                            <p class="text-sm text-gray-600" id="priceDisplay"></p>
                        </div>
                    </div>
                </aside>
                <!-- Reset Filter Button -->
                <button type="button" onclick="resetFilters()"
                    class="mt-4 w-full px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                    Reset Filters
                </button>
                <!-- Submit Button -->
                <div class="mt-6">
                    <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-md transition duration-300">
                        Apply Filters
                    </button>
                </div>
            </form>


            <!-- Main Product Grid -->
            <div class="col-span-1 md:col-span-3 ml-4">

                <!-- TODO: Loop through products here -->
                <div class="col-span-1 bg-gray-100 rounded-lg shadow p-4">
                    <div class="p-12">
                        <h2 id="productHeading" class="m-0 text-4xl font-semibold">
                            All Products
                        </h2>
                    </div>
                </div>

                <p id="productCount" class="text-gray-600 mt-2">
                    <strong>{{ count($products) }}</strong> Products found
                </p> 



                <div id="productList" class="col-span-1 bg-white rounded-lg ">
                    @include('components.list', ['products' => $products])
                </div>


            </div>
        </div>
    </main>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function () {
            console.log('AJAX pagination script is active');

            // Sélecteur correct : attrape les liens de pagination
            $(document).on('click', '#productList nav[role="navigation"] a', function (e) {
                e.preventDefault();
                const url = $(this).attr('href');
                console.log('Lien AJAX capturé :', url);

                if (url) {
                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function (data) {
                            $('#productList').html(data);
                        },
                        error: function () {
                            alert('Erreur lors du chargement AJAX.');
                        }
                    });
                }
            });
        });
    </script>
    <!-- JavaScript -->
    <script>
        function updateSlider() {
            const minSlider = document.getElementById("minRange");
            const maxSlider = document.getElementById("maxRange");
            const rangeBar = document.getElementById("range-bar");
            const display = document.getElementById("priceDisplay");

            let minVal = parseInt(minSlider.value);
            let maxVal = parseInt(maxSlider.value);

            // Prevent min from exceeding (max - 5)
            if (minVal > maxVal - 5) {
                minVal = Math.max(0, maxVal - 5);
                minSlider.value = minVal;
            }

            // Prevent max from being less than (min + 5)
            if (maxVal < minVal + 5) {
                maxVal = Math.min(200, minVal + 11);
                maxSlider.value = maxVal;
            }

            const minPercent = (minVal / 200) * 100;
            const maxPercent = (maxVal / 200) * 100;

            rangeBar.style.left = minPercent + "%";
            rangeBar.style.right = (100 - maxPercent) + "%";

            display.textContent = `Price: $${minVal} - $${maxVal}`;
        }

    </script>

</body>
<script>
    document.querySelector('input[type="range"]').addEventListener('input', function (e) {
        document.getElementById('priceValue').textContent = e.target.value;
    });
    function submitWishlist(productId) {
        fetch('/wishlist/add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ product_id: productId })
        })
            .then(response => response.json())
            .then(data => {
                alert(data.message);

                if (data.success && data.count !== undefined) {
                    const countElement = document.getElementById('wishlist-count');
                    if (countElement) {
                        countElement.innerText = data.count;
                    }
                }
            })
            .catch(error => {
                console.error('Wishlist error:', error);
                alert('An error occurred.');
            });
    }

    function submitCart(productId) {
        const variantSelect = document.getElementById('variant-' + productId);
        const selectedVariant = variantSelect ? variantSelect.value : '';

        fetch('{{ route('cart.add') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                product_id: productId,
                variant: selectedVariant
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Added to cart!');
                    if (data.count !== undefined) {
                        const cartCount = document.getElementById('cart-count');
                        if (cartCount) cartCount.textContent = data.count;
                    }
                } else {
                    alert(data.message || 'Failed to add to cart');
                }
            })
            .catch(error => {
                console.error('Cart error:', error);
                alert('An error occurred while adding to cart.');
            });
    }


    function setCategoryAndSubmit(categoryId) {
        document.getElementById("categoryInput").value = categoryId;
        submitFilterForm();
    }

    function submitFilterForm(url = null) {
        const form = document.getElementById('filterForm');
        const formData = new FormData(form);
        const query = new URLSearchParams(formData).toString();

        const finalUrl = url ? url.split('?')[0] + '?' + query + '&' + url.split('?')[1] : form.action + '?' + query;
        fetch(finalUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newList = doc.getElementById('productList');
                document.getElementById('productList').innerHTML = newList.innerHTML;

                // Re-bind pagination click events
                bindPaginationLinks();

                // Update browser URL
                history.pushState(null, '', finalUrl);
            });
    }

    function bindPaginationLinks() {
        const paginationLinks = document.querySelectorAll('#productList .pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.href;
                submitFilterForm(url);
            });
        });
    }

    // Run on page load
    document.addEventListener('DOMContentLoaded', function () {
        bindPaginationLinks();
        updateSlider();
    });


    function resetFilters() {
        document.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
        document.getElementById('minRange').value = 0;
        document.getElementById('maxRange').value = 200;

        if (typeof updateSlider === 'function') updateSlider();

        const url = new URL(window.location.origin + window.location.pathname);
        history.pushState({}, '', url);

        fetch(url)
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newList = doc.getElementById('productList');
                document.getElementById('productList').innerHTML = newList.innerHTML;
            });
    }


</script>







</html>