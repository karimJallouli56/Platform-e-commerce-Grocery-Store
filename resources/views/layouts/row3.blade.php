<!-- Banner Section -->
<section class="mb-2">
    <div class="container mx-auto px-4 py-7">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Banner 1 -->
            <div class="rounded-lg bg-cover bg-center px-8 py-10 text-gray-800"
                style="background-image: url('{{ asset('assets/images/banner/grocery-banner.png') }}');">
                <h3 class="text-2xl font-bold mb-2">Fruits & Vegetables</h3>
                <p class="mb-4">
                    Get Upto <span class="font-bold">30%</span> Off
                </p>
                <a href="{{url('/product-list')}}"
                    class="bg-gray-900 text-white px-4 py-2 rounded hover:bg-gray-800">Shop Now</a>
            </div>

            <!-- Banner 2 -->
            <div class="rounded-lg bg-cover bg-center px-8 py-10 text-gray-800"
                style="background-image: url('{{ asset('assets/images/banner/grocery-banner-2.jpg') }}');">
                <h3 class="text-2xl font-bold mb-2">Freshly Baked Buns</h3>
                <p class="mb-4">
                    Get Upto <span class="font-bold">25%</span> Off
                </p>
                <a href="{{url('/product-list')}}"
                    class="bg-gray-900 text-white px-4 py-2 rounded hover:bg-gray-800">Shop Now</a>
            </div>
        </div>
    </div>
</section>