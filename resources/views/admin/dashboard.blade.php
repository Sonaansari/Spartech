@extends('admin.layouts.app')

@section('content')
    <div class="page-wrapper">
        <div class="content">
            <!-- Top Stat Cards -->
            <div class="row g-4">
                <!-- Customer -->
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="stat-card">
                        <div class="icon-box purple">
                            <img src="{{ asset('admin/assets/img/icons/dash1.svg') }}" alt="customer">
                        </div>
                        <h6 class="title">Customer</h6>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <h5 class="fr mb-0">3400</h5>
                                <small><span class="dot purple-dot"></span> Customer</small>
                            </div>
                            <div>
                                <h5 class="fr mb-0">2600</h5>
                                <small><span class="dot lightpurple-dot"></span> Trader</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders -->
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="stat-card">
                        <div class="icon-box yellow">
                            <img src="{{ asset('admin/assets/img/icons/dash2.svg') }}" alt="orders">
                        </div>
                        <h6 class="title">Orders</h6>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <h5 class="fr mb-0">3400</h5>
                                <small><span class="dot yellow-dot"></span> Pending Order</small>
                            </div>
                            <div>
                                <h5 class="fr mb-0">2600</h5>
                                <small><span class="dot lightyellow-dot"></span> New Order</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Featured Product -->
                <div class="col-lg-4 col-sm-6 col-12">
                    <div class="stat-card">
                        <div class="icon-box green">
                            <img src="{{ asset('admin/assets/img/icons/dash3.svg') }}" alt="featured">
                        </div>
                        <h6 class="title">Featured Product</h6>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <h5 class="fr mb-0">3400</h5>
                                <small><span class="dot purple-dot"></span> New Arrivals</small>
                            </div>
                            <div>
                                <h5 class="fr mb-0">2600</h5>
                                <small><span class="dot lightpurple-dot"></span> Featured</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Revenue Chart -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm rounded-3">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Revenue</h5>
                            <canvas id="revenueChart" height="120"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['5k', '10k', '15k', '20k', '25k', '30k', '35k', '40k', '45k', '50k'],
                datasets: [{
                        label: 'Sales',
                        data: [20, 30, 25, 45, 30, 70, 50, 60, 40, 55],
                        backgroundColor: 'rgba(255, 193, 7, 0.4)',
                        borderColor: 'transparent', // remove border line
                        fill: true,
                        tension: 0.4 // keep smooth curve, or set to 0 for straight fill
                    },
                    {
                        label: 'Profit',
                        data: [15, 65, 20, 30, 40, 35, 25, 45, 30, 65],
                        backgroundColor: 'rgba(156, 39, 176, 0.3)',
                        borderColor: 'transparent', // remove border line
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false // hide legend
                    }
                },
                elements: {
                    line: {
                        borderWidth: 0 // removes line completely
                    },
                    point: {
                        radius: 0 // remove points
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
