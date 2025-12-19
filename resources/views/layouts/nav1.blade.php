<nav class="bg-white border-b border-gray-200 shadow text-sm font-medium">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center h-16 space-x-10 ml-6">

            <!-- ALL DEPARTMENTS + DROPDOWN -->
            <div class="relative group">
                <button
                    class="flex items-center bg-freshGreen hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-md transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <rect x="3" y="3" width="7" height="7" stroke-width="2" />
                        <rect x="14" y="3" width="7" height="7" stroke-width="2" />
                        <rect x="14" y="14" width="7" height="7" stroke-width="2" />
                        <rect x="3" y="14" width="7" height="7" stroke-width="2" />
                    </svg>
                    All Departments
                    <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- DROPDOWN MENU -->

                <div
                    class="absolute left-0 mt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible translate-y-2 group-hover:translate-y-0 transition-all duration-200 ease-out bg-white border rounded shadow-md w-52 z-10">
                    @foreach ($categories as $category)
                        @php
                            $query = request()->except('page');

                            // Set only the selected category (as a single-element array)
                            $query['categories'] = [$category->id];

                            $url = url('/product-list') . '?' . http_build_query($query);
                        @endphp

                        <a href="{{ $url }}"
                            class="block px-4 py-2 hover:bg-gray-100 {{ in_array($category->id, (array) request()->input('categories')) ? 'bg-gray-200 font-bold' : 'text-gray-800' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach




                </div>
            </div>

            <div class="flex space-x-6 items-center">
                <a href="{{ url('/') }}"
                    class="{{ request()->is('/') ? 'text-green-600 font-semibold' : 'text-gray-800' }} hover:text-green-600 transition">
                    Home
                </a>

                <a href="{{ url('/product-list') }}"
                    class="{{ request()->is('product-list*') || request()->is('product-shop*') ? 'text-green-600 font-semibold' : 'text-gray-800' }} hover:text-green-600 transition">
                    Shop
                </a>

                <a href="{{ url('/about') }}"
                    class="{{ request()->is('about') ? 'text-green-600 font-semibold' : 'text-gray-800' }} hover:text-green-600 transition">
                    About
                </a>

                <a href="{{ url('/help') }}"
                    class="{{ request()->is('help') ? 'text-green-600 font-semibold' : 'text-gray-800' }} hover:text-green-600 transition">
                    Help
                </a>

                <a href="{{ url('/contact') }}"
                    class="{{ request()->is('contact') ? 'text-green-600 font-semibold' : 'text-gray-800' }} hover:text-green-600 transition">
                    Contact
                </a>
            </div>

        </div>
    </div>
</nav>