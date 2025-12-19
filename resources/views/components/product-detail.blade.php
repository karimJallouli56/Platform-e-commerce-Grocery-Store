@props(['product'])
@props(['inCart'])

<section class="py-10 bg-white">
    <div>
        <form id="add-to-cart-form" class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-x-24 gap-y-10">
            @csrf
            <!-- LEFT COLUMN -->
            @if ($product->images->count() > 0)
                <div x-data="{ 
                                activeIndex: 0, 
                                images: [
                                    @foreach ($product->images as $img)
                                        '{{ asset('assets/images/' . $img->image) }}',
                                    @endforeach
                                ],
                                direction: 'right'
                            }" class="w-full max-w-lg mx-auto">

                    <!-- Main Image -->
                    <div class="bg-[#f8f5f1] rounded-lg shadow overflow-hidden relative h-[400px]">
                        <template x-for="(img, index) in images" :key="index">
                            <img x-show="index === activeIndex" :src="img" alt="{{ $product->name }}"
                                class="absolute inset-0 w-full h-full object-cover rounded-lg transform transition-all duration-500 ease-in-out"
                                :class="direction === 'right' 
                                            ? 'translate-x-0' 
                                            : 'translate-x-0'" x-transition:enter="transform transition duration-500"
                                x-transition:enter-start="translate-x-full opacity-0"
                                x-transition:enter-end="translate-x-0 opacity-100"
                                x-transition:leave="transform transition duration-500"
                                x-transition:leave-start="translate-x-0 opacity-100"
                                x-transition:leave-end="-translate-x-full opacity-0" />
                        </template>
                    </div>

                    <!-- Thumbnails -->
                    <div class="mt-4 flex gap-4 justify-center">
                        <template x-for="(thumb, index) in images" :key="'thumb' + index">
                            <button @click="direction = (index > activeIndex) ? 'right' : 'left'; activeIndex = index"
                                :class="activeIndex === index ? 'ring-2 ring-freshGreen' : ''" type="button"
                                class="w-20 h-20 border rounded-md overflow-hidden hover:ring-2 hover:ring-freshGreen transition-all duration-300">
                                <img :src="thumb" alt="" class="w-full h-full object-cover" />
                            </button>
                        </template>
                    </div>
                </div>
            @else
                <div>
                    <div
                        class="bg-gray-100 rounded-lg shadow flex flex-col items-center justify-center h-[400px] space-y-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="120px" height="120px" viewBox="0 0 24 24"
                            fill="none">
                            <mask id="mask0_1358_2927" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="3" y="3"
                                width="18" height="18">
                                <path
                                    d="M3 11C3 7.22876 3 5.34315 4.17157 4.17157C5.34315 3 7.22876 3 11 3H13C16.7712 3 18.6569 3 19.8284 4.17157C21 5.34315 21 7.22876 21 11V13C21 16.7712 21 18.6569 19.8284 19.8284C18.6569 21 16.7712 21 13 21H11C7.22876 21 5.34315 21 4.17157 19.8284C3 18.6569 3 16.7712 3 13V11Z"
                                    fill="#000000" />
                            </mask>
                            <g mask="url(#mask0_1358_2927)">
                                <path
                                    d="M12.6887 14.5694L11.1918 12.9365C9.9224 11.5517 9.28772 10.8593 8.46257 10.8217C7.63742 10.7842 6.94243 11.416 5.55245 12.6796L3.63072 14.4266C3.33204 14.6981 3.1827 14.8339 3.09823 15.0102C3.08945 15.0285 3.08124 15.047 3.07359 15.0658C3 15.2469 3 15.4487 3 15.8524C3 19.5206 3 21.3546 4.08333 22.5089C4.19186 22.6246 4.30718 22.7337 4.42866 22.8356C5.64128 23.8533 7.47254 23.7515 11.1351 23.5481L14.447 23.3641C17.0575 23.219 18.3627 23.1465 19.2979 22.4901C19.7385 22.1809 20.1122 21.7859 20.3965 21.3288C21 20.3586 21 19.0514 21 16.4369V16.2426C21 15.8352 21 15.6314 20.9616 15.4382C20.9103 15.1806 20.8089 14.9357 20.6629 14.7173C20.5535 14.5535 20.4094 14.4094 20.1213 14.1213C19.4624 13.4624 19.1329 13.1329 18.7654 12.9807C18.2753 12.7777 17.7247 12.7777 17.2346 12.9807C16.8671 13.1329 16.5376 13.4624 15.8787 14.1213L15.3722 14.6278C14.7797 15.2203 14.4834 15.5166 14.1241 15.5501C14.048 15.5572 13.9713 15.5555 13.8956 15.5451C13.5381 15.4961 13.2549 15.1872 12.6887 14.5694Z"
                                    fill="#0aad0a" fill-opacity="0.24" />
                            </g>
                            <circle cx="16" cy="9" r="2" fill="#088E08" />
                        </svg>

                        <p class="text-gray-600 text-lg">No images available</p>
                    </div>
                </div>
            @endif

            <!-- RIGHT COLUMN -->
            <div class="ml-12 space-y-4">
                <!-- Category -->
                <div>
                    <p class="text-green-600 text-base font-medium uppercase">
                        {{ $product->category->name ?? 'Uncategorized' }}
                    </p>

                    <p class="text-gray-400 text-sm font-medium uppercase">
                        {{ $product->subcategory->name ?? 'Uncategorized' }}
                    </p>
                </div>

                <!-- Title -->
                <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>

                <!-- Rating -->
                <div class="flex items-center gap-2">
                    <div class="flex text-yellow-400 text-lg">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($product->averageRating() >= $i)
                                <i class="bi bi-star-fill"></i>
                            @elseif ($product->averageRating() > $i - 1)
                                <i class="bi bi-star-half"></i>
                            @else
                                <i class="bi bi-star"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="text-sm text-gray-500">({{ $product->ratingCount() ?? 0 }} reviews)</span>
                </div>

                <!-- Price -->
                <div class="flex items-center gap-3 text-2xl font-semibold text-gray-800">
                    <span>${{ number_format($product->price, 2) }}</span>
                    @if($product->old_price)
                        <span class="line-through text-gray-400 text-lg">
                            ${{ number_format($product->old_price, 2) }}
                        </span>
                        <span class="text-red-600 text-lg font-semibold">
                            {{ 100 - round(($product->price / $product->old_price) * 100) }}% Off
                        </span>
                    @endif
                </div>

                <!-- Quantity -->
                <div class="flex items-center my-4 sm:my-0 rounded-md overflow-hidden p-2">
                    <!-- Minus Button -->
                    <div>
                        <div class="inline-flex">
                            <button type="button" data-field="quantity" class="mr-2" onclick="changeQty(this, -1)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect width="24" height="24" fill="white" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12ZM8 12C8 11.4477 8.44772 11 9 11H15C15.5523 11 16 11.4477 16 12C16 12.5523 15.5523 13 15 13H9C8.44772 13 8 12.5523 8 12Z"
                                        fill="#0aad0a" />
                                </svg>
                            </button>

                            <!-- Quantity Input -->
                            <input type="number" step="1" min="1" max="{{  $product->stock - $inCart }}" name="quantity"
                                value="1"
                                class="no-spinner w-12 h-12 text-sm text-center border border-gray-300 rounded-full text-gray-800 focus:outline-none focus:ring-2 focus:ring-freshGreen" />

                            <!-- Plus Button -->
                            <button type="button" data-field="quantity" class="ml-2" onclick="changeQty(this, 1)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28px" height="28px" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect width="24" height="24" fill="white" />
                                    <path class="qty-icon" fill-rule="evenodd" clip-rule="evenodd"
                                        d="M13 9C13 8.44772 12.5523 8 12 8C11.4477 8 11 8.44772 11 9V11H9C8.44772 11 8 11.4477 8 12C8 12.5523 8.44772 13 9 13H11V15C11 15.5523 11.4477 16 12 16C12.5523 16 13 15.5523 13 15V13H15C15.5523 13 16 12.5523 16 12C16 11.4477 15.5523 11 15 11H13V9ZM2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12Z"
                                        fill="#0aad0a" />
                                </svg>

                            </button>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400 text-center">Available to add
                                :{{  $product->stock - $inCart }}</p>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-4">
                    <button type="submit"
                        class="bg-freshGreen text-white px-6 py-3 rounded-md font-semibold hover:bg-green-700 flex items-center gap-2">
                        <i class="bi bi-cart-plus-fill"></i> Add to cart
                    </button>
                    <button type="button" onclick="submitWishlist({{ $product->id }})" class=" p-3 rounded-md
                        text-freshGreen hover:text-green-700 ">
                        <i class=" bi bi-heart-fill"></i>
                    </button>

                </div>

                <!-- Info -->
                <div class="border-t pt-4 text-xl text-gray-600 space-y-6">
                    <p><strong>Product Code:</strong> {{ $product->sku ?? 'N/A' }}</p>
                    <p><strong>Availability:</strong> {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}</p>
                    <p><strong>Description:</strong>
                        {{ $product->description ?? 'No description available for this product.' }}</p>

                    </p>
                </div>
            </div>
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="name" value="{{ $product->name }}">
            <input type="hidden" name="price" value="{{ $product->price }}">
            <input type="hidden" name="old_price" value="{{ $product->old_price ?? '' }}">

        </form>
        <form id="wishlist-form" action="{{ route('wishlist.add') }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="product_id" id="wishlist-product-id">
        </form>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const cartForm = document.getElementById('add-to-cart-form');

        if (cartForm) {
            cartForm.addEventListener('submit', function (e) {
                e.preventDefault();

                const formData = new FormData(cartForm);
                const data = Object.fromEntries(formData.entries());

                fetch('{{ route('cart.add') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Added to cart!');

                            // Update cart count
                            if (data.count !== undefined) {
                                const cartCount = document.getElementById('cart-count');
                                if (cartCount) {
                                    cartCount.textContent = data.count;
                                }
                            }
                        } else {
                            alert(data.message || 'Failed to add to cart.');
                        }
                    })
                    .catch(error => {
                        console.error('Cart error:', error);
                        alert('An error occurred while adding to cart.');
                    });
            });
        }
    });
</script>