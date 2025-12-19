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
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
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
    <main class="w-full bg-gray-100 px-4 sm:px-6 lg:px-8">

        <div class="min-h-screen py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-10">Checkout</h2>

                @if (session('error'))
                    <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="grid md:grid-cols-5 gap-8">
                    <!-- Left Column: Cart Items -->
                    <div class="bg-white rounded-lg shadow p-6 col-span-3">
                        <form action="{{ route('order.place') }}" method="POST">
                            @csrf

                            <!-- Payment Method -->
                            <div>
                                <h3 class="text-lg font-semibold text-gray-700 mb-3">Payment Method</h3>
                                <div class="space-y-2">
                                    <label class="flex items-center space-x-2">
                                        <input type="radio" name="payment_method" value="card" checked
                                            class="text-green-600 focus:ring-green-500">
                                        <span>Credit / Debit Card</span>
                                    </label>
                                    <label class="flex items-center space-x-2">
                                        <input type="radio" name="payment_method" value="paypal"
                                            class="text-green-600 focus:ring-green-500">
                                        <span>PayPal</span>
                                    </label>
                                    <label class="flex items-center space-x-2">
                                        <input type="radio" name="payment_method" value="cash on delivery"
                                            class="text-green-600 focus:ring-green-500">
                                        <span>Cash on Delivery</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Shipping Method -->
                            <div class="mt-6">
                                <h3 class="text-lg font-semibold text-gray-700 mb-3">Shipping Method</h3>
                                <select name="shipping_method" id="shipping_method"
                                    class="w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach ($shippings as $shipping)
                                        <option value="{{ $shipping->id }}" data-price="{{ $shipping->price }}">
                                            {{ $shipping->method }} - ({{ $shipping->description }}) -
                                            ${{ number_format($shipping->price, 2) }}
                                        </option>
                                    @endforeach
                                </select>

                                <!-- Hidden input to hold the selected shipping_id -->
                                <input type="hidden" name="shipping_id" id="shipping_id">
                            </div>

                            <!-- Summary -->
                            <div class="border-t pt-6 mt-6 space-y-3 text-gray-700">
                                <div class="flex justify-between">
                                    <span>Subtotal</span>
                                    <span id="subtotal-amount">{{ number_format($totals['subtotal'], 2) }} $</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Shipping</span>
                                    <span id="shipping-amount">0.00 $</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Service Fee</span>
                                    <span id="service-fee">{{ number_format($totals['service_fee'], 2) }} $</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold text-gray-900 pt-4 border-t">
                                    <span>Total</span>
                                    <span id="total-amount">{{ number_format($totals['total'], 2) }} $</span>
                                </div>
                            </div>
                            <!-- Hidden Inputs -->
                            <input type="hidden" name="total" id="total"
                                value="{{ number_format($totals['total'], 2) }}">
                            <!-- Submit Button -->
                            <button type="submit"
                                class="w-full mt-6 bg-freshGreen text-white font-semibold py-3 rounded-md hover:bg-green-700 transition duration-200">
                                Confirm and Place Order
                            </button>
                        </form>
                    </div>


                    <!-- Right Column: Checkout Form -->
                    <div class="bg-white rounded-lg shadow p-6 col-span-2">
                        <h3 class="text-xl font-semibold text-gray-700 mb-4">Your Items</h3>
                        <ul class="divide-y divide-gray-200">
                            @foreach ($cart as $item)
                                <li class="flex justify-between items-center py-4">
                                    <div>
                                        <p class="text-gray-900 font-medium">{{ $item['name'] }}</p>
                                        <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                    </div>
                                    <p class="text-gray-800 font-semibold">
                                        {{ number_format($item['price'] * $item['quantity'], 2) }} $
                                    </p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>


    </main>
</body>
<script>
    function changeQty(button, step) {
        const wrapper = button.closest('.inline-flex');
        const input = wrapper.querySelector('input[name="quantity"]');

        let value = parseInt(input.value);

        if (!isNaN(value)) {
            value += step;
            if (value >= parseInt(input.min) && value <= parseInt(input.max)) {
                input.value = value;
            }
        }
    }


    function updateShippingAmount() {
        const shippingSelect = document.getElementById('shipping_method');
        const shippingIdInput = document.getElementById('shipping_id');
        const finalTotalInput = document.getElementById('total');

        const selectedOption = shippingSelect.options[shippingSelect.selectedIndex];
        const shippingPrice = parseFloat(selectedOption.dataset.price || 0);
        const subtotal = parseFloat(document.getElementById('subtotal-amount').textContent.replace('$', '').trim()) || 0;
        const serviceFee = parseFloat(document.getElementById('service-fee').textContent.replace('$', '').trim()) || 0;

        // Update shipping and total display
        const total = subtotal + serviceFee + shippingPrice;

        document.getElementById('shipping-amount').textContent = shippingPrice.toFixed(2) + ' $';
        document.getElementById('total-amount').textContent = total.toFixed(2) + ' $';

        // Update hidden inputs
        shippingIdInput.value = shippingSelect.value;
        finalTotalInput.value = total.toFixed(2);
    }
    document.addEventListener('DOMContentLoaded', function () {
        // Initial calculation
        updateShippingAmount();

        // Trigger on change
        const shippingSelect = document.getElementById('shipping_method');
        shippingSelect.addEventListener('change', updateShippingAmount);
    });

</script>

</html>