<section class="mt-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="swiper">

            <!-- Slides -->
            <div class="swiper-wrapper">

                <!-- Slide 1 -->
                <div class="swiper-slide rounded-lg bg-cover bg-center text-white"
                    style="background-image: url('/assets/images/slider/slide-1.jpg');">
                    <div class="px-8 py-14 md:py-20 md:pl-20 max-w-2xl">
                        <span class="inline-block bg-yellow-400 text-black text-sm font-semibold px-3 py-1 rounded">
                            Opening Sale Discount 50%
                        </span>
                        <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mt-4">SuperMarket For Fresh
                            Grocery</h2>
                        <p class="text-lg text-gray-700 mt-2">
                            Introduced a new model for online grocery shopping and convenient home delivery.
                        </p>
                        <a href="{{url('/product-list')}}"
                            class="inline-flex items-center bg-black text-white mt-4 px-5 py-2 rounded hover:bg-gray-800 transition">
                            Shop Now
                            <i class="feather-icon icon-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="swiper-slide rounded-lg bg-cover bg-center text-white"
                    style="background-image: url('/assets/images/slider/slider-2.jpg');">
                    <div class="px-8 py-14 md:py-20 md:pl-20 max-w-2xl">
                        <span class="inline-block bg-yellow-400 text-black text-sm font-semibold px-3 py-1 rounded">
                            Free Shipping - orders over $100
                        </span>
                        <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mt-4">
                            Free Shipping on <br />
                            orders over <span class="text-freshGreen">$100</span>
                        </h2>
                        <p class="text-lg text-gray-700 mt-2">
                            Free Shipping to First-Time Customers Only, After promotions and discounts are
                            applied.
                        </p>
                        <a href="{{url('/product-list')}}"
                            class="inline-flex items-center bg-black text-white mt-4 px-5 py-2 rounded hover:bg-gray-800 transition">
                            Shop Now
                            <i class="feather-icon icon-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Dots -->
            <div class="swiper-pagination mt-6 flex justify-center space-x-2"></div>

            <!-- Arrows -->
            <div class="swiper-button-prev text-gray-600 opacity-70 hover:opacity-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </div>
            <div class="swiper-button-next text-gray-600 opacity-70 hover:opacity-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </div>


        </div>
    </div>
</section>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>


<script>
    const swiper = new Swiper('.swiper', {
        loop: true,
        autoplay: {
            delay: 5000,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            bulletClass:
                "swiper-pagination-bullet bg-red-300 w-3 h-3 rounded-full",
            bulletActiveClass: "swiper-pagination-bullet-active bg-freshGreen",
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
</script>