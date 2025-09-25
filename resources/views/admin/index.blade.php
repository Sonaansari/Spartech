<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

 {{-- New CSS Links For dashboard Cards--}}
  @include('admin.layout.css')
</head>
<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      @include('admin.layout.sidebar')

      <!-- Main Content -->
      <div class="col-md-10">
        <!-- Topbar -->
        @include('admin/layout/topbar')

        <!-- Dashboard Cards -->
        <div class="row dashboard-cards my-4">
          <div class="col-md-4">
            <div class="card p-3 text-center">
              <i class="bi bi-person-circle text-primary"></i>
              <h5>Customer</h5>
              <p>3400 Customers | 2600 Traders</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card p-3 text-center">
              <i class="bi bi-box text-warning"></i>
              <h5>Orders</h5>
              <p>3400 Pending | 2600 New</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card p-3 text-center">
              <i class="bi bi-star text-success"></i>
              <h5>Featured Product</h5>
              <p>3400 New | 2600 Featured</p>
            </div>
          </div>
        </div>

        <!-- Revenue Chart -->
        <div class="chart-container">
          <h6>Revenue</h6>
          <canvas id="revenueChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const ctx = document.getElementById('revenueChart');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['5k', '10k', '15k', '20k', '25k', '30k', '35k', '40k', '45k', '50k'],
        datasets: [
          {
            label: 'Sales',
            data: [20, 60, 30, 50, 80, 40, 60, 70, 50, 20],
            borderColor: '#f9b233',
            backgroundColor: 'rgba(249, 178, 51, 0.3)',
            fill: true,
            tension: 0.4
          },
          {
            label: 'Profit',
            data: [15, 40, 20, 40, 70, 30, 50, 60, 40, 15],
            borderColor: '#8e5ea2',
            backgroundColor: 'rgba(142, 94, 162, 0.3)',
            fill: true,
            tension: 0.4
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: true,
            position: 'bottom'
          }
        }
      }
    });
  </script>
</body>
</html>
