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
    <script src="assets/js/vendors/validation.js"></script>
</head>

<body class="font-sans antialiased bg-white">
    <nav class="bg-white">
        @include('layouts.navigation')
        @include('layouts.nav1')
    </nav>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section class="px-4 py-10">
            <div class="max-w-7xl mx-auto">
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-800">My Wishlist</h1>
                    <p class="text-gray-600">
                        There are <strong id="wishlist-count-number">{{ count(session('wishlist', [])) }}</strong>
                        products in this wishlist.
                    </p>

                </div>
                @if (count(session('wishlist', [])) > 0)


                    <div class="overflow-x-auto">
                        <table class="w-full border text-left text-sm text-gray-700">
                            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                                <tr>

                                    <th class="p-3"></th>
                                    <th class="p-3">Product</th>
                                    <th class="p-3">Amount</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Actions</th>
                                    <th class="p-3">Remove</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">

                                @foreach ($wishlist as $item)
                                    <tr class="hover:bg-gray-50" data-wishlist-item-id="{{ $item['id'] }}">
                                        <td class="p-3">
                                            <img src="{{ asset('assets/images/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                                id="image_path" class="w-16 h-16 rounded object-cover" />
                                        </td>
                                        <td class="p-3">
                                            <div>

                                                <p class="font-medium text-gray-800">{{$item['name']}}</p>
                                            </div>
                                        </td>
                                        <td class="p-3">${{ number_format($item['price'], 2) }}</td>
                                        <td class="p-3">
                                            <span
                                                class="inline-block px-2 py-1 text-xs font-semibold text-white bg-freshGreen rounded">In
                                                Stock</span>
                                        </td>
                                        <td class="p-3">
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                                <button type="submit"
                                                    class=" text-white bg-freshGreen hover:bg-green-700 text-xs rounded p-2">Add
                                                    to
                                                    Cart</button>
                                            </form>
                                        </td>
                                        <td class="p-3">
                                            <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                            <button onclick="removeFromWishlist({{ $item['id'] }})"
                                                class="text-gray-500 hover:text-red-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 inline" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else
                    <div class="bg-gray-100 rounded-lg p-10 flex flex-col items-center justify-center text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-500 mb-4" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path d="M12.1 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 
                                                                         2 5.42 4.42 3 7.5 3c1.74 0 3.41 0.81 
                                                                         4.5 2.09C13.09 3.81 14.76 3 16.5 3 
                                                                         19.58 3 22 5.42 22 8.5c0 3.78-3.4 
                                                                         6.86-8.55 11.54L12.1 21.35z" />
                        </svg>
                        <p class="text-gray-500 text-lg font-semibold">Your wishlist is empty.</p>
                    </div>

                @endif

            </div>
        </section>
    </main>
</body>
<script>
    function removeFromWishlist(productId) {
        console.log('Attempting to remove product ID:', productId);
        console.log('CSRF Token:', document.querySelector('meta[name="csrf-token"]').content);
        fetch('/wishlist/remove', {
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

                // Remove item row
                const itemElement = document.querySelector(`[data-wishlist-item-id="${productId}"]`);
                if (itemElement) {
                    itemElement.remove();
                }

                // Update header icon badge
                const iconCount = document.getElementById('wishlist-count');
                if (iconCount) {
                    iconCount.innerText = data.count;
                }

                // Update wishlist page text "There are X products"
                const textCount = document.getElementById('wishlist-count-number');
                if (textCount) {
                    textCount.innerText = data.count;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to remove from wishlist.');
            });
    }




</script>

</html>