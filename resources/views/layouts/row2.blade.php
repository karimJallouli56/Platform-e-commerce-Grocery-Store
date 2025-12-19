<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Swiper Category Cards</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />


    <style>
        .box-green-shadow {
            box-shadow: 0 0 10px 2px rgba(100, 114, 100, 0.39);
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        .box-green-shadow:hover {
            box-shadow: 0 0 10px 3px rgba(10, 173, 10, 0.4);
            transform: scale(1.07);
        }

        swiper-container {
            --swiper-navigation-size: 26px;
            padding: 0 10px;
        }

        swiper-container::part(button-next),
        swiper-container::part(button-prev) {
            color: #0aad0a;
            background-color: none;
            padding: 10px;
            border-radius: 9999px;
        }

        swiper-container::part(button-prev) {
            margin-left: -20px;
            margin-top: -35px;
        }

        swiper-container::part(button-next) {
            margin-right: -20px;
            margin-top: -35px;
        }

        swiper-container::part(button-next):hover,
        swiper-container::part(button-prev):hover {
            color: rgb(6, 109, 6);
        }
    </style>
</head>

<body>
    <section class="my-14 mt-0 mb-0">
        <div class="mb-6 ml-6">
            <h3 class="text-2xl font-semibold mt-10">Featured Categories</h3>
        </div>
        <div class="flex gap-6 overflow-x-auto pb-0 snap-x ">
            <swiper-container class="mySwiper h-[320px] w-[1200px] block mx-auto " init="false" navigation="true"
                style=" margin-left: 0px;">
                <!-- Slide -->
                @foreach($categories as $category)
                    <swiper-slide>
                        @php
                            $query = request()->except('page');

                            // Set only the selected category (as a single-element array)
                            $query['categories'] = [$category->id];

                            $url = url('/product-list') . '?' . http_build_query($query);
                        @endphp
                        <a href="{{ $url }}" class="flex text-center w-46"
                            style="width:215px; margin-top:50px; margin-left: 38px;">
                            <div
                                class="border w-[300px] h-[200px] rounded-lg p-4 bg-white shadow hover:shadow-lg transition box-green-shadow flex flex-col justify-center items-center">
                                <img src="{{ asset('assets/images/' . $category->path) }}" alt="{{ $category->name }}"
                                    class="mb-3 rounded max-h-[150px] object-contain" />
                                <p class="text-sm text-gray-800 font-medium truncate">{{ $category->name }}</p>
                            </div>
                        </a>
                    </swiper-slide>
                @endforeach
            </swiper-container>
        </div>
    </section>

    <!-- Swiper Web Component Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-element-bundle.min.js"></script>

    <script>
        const swiperEl = document.querySelector('.mySwiper');
        Object.assign(swiperEl, {
            slidesPerView: 4, // changed from 5 to 4
            spaceBetween: 5,
            autoplay: {
                delay: 5000,
            },
            navigation: true,
            breakpoints: {
                640: { slidesPerView: 2, spaceBetween: 5 },
                768: { slidesPerView: 3, spaceBetween: 5 },
                1024: { slidesPerView: 4, spaceBetween: 5 } // updated from 5 to 4
            }
        });
        swiperEl.initialize();

    </script>
</body>

</html>