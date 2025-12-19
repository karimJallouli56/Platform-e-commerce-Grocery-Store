<section class="my-14">
    <div class="container mx-auto px-4">
        <div class="mb-6">
            <h3 class="text-2xl font-semibold">Popular Products</h3>
        </div>

        <!-- Updated grid layout: fewer columns = wider cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <!-- Product Card 2 -->
            @foreach ($products as $product)
                <div class="bg-white rounded-xl shadow-lg p-6 w-full">
                    <div class="relative text-center">
                        @if ($product->old_price != null)
                            <span
                                class="absolute top-2 left-2 bg-freshGreen text-white text-xs px-2 py-1 rounded">{{ 100 - round(($product->price / $product->old_price) * 100) }}%</span>
                        @endif
                        @if ($product->images->count() > 0)
                            <a href="#">
                                <img src="{{ asset('assets/images/' . $product->images->first()->image) }}" alt="{{ $product->name }}"
                                    class="mb-4 mx-auto h-48 object-contain">
                            </a>
                        @else
                            <div class="mb-4 mx-auto h-48 flex justify-center items-center bg-gray-100 rounded">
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
                            </div>
                        @endif
                        <div class="absolute top-2 right-2 flex flex-col gap-2">

                            <a href="{{ route('product.showShop', ['id' => $product->id]) }}"
                                class="text-gray-600 hover:text-black"><i class="bi bi-eye"></i></a>
                            <button type="button" onclick="submitWishlist({{ $product->id }})"
                                class="text-gray-600 hover:text-black"><i class="bi bi-heart"></i></button>

                        </div>
                    </div>

                    <div class="text-sm text-green-700 mt-2">
                        @php
                            $query = request()->except('page');

                            // Set only the selected category (as a single-element array)
                            $query['categories'] = [$product->category_id];

                            $url = url('/product-list') . '?' . http_build_query($query);
                        @endphp
                <a href="{{ $url}}"
                    class="hover:text-gray-800">{{$product->category->name}}</a>
            </div>
            <div class="text-xs text-gray-500 mb-2">
                @php
    $query = request()->except(['page', 'category']); // Remove 'page' and 'category'
    
    // Add the subcategory ID as categories[]
    $query['categories'] = [$product->subcategory_id];

    $url1 = url('/product-list') . '?' . http_build_query($query);
@endphp
                <a href="{{ $url1 }}"
                    class="hover:text-gray-800">{{$product->subcategory->name??''}}</a>
            </div>
                    <h2 class="text-base font-medium truncate">
                        <a href="{{ route('product.showShop', ['id' => $product->id]) }}"
                            class="text-gray-800 hover:text-freshGreen">{{ $product->name }}</a>
                    </h2>

                    @php
                $rating = $product->averageRating(); // Example: 4.5
                $fullStars = floor($rating);
                $halfStar = ($rating - $fullStars) >= 0.5 ? true : false;
                $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
            @endphp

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

                {{-- Rating text --}}
                
                <span class="text-gray-500 ml-2">
                    {{ number_format($product->averageRating() , 1) }} ({{ $product->ratingCount() }})
                </span>
               
            </div>

                    <div>
                        <span class="text-gray-900 font-semibold text-lg">${{number_format($product->price, 2)}}</span>
                        @if ($product->old_price != null)
                            <span class="line-through text-gray-400 text-sm">${{number_format($product->old_price, 2)}}</span>
                        @endif
                    </div>
                    <div class="mt-auto flex justify-end">
                        <button type="button" onclick="submitCart({{ $product->id }})"
                            class="bg-freshGreen text-white px-4 py-1 rounded-md font-semibold hover:bg-green-700 flex items-center gap-2">
                            <i class="bi bi-cart-plus-fill"></i> Add
                        </button>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>