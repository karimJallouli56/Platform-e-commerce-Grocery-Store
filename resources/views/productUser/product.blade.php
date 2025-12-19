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
    <!-- AlpineJS pour les tabs -->
    <script src="https://unpkg.com/alpinejs" defer></script>

    <style>
        /* Supprimer les flèches sur Chrome */
        input[type=number].no-spinner::-webkit-inner-spin-button,
        input[type=number].no-spinner::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .star input:checked~svg,
        .star:hover~.star svg,
        .star:hover svg {
            color: #facc15;
            /* Yellow-400 */
        }

        .star svg {
            color: #d1d5db;
            /* Gray-300 */
            transition: color 0.3s;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <nav class="bg-white">
        @include('layouts.navigation')
        @include('layouts.nav1')
    </nav>
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-product-detail :product="$product" :inCart="$inCart" />
        <!-- resources/views/product/test.blade.php -->


        <section class="mt-14">
            <div class="max-w-7xl mx-auto px-4" x-data="{ tab: 'info' }">
                <!-- Tabs Navigation -->
                <div class="flex space-x-6 border-b mb-6">
                    <button @click="tab = 'info'"
                        :class="tab === 'info' ? 'text-green-600 border-b-2 border-green-600' : 'text-gray-500'"
                        class="pb-2">Information</button>
                    <button @click="tab = 'reviews'"
                        :class="tab === 'reviews' ? 'text-green-600 border-b-2 border-green-600' : 'text-gray-500'"
                        class="pb-2">Reviews</button>
                </div>

                <!-- Tab: Information -->
                <div x-show="tab === 'info'">
                    <h3 class="text-xl font-semibold -mt-4">Details</h3>
                    <table class="w-full text-base text-left text-gray-700">
                        <tbody>
                            @foreach($product->attributeValues->groupBy('attribute.name') as $attributeName => $values)
                                <tr class="border-b {{ $loop->even ? 'bg-gray-100' : '' }}">
                                    <th class="px-4 py-2 font-medium text-gray-500 w-1/3">
                                        {{ ucfirst($attributeName) }}
                                    </th>
                                    <td class="px-4 py-2 text-gray-500">
                                        @foreach($values as $value)
                                            @if($value->attribute->value_type === 'list')
                                                @foreach(explode('/', $value->value) as $item)
                                                    <span
                                                        class="inline-block bg-gray-300 text-gray-700 text-md px-2 py-1 rounded mr-1 mb-1">
                                                        {{ $item }}
                                                    </span>
                                                @endforeach
                                            @else
                                                <span class="inline-block text-gray-700 text-md px-2 py-1 rounded mr-1 mb-1">
                                                    {{ $value->value }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table><br><br><br>
                </div>
                @php
                    $rating = $product->averageRating();
                    $fullStars = floor($rating);
                    $halfStar = ($rating - $fullStars) >= 0.5 ? true : false;
                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                @endphp

                <div x-show="tab === 'reviews'">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-14">
                        {{-- LEFT: Summary --}}
                        <div class="space-y-4">
                            <h2 class="text-xl font-bold">Customer reviews</h2>
                            <div class="flex items-center space-x-2">

                                <div class="flex items-center gap-1 text-yellow-400 text-sm mt-2">
                                    {{-- Full stars --}}
                                    @for ($i = 0; $i < $fullStars; $i++)
                                        <i class="bi bi-star-fill"></i>
                                    @endfor

                                    {{-- Half star --}}
                                    @if ($halfStar)
                                        <i class="bi bi-star-half"></i>
                                    @endif

                                    {{-- Empty stars --}}
                                    @for ($i = 0; $i < $emptyStars; $i++)
                                        <i class="bi bi-star"></i>
                                    @endfor
                                </div>
                                <span class="text-gray-700 mt-2">{{$product->averageRating()}} out of 5</span>
                            </div>
                            <p class="text-sm text-gray-500">{{$reviews->count()}} global ratings</p>

                            {{-- Rating Distribution --}}
                            @foreach(range(5, 1) as $star)
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm w-4">{{ $star }}</span>
                                    <div class="bg-gray-200 w-full h-2 rounded">
                                        <div class="bg-yellow-400 h-2 rounded"
                                            style="width: {{ $product->ratingPercentages()[$star] ?? 0 }}%"></div>
                                    </div>
                                    <span
                                        class="text-sm text-gray-500">{{ $product->ratingPercentages()[$star] ?? 0 }}%</span>
                                </div>
                            @endforeach

                            {{-- Write a Review --}}
                            <div class="pt-6">
                                <h3 class="font-semibold">Review this product</h3>
                                <p class="text-sm text-gray-500 mb-4">Share your thoughts with other customers.</p>
                                <div x-data="{ open: false, rating: 0 }">

                                    <!-- Button -->
                                    <button @click="open = true"
                                        class="bg-freshGreen text-white px-6 py-3 rounded-md font-semibold hover:bg-green-700 flex items-center gap-2">
                                        Write the Review
                                    </button>

                                    <!-- Popup -->
                                    <div x-show="open"
                                        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50">
                                        <div @click.away="open = false" class="bg-white rounded-lg w-1/3 p-6">

                                            <h2 class="text-lg font-semibold mb-4">Add a Review</h2>

                                            <form action="{{ route('review.store') }}" method="POST">
                                                @csrf

                                                <!-- Title -->
                                                <label for="title"
                                                    class="block mb-1 mt-1 text-sm font-medium text-gray-700">Title</label>
                                                <input name="title"
                                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5"
                                                    placeholder="Title" required />

                                                <!-- Comment -->
                                                <label for="comment"
                                                    class="block mb-1 mt-1 text-sm font-medium text-gray-700">
                                                    Comment</label>
                                                <textarea name="comment"
                                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-freshGreen focus:border-freshGreen p-2.5"
                                                    placeholder="Your review..." required></textarea>

                                                <!-- Star Rating (simple) -->
                                                <div class="mb-3">
                                                    <label class="block mb-1 font-medium">Rating:</label>
                                                    <div id="rating-stars"
                                                        class="flex flex-row-reverse justify-end gap-1">
                                                        @for ($i = 5; $i >= 1; $i--)
                                                            <label class="cursor-pointer">
                                                                <input type="radio" name="rating" value="{{ $i }}"
                                                                    class="hidden" />
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                                                    viewBox="0 0 24 24"
                                                                    class="w-8 h-8 transition-all duration-200 text-gray-300">
                                                                    <path
                                                                        d="M12 .587l3.668 7.431L24 9.753l-6 5.848L19.336 24 
                                                                                                                                                                                                                                                         12 20.202 4.664 24 6 15.601 0 9.753l8.332-1.735z" />
                                                                </svg>
                                                            </label>
                                                        @endfor
                                                    </div>
                                                </div>
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                                <div class="flex justify-end gap-2">
                                                    <button type="button" @click="open = false"
                                                        class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Cancel</button>
                                                    <button type="submit"
                                                        class="px-4 py-2 bg-freshGreen text-white rounded hover:bg-green-600">Submit</button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>

                        {{-- RIGHT: Reviews --}}
                        <div class="col-span-2 space-y-6">
                            <h2 class="text-xl font-bold">Reviews</h2>
                            @foreach ($reviews as $review)
                                <div class="border-b pb-6">
                                    <div class="flex items-start space-x-4">
                                        <div class="flex-1">
                                            <div class="flex justify-between items-center">
                                                <div>
                                                    <p class="font-semibold">{{ $review->user->username }}</p>
                                                    <p class="text-xs text-gray-500">
                                                        {{ $review->created_at->format('d F Y') }} •
                                                        @if ($review->isVerified)
                                                            <span class="text-green-600 font-medium">Verified
                                                                Purchase</span>
                                                        @else
                                                            <span class="text-red-600 font-medium">Unverified
                                                                Purchase</span>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex text-yellow-400 gap-2">
                                                @for ($i = 0; $i < $review->rating; $i++)
                                                    <i class="bi bi-star-fill"> </i>
                                                @endfor
                                            </div>
                                            <p class="font-bold mb-1">{{ $review->title ?? 'Review Title' }}</p>
                                            <p class="text-sm text-gray-700">{{ $review->comment }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </section>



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
    function sessionQty(stock) {
        let tempQty = document.querySelector('input[type="number"]').value;
        let sessionStock = stock;
        sessionStock -= parseInt(tempQty.value);
        return sessionStock;
    }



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






    const starContainer = document.getElementById('rating-stars');
    const labels = Array.from(starContainer.querySelectorAll('label')).reverse(); // left to right

    labels.forEach((label, idx) => {
        label.addEventListener('click', () => {
            labels.forEach((l, i) => {
                const star = l.querySelector('svg');
                if (i <= idx) {
                    star.classList.remove('text-gray-300');
                    star.classList.add('text-yellow-400');
                } else {
                    star.classList.remove('text-yellow-400');
                    star.classList.add('text-gray-300');
                }
            });
        });
    });

</script>

</html>