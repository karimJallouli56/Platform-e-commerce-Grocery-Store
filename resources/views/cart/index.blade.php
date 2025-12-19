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
    <style>
        /* Supprimer les flèches sur Chrome */
        input[type=number].no-spinner::-webkit-inner-spin-button,
        input[type=number].no-spinner::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="bg-white">
        @include('layouts.navigation')
        @include('layouts.nav1')
    </nav>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section class="py-10 bg-white">
            <div class="grid grid-cols-1 lg:grid-cols-6 gap-6">
                <!-- Left Column: Cart Items -->
                <div class="col-span-4 bg-white shadow rounded-lg border">
                    <!-- Header -->
                    <div class="flex justify-between items-center px-6 py-4 border-b">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Your Cart</h2>
                            <p class="text-sm text-gray-500">Delivering to 382480</p>
                        </div>
                    </div>
                    @if (count(session('cart', [])) > 0)
                        <!-- Cart Items List -->
                        <ul class="divide-y divide-gray-200">
                            @foreach($cartItems as $key => $item)
                                <li class="p-6 flex flex-col sm:flex-row gap-4 items-center " data-cart-key="{{ $item['id'] }}">
                                    <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                    <img src="{{ asset('assets/images/' . $item['image'])}}"
                                        class="w-24 h-24 rounded-md object-cover" alt="{{$item['name'] }}">

                                    <div class="flex-1">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $item['name'] }}</h3>
                                        <div
                                            class="mt-2 text-green-600 hover:text-green-800 text-sm flex items-center gap-1 cursor-pointer">
                                            <button type="button" onclick="removeFromCart('{{ $item['id'] }}')"
                                                class="text-green-600 hover:text-green-800 text-sm flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M3 6h18M9 6v12m6-12v12M5 6l1 14a2 2 0 002 2h8a2 2 0 002-2l1-14M10 11v6m4-6v6"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Quantity -->
                                    <div class="flex items-center my-4 sm:my-0 rounded-md overflow-hidden p-2">
                                        <!-- Minus Button -->
                                        <div>
                                            <div class="inline-flex">
                                                <button type="button" data-field="quantity" class="mr-2"
                                                    onclick="changeQty(this, -1)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <rect width="24" height="24" fill="white" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM8 12C8 11.4477 8.44772 11 9 11H15C15.5523 11 16 11.4477 16 12C16 12.5523 15.5523 13 15 13H9C8.44772 13 8 12.5523 8 12Z"
                                                            fill="#0aad0a" />
                                                    </svg>
                                                </button>

                                                <!-- Quantity Input -->
                                                <input type="number" step="1" min="1" max="{{$item['stock']}}" name="quantity"
                                                    value="{{ $item['quantity'] }}"
                                                    class="no-spinner w-12 h-12 text-sm text-center border border-gray-300 rounded-full text-gray-800 focus:outline-none focus:ring-2 focus:ring-freshGreen" />

                                                <!-- Plus Button -->
                                                <button type=" button" data-field="quantity" class="ml-2"
                                                    onclick="changeQty(this, 1)">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <rect width="24" height="24" fill="white" />
                                                        <path class="qty-icon" fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M13 9C13 8.44772 12.5523 8 12 8C11.4477 8 11 8.44772 11 9V11H9C8.44772 11 8 11.4477 8 12C8 12.5523 8.44772 13 9 13H11V15C11 15.5523 11.4477 16 12 16C12.5523 16 13 15.5523 13 15V13H15C15.5523 13 16 12.5523 16 12C16 11.4477 15.5523 11 15 11H13V9ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12Z"
                                                            fill="#0aad0a" />
                                                    </svg>

                                                </button>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-400 text-center">Stock :{{ $item['stock'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="key" value="{{ $item['id'] }}">

                                    <!-- Right: Price -->
                                    <div class="text-right flex flex-col justify-center h-full ml-10">
                                        <p class="text-xl font-semibold text-gray-900">${{ $item['price'] }}</p>
                                        @if ($item['original_price'] > $item['price'])
                                            <p class="text-sm text-gray-400 line-through">${{ $item['original_price'] }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <!-- cart Footer -->
                        <div class="flex justify-between items-center px-6 py-4 border-t bg-gray-50">
                            <a href="{{url('/product-list')}}"
                                class="bg-freshGreen hover:bg-green-700 text-white font-medium py-2 px-4 rounded">
                                Continue Shopping
                            </a>
                            <button onclick="changeQtyUpdate()"
                                class="bg-gray-800 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded">
                                Update Cart
                            </button>

                        </div>
                    @else
                        <div class="bg-gray-100 p-10 flex flex-col items-center justify-center text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="120px" height="120px" viewBox="0 0 24 24"
                                fill="none" class="opacity-50 mb-4">
                                <path opacity="0.4"
                                    d="M19.48 12.95H21.5V11.51C21.5 9.44001 19.81 7.75 17.74 7.75H6.26C4.19 7.75 2.5 9.44001 2.5 11.51V18.24C2.5 20.31 4.19 22 6.26 22H17.74C19.81 22 21.5 20.31 21.5 18.24V17.05H19.6C18.52 17.05 17.53 16.26 17.44 15.18C17.38 14.55 17.62 13.96 18.04 13.55C18.41 13.17 18.92 12.95 19.48 12.95ZM6.6 20.58C6.45 20.72 6.26 20.79 6.07 20.79C5.88 20.79 5.69 20.72 5.54 20.58L5.01 20.05L4.46 20.6C4.31 20.75 4.12 20.82 3.93 20.82C3.74 20.82 3.55 20.75 3.4 20.6C3.11 20.31 3.11 19.83 3.4 19.54L3.95 18.99L3.42 18.46C3.13 18.17 3.13 17.69 3.42 17.4C3.72 17.11 4.19 17.11 4.49 17.4L5.01 17.93L5.51 17.42C5.81 17.13 6.28 17.13 6.58 17.42C6.87 17.72 6.87 18.19 6.58 18.49L6.07 18.99L6.6 19.51C6.89 19.81 6.89 20.28 6.6 20.58Z"
                                    fill="#292D32" />
                                <path
                                    d="M14.85 3.95012V7.75011H6.26C4.19 7.75011 2.5 9.44012 2.5 11.5101V7.84014C2.5 6.65014 3.23 5.59009 4.34 5.17009L12.28 2.17009C13.52 1.71009 14.85 2.62012 14.85 3.95012Z"
                                    fill="#292D32" />
                                <path
                                    d="M22.5608 13.9702V16.0302C22.5608 16.5802 22.1208 17.0302 21.5608 17.0502H19.6008C18.5208 17.0502 17.5308 16.2602 17.4408 15.1802C17.3808 14.5502 17.6208 13.9602 18.0408 13.5502C18.4108 13.1702 18.9208 12.9502 19.4808 12.9502H21.5608C22.1208 12.9702 22.5608 13.4202 22.5608 13.9702Z"
                                    fill="#292D32" />
                                <path
                                    d="M14 12.75H7C6.59 12.75 6.25 12.41 6.25 12C6.25 11.59 6.59 11.25 7 11.25H14C14.41 11.25 14.75 11.59 14.75 12C14.75 12.41 14.41 12.75 14 12.75Z"
                                    fill="#292D32" />
                                <path
                                    d="M5 15C4.06 15 3.19 15.33 2.5 15.88C1.58 16.61 1 17.74 1 19C1 19.75 1.21 20.46 1.58 21.06C2.27 22.22 3.54 23 5 23C6.01 23 6.93 22.63 7.63 22C7.94 21.74 8.21 21.42 8.42 21.06C8.79 20.46 9 19.75 9 19C9 16.79 7.21 15 5 15ZM3.42 18.46C3.13 18.17 3.13 17.69 3.42 17.4C3.72 17.11 4.19 17.11 4.49 17.4L5.01 17.93L5.51 17.42C5.81 17.13 6.28 17.13 6.58 17.42C6.87 17.72 6.87 18.19 6.58 18.49L6.07 18.99L6.6 19.51C6.89 19.81 6.89 20.28 6.6 20.58C6.45 20.72 6.26 20.79 6.07 20.79C5.88 20.79 5.69 20.72 5.54 20.58L5.01 20.05L4.46 20.6C4.31 20.75 4.12 20.82 3.93 20.82C3.74 20.82 3.55 20.75 3.4 20.6C3.11 20.31 3.11 19.83 3.4 19.54L3.95 18.99L3.42 18.46Z"
                                    fill="#292D32" />
                            </svg>
                            <!-- Empty Message -->
                            <p class="text-lg text-gray-500 font-semibold">Your cart is empty</p>
                        </div>
                        <div class="flex justify-between items-center px-6 py-4 border-t bg-gray-50">
                            <a href="{{url('/product-list')}}"
                                class="bg-freshGreen hover:bg-green-700 text-white font-medium py-2 px-4 rounded">
                                Start Shopping
                            </a>
                        </div>
                    @endif
                </div>



                <!-- Right Column: Summary -->
                <div class="col-span-2">
                    <div class="bg-white shadow rounded-lg p-6 border">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Summary</h2>

                        <div class="border border-gray-200 divide-y divide-gray-200 rounded-lg mb-4">
                            <div class="flex justify-between p-4">
                                <span class="text-gray-700">Item Subtotal</span>
                                <span id="subtotal"
                                    class="font-medium text-gray-800">${{ number_format($totals['subtotal'], 2) }}</span>
                            </div>
                            <div class="flex justify-between p-4 font-semibold">
                                <span class="text-gray-900">Subtotal</span>
                                <span id="total"
                                    class="text-gray-900">${{ number_format($totals['subtotal'], 2) }}</span>
                            </div>
                        </div>
                        <form action="{{ route('checkout.index') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full bg-[#0aad0a] text-white font-semibold py-3 rounded-lg hover:bg-green-700 transition flex justify-between px-6">
                                <span>Go to Checkout</span>
                                <span id="total_checkout"
                                    class="text-white">${{ number_format($totals['subtotal'], 2) }}</span>
                            </button>
                        </form>

                        <p class="text-sm text-gray-500 mt-q">
                            By placing your order, you agree to the
                            <a href="#" class="text-green-600 underline">Terms of Service</a> and
                            <a href="#" class="text-green-600 underline">Privacy Policy</a>.
                        </p>

                        <!-- <div class="mt-6">
                            <h3 class="text-md font-semibold text-gray-800 mb-2">Add Promo or Gift Card</h3>
                            <input type="text" placeholder="Promo or Gift Card"
                                class="w-full border border-gray-300 rounded-md px-4 py-2 mb-3 focus:ring-2 focus:ring-green-500" />
                            <button
                                class="w-full border border-gray-800 text-gray-900 font-semibold py-2 rounded-md hover:bg-gray-900 hover:text-white transition">
                                Redeem
                            </button>
                            <p class="text-xs text-gray-400 mt-2">Terms & Conditions apply</p>
                        </div> -->
                    </div>
                </div>
            </div>
        </section>
    </main>

</body>
<script>
    function changeQty(button, step) {
        const wrapper = button.closest('.flex');
        const input = wrapper.querySelector('input[name="quantity"]');
        let value = parseInt(input.value);

        if (!isNaN(value)) {
            value += step;
            if (value >= parseInt(input.min) && value <= parseInt(input.max)) {
                input.value = value;
            }
        }
    }
    function removeFromCart(key) {
        fetch('/cart/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ key: key })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove item row from DOM
                    const row = document.querySelector(`[data-cart-key="${key}"]`);
                    if (row) row.remove();

                    // Update cart count if available
                    const cartCount = document.getElementById('cart-count');
                    if (cartCount && data.count !== undefined) {
                        cartCount.textContent = data.count;
                    }

                    // Update totals
                    updateCartTotals();

                    // Optional message
                    // alert('Item removed from cart.');
                } else {
                    alert(data.message || 'Could not remove item.');
                }
            })
            .catch(error => {
                console.error('Remove cart error:', error);
                alert('An error occurred.');
            });
    }

    function updateCartTotals() {
        fetch("{{ route('cart.totals') }}")
            .then(res => res.json())
            .then(data => {
                if (data.success && data.totals) {
                    document.getElementById('subtotal').innerText = `$${data.totals.subtotal}`;
                    document.getElementById('total').innerText = `$${data.totals.subtotal}`;
                    document.getElementById('total_checkout').innerText = `$${data.totals.subtotal}`;
                }
            })
            .catch(() => alert("Failed to update totals."));
    }

    function changeQtyUpdate() {
        const items = document.querySelectorAll('li[data-cart-key]');
        const updates = [];

        items.forEach(item => {
            const key = item.getAttribute('data-cart-key');
            const qtyInput = item.querySelector('input[name="quantity"]');
            if (!key || !qtyInput) return;

            const qty = qtyInput.value;

            updates.push(
                fetch("{{ route('cart.update') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ key, quantity: qty })
                }).then(res => res.json())
            );
        });

        Promise.all(updates).then(() => {
            updateCartTotals();
            // Optional: alert("Cart updated!");
        });
    }



</script>

</html>