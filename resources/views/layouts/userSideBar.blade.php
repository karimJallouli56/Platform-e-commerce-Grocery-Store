<!-- Heading and Mobile Toggle -->
<div class="flex justify-between items-center md:hidden py-4">
    <h3 class="text-base font-medium">Account Setting</h3>
    <button class="btn border border-gray-400 text-gray-600 md:hidden p-2 rounded" type="button"
        @click="accountOpen = !accountOpen">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18m-6 6h6M3 6h18" />
        </svg>
    </button>
</div>

<!-- Nav -->
<div class="pt-10 pr-0 md:pr-10">
    <ul class="flex flex-col space-y-2  ml-6">
        <!-- Nav Item -->
        <li>
            <a href="{{route('myOrder.index')}}"
                class="flex items-center px-4 py-2 rounded-md text-gray-900 font-medium hover:bg-gray-200 {{ request()->routeIs('myOrder.index') ? 'bg-gray-200 text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="me-2">
                    <!-- Shopping Bag Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 8h14l1 12H4L5 8zm7-5a3 3 0 00-3 3v2h6V6a3 3 0 00-3-3z" />
                    </svg>
                </i>
                My Orders
            </a>
        </li>

        <!-- Nav Item -->
        <li>
            <a href="{{route('profile.edit')}}"
                class="flex items-center px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 {{ request()->routeIs('profile.edit') ? 'bg-gray-200 text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="me-2">
                    <!-- Settings Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4m0-12v2m0 16v-2m-4-4H4m16 0h-4m-1.66-7.34L16.95 7.05m-9.9 9.9l1.41-1.41m0-9.9L7.05 7.05m9.9 9.9l-1.41-1.41" />
                    </svg>
                </i>
                Account
            </a>
        </li>

        <!-- Nav Item -->
        <li>
            <a href="/account/payment-method"
                class="flex items-center px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100">
                <i class="me-2">
                    <!-- Credit Card Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-500" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M3 6h18M5 16h2m4 0h8m-9 0h-1m-4-4h16a1 1 0 011 1v7a1 1 0 01-1 1H4a1 1 0 01-1-1v-7a1 1 0 011-1z" />
                    </svg>
                </i>
                Payment Method
            </a>
        </li>
        <!-- Divider -->
        <li>
            <hr class="my-2 border-gray-300" />
        </li>

        <!-- Logout -->
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center px-4 py-2 rounded-md text-red-600 hover:bg-gray-100">
                    <i class="me-2">
                        <!-- Log out Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 11-4 0v-1m0-8V5a2 2 0 114 0v1" />
                        </svg>
                    </i>
                    Log out
                </button>
            </form>
        </li>
    </ul>
</div>