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
                <div class="max-w-9xl mx-auto p-6 bg-white rounded-md shadow">
                    <div class="mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-x-24 p-6 gap-y-10 border-b">
                        {{-- Images --}}
                        @if ($product->images->count() > 0)
                            <div class="col-span-2">
                                <!-- Main Image -->
                                <div class="bg-[#f8f5f1] rounded-lg shadow">
                                    <img src="{{ asset('assets/images/' . $product->images->first()->image) }}"
                                        alt="{{ $product->name }}" id="image_path"
                                        class="w-full h-[400px] object-cover rounded-lg" />
                                </div>

                                <!-- Thumbnails -->
                                <div class="mt-4 flex gap-4 justify-center">
                                    @foreach ($product->images as $image)
                                        <button
                                            class="w-20 h-20 border rounded-md overflow-hidden hover:ring-2 hover:ring-freshGreen {{ $loop->first ? 'ring-2 ring-freshGreen' : '' }}">
                                            <img src="{{ asset('assets/images/' . $image->image) }}" alt=""
                                                class="w-full h-full object-cover" />
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="col-span-2">
                                <div
                                    class="bg-gray-100 rounded-lg shadow flex flex-col items-center justify-center h-[400px] space-y-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="120px" height="120px" viewBox="0 0 24 24"
                                        fill="none">
                                        <mask id="mask0_1358_2927" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="3"
                                            y="3" width="18" height="18">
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
                        <div class="col-span-2">
                            <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
                            {{-- Basic info --}}
                            <div class="mb-6 space-y-2">
                                <p><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
                                @if($product->old_price)
                                    <p><strong>Old Price:</strong> <span
                                            class="line-through">${{ number_format($product->old_price, 2) ?? 'N/A' }}</span>
                                    </p>
                                @endif
                                <p><strong>SKU:</strong> {{ $product->sku }}</p>
                                <p><strong>Stock:</strong> {{ $product->stock }}</p>
                                <p><strong>Category:</strong> {{ $product->category?->name ?? 'Uncategorized' }}</p>
                                <p><strong>Subcategory:</strong> {{ $product->subcategory?->name ?? 'Uncategorized' }}
                                </p>
                                <p><strong>Quantity Sold:</strong> {{ $product->qty_vendu ?? 0 }}</p>
                                <div class="flex space-x-2"><strong>Rating: </strong>
                                    <div class="flex items-center gap-2">
                                        <div class="flex text-yellow-400 text-lg">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($product->rating >= $i)
                                                    <i class="bi bi-star-fill"></i>
                                                @elseif ($product->rating > $i - 1)
                                                    <i class="bi bi-star-half"></i>
                                                @else
                                                    <i class="bi bi-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="text-sm text-gray-500">({{ $product->reviews_count ?? 0 }}
                                            reviews)</span>
                                    </div>
                                </div>
                                <p><strong>Description:</strong>{{ $product->description ?? ' No description available for this product.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex space-x-4 p-4 py-6">
                        <div class="py-6 w-2/3 p-4">
                            <h4 class="text-xl font-semibold mb-4 ">Supplier Info</h4>
                            <p><strong>Name:</strong> {{ $supplier->name ?? ''}}</p>
                            <p><strong>Email:</strong> {{ $supplier->email ?? '' }}</p>
                            <p><strong>Phone:</strong> {{ $supplier->phone ?? ''}}</p>
                            <p><strong>Address:</strong>
                                {{ $supplier->address ?? ''}},{{ $supplier->city ?? '' }},{{ $supplier->country ?? ''}}
                            </p>
                        </div>
                        @if($product->attributeValues->isNotEmpty())
                            <div x-show="tab === 'info'" class="py-6 w-full p-4 border-l">
                                <h4 class="text-xl font-semibold mb-4">Details</h4>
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
                                                                    class="inline-block bg-gray-300 text-gray-700 text-xs px-2 py-1 rounded mr-1 mb-1">
                                                                    {{ $item }}
                                                                </span>
                                                            @endforeach
                                                        @else
                                                            <span
                                                                class="inline-block bg-gray-300 text-gray-700 text-xs px-2 py-1 rounded mr-1 mb-1">
                                                                {{ $value->value }}
                                                            </span>
                                                        @endif
                                                    @endforeach
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.product.index') }}"
                            class="inline-flex items-center px-4 mt-8 py-2 bg-gray-700 text-gray-100 text-sm font-medium rounded hover:bg-gray-500 transition">
                            ← Back to Product list </a>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>

</html>