<nav x-data="{ open: false }" class="bg-white border-r shadow-xl">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center space-x-10">
                <!-- Logo -->
                <div class="w-[400px] -ml-28">
                    <a class="navbar-brand d-none d-lg-block" href="{{url('/')  }}">
                        <img src="http://localhost:8000/assets/images/logo/freshcart-logo.svg"
                            alt="eCommerce HTML Template">
                    </a>
                </div>
            </div>

            <div class="flex items-center space-x-6">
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
                                <span class="text-darkGray-light text-sm">{{
    Str::ucfirst(Auth::user()->firstName)}}</span>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>