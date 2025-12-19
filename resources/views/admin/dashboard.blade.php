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
    <script src="assets/js/vendors/validation.js"></script>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 flex flex-col">
        <!-- Navbar -->
        <nav class="bg-white shadow">
            @include('layouts.adminNavBar')
        </nav>

        <!-- Grid layout -->
        <div class="flex flex-1 bg-white border-r">
            <!-- Sidebar -->
            <aside class="w-auto bg-white p-4 h-full">
                @include('layouts.adminSideBar')
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-6 bg-gray-100 dark:bg-gray-900 h-full">
                <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                    <!-- Earnings Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                        <!-- Earnings -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-lg font-semibold">Earnings</h4>
                                <div class="bg-red-100 text-red-700 p-2 rounded-full">
                                    <i class="bi bi-currency-dollar"></i>
                                </div>
                            </div>
                            <h1 class="text-2xl font-bold mb-1">${{$monthlyEarnings}}</h1>
                            <p class="text-sm text-gray-500">Monthly revenue</p>
                        </div>

                        <!-- Orders -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-lg font-semibold">Orders</h4>
                                <div class="bg-yellow-100 text-yellow-700 p-2 rounded-full">
                                    <i class="bi bi-cart"></i>
                                </div>
                            </div>
                            <h1 class="text-2xl font-bold mb-1">{{ $numberOrders }}</h1>

                            <p class="text-sm text-gray-500"><span
                                    class="text-black font-semibold">{{$ordersToday  }}+</span> New Sales For Today
                            </p>
                        </div>

                        <!-- Customer -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-lg font-semibold">Customer</h4>
                                <div class="bg-blue-100 text-blue-700 p-2 rounded-full">
                                    <i class="bi bi-people"></i>
                                </div>
                            </div>
                            <h1 class="text-2xl font-bold mb-1">{{$customersCount}}</h1>
                            <p class="text-sm text-gray-500"><span
                                    class="text-black font-semibold">{{ $newCustomers }}+</span> new in 2
                                days</p>
                        </div>
                    </div>

                    <!-- Revenue Chart -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
                        <div class="col-span-2 bg-white rounded-lg shadow p-6">
                            <div class="flex justify-between items-center mb-4">
                                <div>
                                    <h3 class="text-xl font-semibold">Revenue</h3>
                                    <small class="text-gray-500">(+63%) than last year</small>
                                </div>
                                <select class="border-gray-300 rounded px-2 py-1">
                                    <option>2019</option>
                                    <option>2020</option>
                                    <option>2021</option>
                                    <option>2022</option>
                                    <option selected>2023</option>
                                </select>
                            </div>

                            <div id="revenueChart" class="h-64 bg-gray-50">
                                <canvas id="incomeExpenseChart" class="w-full h-64"></canvas>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-xl font-semibold mb-6">Total Sales</h3>
                            <div id="totalSale"
                                class="h-96 bg-gray-50 flex items-center justify-center rounded-lg shadow">
                                <div id="chart"></div>
                            </div>
                        </div>
                    </div>



                    <!-- Recent Orders Table -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6 border-b">
                            <h3 class="text-xl font-semibold">Recent Order</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left rtl:text-right text-gray-800">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-300">
                                    <tr>
                                        <th class="px-6 py-3">ID</th>
                                        <th class="px-6 py-3">User</th>
                                        <th class="px-6 py-3">Total</th>
                                        <th class="px-6 py-3">Items</th>
                                        <th class="px-6 py-3">Date</th>
                                        <th class="px-6 py-3">Status</th>
                                        <th class="px-6 py-3">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    @foreach ($orders as $order)
                                                                        <tr class="hover:bg-gray-100">
                                                                            <td class="px-6 py-4">{{ $order->id }}</td>
                                                                            <td class="px-6 py-4">
                                                                                {{ $order->user->firstName . ' ' . $order->user->lastName ?? '—' }}
                                                                            </td>

                                                                            <td class="px-6 py-4">{{ number_format($order->total, 2) }} TND</td>
                                                                            <td class="px-6 py-4">
                                                                                @foreach ($order->items as $item)
                                                                                    <div class="mb-1">
                                                                                        {{ $item->product->name }} x {{ $item->quantity }}
                                                                                    </div>
                                                                                @endforeach
                                                                            </td>
                                                                            <td class="px-6 py-4">{{ $order->created_at->format('Y-m-d h:m:s')}}</td>
                                                                            <td class="px-6 py-4 capitalize"><span class="mt-4 md:mt-0 inline-block px-4 py-1 rounded-full text-sm font-medium
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            {{ match ($order->status) {
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                            default => 'bg-gray-100 text-gray-800'
                                        } }}">
                                                                                    {{ ucfirst($order->status) }}
                                                                                </span></td>
                                                                            <td class="px-6 py-4">
                                                                                <a href="{{ route('admin.order.show', $order->id) }}"
                                                                                    class="font-medium text-blue-600 hover:underline">View</a>

                                                                            </td>
                                                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
<script src="{{ asset('assets/js/vendors/chart.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var options = {
            chart: {
                type: 'donut',
                height: 300
            },
            series: [6000, 2000, 1000, 600],
            labels: ['Shippings', 'Refunds', 'Order', 'Income'],
            colors: ['#0aad0a', '#ffc107', '#db3030', '#016bf8'],
            legend: {
                position: 'bottom'
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();

    });

    const ctx = document.getElementById('incomeExpenseChart').getContext('2d');

    const incomeExpenseChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'March', 'April', 'May', 'June', 'July'],
            datasets: [
                {
                    label: 'Total Income',
                    data: [30000, 40000, 25000, 47000, 38000, 65000, 100000],
                    borderColor: '#22c55e', // green-500
                    backgroundColor: 'rgba(34, 197, 94, 0.2)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#22c55e',
                    pointBorderColor: '#22c55e'
                },
                {
                    label: 'Total Expense',
                    data: [80000, 30000, 40000, 80000, 35000, 40000, 35000],
                    borderColor: '#facc15', // yellow-400
                    backgroundColor: 'rgba(250, 204, 21, 0.2)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#facc15',
                    pointBorderColor: '#facc15'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return value / 1000 + 'k';
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            let value = context.parsed.y;
                            return `${context.dataset.label}: ${value.toLocaleString()} DA`;
                        }
                    }
                }
            }
        }
    });
</script>


</html>