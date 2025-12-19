<!-- Primary Navigation Menu -->
<span class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16 items-center">
        <div class="flex items-center space-x-6">
            <div class="flex items-center space-x-6">
                <div></div>
                <!-- Wishlist -->
                <a href="{{ route('wishlist') }}" class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6 text-darkGray-light hover:text-freshGreen-light focus:text-freshGreen-light transition-colors duration-200"
                        viewBox="0 0 18 18" tabindex="0">
                        <path
                            d="M1.24264 8.24264L8 15L14.7574 8.24264C15.553 7.44699 16 6.36786 16 5.24264V5.05234C16 2.8143 14.1857 1 11.9477 1C10.7166 1 9.55233 1.55959 8.78331 2.52086L8 3.5L7.21669 2.52086C6.44767 1.55959 5.28338 1 4.05234 1C1.8143 1 0 2.8143 0 5.05234V5.24264C0 6.36786 0.44699 7.44699 1.24264 8.24264Z"
                            fill="currentColor" />
                    </svg>

                    <span
                        class="absolute -top-3 -right-3 flex items-center justify-center h-5 w-5 text-xs font-bold text-white bg-freshGreen rounded-full">
                        5
                    </span>
                </a>
                <!-- Cart -->
                <a href="{{ route('wishlist') }}" class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6 text-darkGray-light hover:text-freshGreen-light focus:text-freshGreen-light cursor-pointer transition-colors duration-200"
                        viewBox="0 0 24 24" fill="currentColor" tabindex="0">
                        <path
                            d="M10.62,14l-1,2H19a1,1,0,0,1,0,2H9.62a2,2,0,0,1-1.79-2.89L8.9,13,5.32,4H3A1,1,0,0,1,3,2H5.32A2,2,0,0,1,7.18,3.26L7.88,5H20.8l.09,0a1,1,0,0,1,.48.05,1,1,0,0,1,.56,1.3l-2.8,7a1,1,0,0,1-.93.63Zm-.12,5A1.5,1.5,0,1,0,12,20.5,1.5,1.5,0,0,0,10.5,19Zm6,0A1.5,1.5,0,1,0,18,20.5,1.5,1.5,0,0,0,16.5,19Z"
                            fill="currentColor" />
                    </svg>

                    <span
                        class="absolute -top-3 -right-3 flex items-center justify-center h-5 w-5 text-xs font-bold text-white bg-freshGreen rounded-full">
                        1
                    </span>
                </a>

                <!-- Auth / Guest -->
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                                <div class="flex items-center space-x-2">
                                    <div class="relative">
                                        <svg class="w-6 h-6 text-darkGray-light hover:text-freshGreen-light focus:text-freshGreen-light-light cursor-pointer transition-colors duration-200"
                                            fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                            tabindex="0">
                                            <path
                                                d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z" />
                                        </svg>

                                        <div class="absolute -top-1 -right-1 flex items-center justify-center">
                                            <span
                                                class="absolute inline-flex h-3 w-3 rounded-full bg-freshGreen opacity-75 animate-ping"></span>
                                            <span
                                                class="relative inline-flex h-2.5 w-2.5 rounded-full bg-freshGreen ring-2 ring-white dark:ring-gray-800"></span>
                                        </div>
                                    </div>
                                    <span class="text-darkGray-light text-sm">{{ Str::ucfirst(Auth::user()->firstName)
                                                                    }}</span>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                @guest
                    <div class="flex items-center space-x-2">
                        <div class="relative">
                            <svg class="w-6 h-6 text-darkGray-light" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z" />
                            </svg>
                            <div class="absolute -top-1 -right-1 flex items-center justify-center">
                                <span
                                    class="absolute inline-flex h-3 w-3 rounded-full bg-red-400 opacity-75 animate-ping"></span>
                                <span
                                    class="relative inline-flex h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white dark:ring-gray-800"></span>
                            </div>
                        </div>
                        <span class="text-darkGray-light text-sm">Guest</span>
                    </div>

                    <div class="flex space-x-4">
                        <a href="{{ route('login') }}"
                            class="text-sm text-gray-700 dark:text-gray-200 hover:underline">Login</a>
                        <a href="{{ route('register') }}"
                            class="text-sm text-gray-700 dark:text-gray-200 hover:underline">Register</a>
                    </div>
                @endguest
            </div>
        </div>
</span>