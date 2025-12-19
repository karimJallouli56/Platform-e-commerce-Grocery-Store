<ul class="space-y-2 p-4 h-screen w-auto overflow-y-auto text-gray-700" id="sideNavbar">

    <!-- Dashboard -->
    <li>
        <a href="/admin/dashboard"
            class="flex items-center px-4 py-2 rounded  bg-freshGreen font-semibold  {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-500 text-white' : 'text-white hover:bg-green-700' }}">
            <i class="bi bi-house mr-2"></i>
            Dashboard
        </a>
    </li>

    <!-- Products -->
    <li
        x-data="{ open: {{ request()->routeIs('admin.product.*') || request()->routeIs('admin.attribute.*') || request()->routeIs('admin.attributeValue.*') ? 'true' : 'false' }} }">
        <button @click="open = !open"
            class="flex items-center w-full px-4 py-2 rounded hover:bg-gray-100 focus:outline-none"
            :class="{ 'bg-gray-200 text-green-600': open }">
            <i class="bi bi-box mr-2"></i>
            <span class="flex-1 text-left">Products</span>
            <svg :class="open ? 'rotate-90' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <ul class="ml-6 mt-1 space-y-1 text-sm overflow-hidden transition-all duration-300"
            :style="open ? 'max-height: 1000px;' : 'max-height: 0px;'">
            <li>
                <a href="{{ url('admin/product') }}" class="block px-4 py-2 rounded hover:bg-gray-100
                {{ request()->routeIs('admin.product.*') ? 'bg-gray-200 text-green-600' : 'text-gray-900' }}">
                    All Products
                </a>
            </li>

            <li>
                <a href="{{ url('admin/attribute') }}" class="block px-4 py-2 rounded hover:bg-gray-100
                {{ request()->routeIs('admin.attribute.*') ? 'bg-gray-200 text-green-600' : 'text-gray-900' }}">
                    Product Attributes
                </a>
            </li>
            <li>
                <a href="{{ url('admin/attributeValue') }}" class="block px-4 py-2 rounded hover:bg-gray-100
                {{ request()->routeIs('admin.attributeValue.*') ? 'bg-gray-200 text-green-600' : 'text-gray-900' }}">
                    Attribute Values
                </a>
            </li>
        </ul>
    </li>
    <!-- Categories -->
    <li
        x-data="{ open: {{ request()->routeIs('admin.category.*') || request()->routeIs('admin.subcategory.*') ? 'true' : 'false' }} }">
        <button @click="open = !open"
            class="flex items-center w-full px-4 py-2 rounded hover:bg-gray-100 focus:outline-none"
            :class="{ 'bg-gray-200 text-green-600': open }">
            <i class="bi bi-grid mr-2"></i>
            <span class="flex-1 text-left">Categories</span>
            <svg :class="open ? 'rotate-90' : ''" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <ul class="ml-6 mt-1 space-y-1 text-sm overflow-hidden transition-all duration-300"
            :style="open ? 'max-height: 1000px;' : 'max-height: 0px;'">
            <li>
                <a href="{{ url('admin/category') }}" class="block px-4 py-2 rounded hover:bg-gray-100
                {{ request()->routeIs('admin.category.*') ? 'bg-gray-200 text-green-600' : 'text-gray-900' }}">
                    Categories
                </a>
            </li>

            <li>
                <a href="{{ url('admin/subcategory') }}" class="block px-4 py-2 rounded hover:bg-gray-100
                {{ request()->routeIs('admin.subcategory.*') ? 'bg-gray-200 text-green-600' : 'text-gray-900' }}">
                    Subcategories
                </a>
            </li>
        </ul>
    </li>

    <!-- Orders -->
    <li>
        <a href="{{ url('admin/order') }}"
            class="flex items-center px-4 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.order.*') ? 'bg-gray-200 text-green-600' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="bi bi-list-task mr-2"></i>
            Orders
        </a>
    </li>
    <!-- Shipping -->
    <li>
        <a href="{{ url('admin/shipping') }}"
            class="flex items-center px-4 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.shipping.*') ? 'bg-gray-200 text-green-600' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="bi bi-truck fs-4 mr-2"></i>
            Shipping
        </a>
    </li>
    <!-- Customers-->
    <li>
        <a href="{{ url('admin/customer') }}"
            class="flex items-center px-4 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.customer.*') ? 'bg-gray-200 text-green-600' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="bi bi-people mr-2"></i>
            Customers
        </a>
    </li>
    <!-- Suppliers -->
    <li>
        <a href="{{ url('admin/supplier') }}"
            class="flex items-center px-4 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.supplier.*') ? 'bg-gray-200 text-green-600' : 'text-gray-900 hover:bg-gray-100' }}">
            <i class="bi bi-person-badge mr-2"></i>
            Suppliers
        </a>
    </li>
    <!-- Reviews -->
    <li>
        <a href="/admin/review" class="flex items-center px-4 py-2 rounded hover:bg-gray-100">
            <i class="bi bi-star mr-2"></i>
            Reviews
        </a>
    </li>
</ul>