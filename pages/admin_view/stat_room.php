<?php
include '../include/config.php';
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thống kê phòng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../assets/css/main.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .stat-card {
      min-height: 140px;

    }

    .chart-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 360px;
    }
  </style>
</head>

<body>

  <div class="d-flex">
    <?php include '../include/sidebar.php'; ?>
    <div class="flex-grow-1" style="margin-left: 220px;">
      <?php include '../include/navbar.php'; ?>

      <?php

      $total_rooms = $conn->query("SELECT COUNT(*) as total FROM rooms")->fetch_assoc()['total'];
      $total_students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
      $total_capacity = $conn->query("SELECT SUM(capacity) as total FROM rooms")->fetch_assoc()['total'];
      $occupancy_rate = $total_capacity > 0 ? round($total_students / $total_capacity * 100, 2) : 0;

      // Gender data
      $gender_data = [];
      $result = $conn->query("SELECT gender, COUNT(*) as total FROM students GROUP BY gender");
      while ($row = $result->fetch_assoc()) {
        $gender_data[$row['gender']] = $row['total'];
      }

      // Room type data
      $roomtype_data = [];
      $result = $conn->query("SELECT room_type, COUNT(*) as total FROM rooms GROUP BY room_type");
      while ($row = $result->fetch_assoc()) {
        $roomtype_data[$row['room_type']] = $row['total'];
      }


      // Check-in data
      $checkin_data = array_fill(1, 12, 0);
      $result = $conn->query("SELECT MONTH(check_in_date) as month, COUNT(*) as total FROM students GROUP BY MONTH(check_in_date)");
      while ($row = $result->fetch_assoc()) {
        $checkin_data[(int) $row['month']] = $row['total'];
      }
      ?>

      <div class="container-fluid py-4">
        <!-- Thống kê thẻ màu gradient -->
        <div class="row">
          <?php
          $cards = [
            ['title' => 'Tổng số phòng', 'value' => $total_rooms, 'color' => '#f5365c,#f56036', 'icon' => 'bi bi-door-open'],
            ['title' => 'Tổng sinh viên', 'value' => $total_students, 'color' => '#825ee4,#5e72e4', 'icon' => 'bi bi-people'],
            ['title' => 'Tổng sức chứa', 'value' => $total_capacity, 'color' => '#11cdef,#1171ef', 'icon' => 'bi bi-box'],
            ['title' => 'Tỉ lệ lấp đầy', 'value' => $occupancy_rate . '%', 'color' => '#2dce89,#2dcecc', 'icon' => 'bi bi-graph-up'],
          ];
          foreach ($cards as $card):
            ?>
            <div class="col-xl-3 col-sm-6 mb-4">
              <div class="card shadow border-0 stat-card"
                style="background: linear-gradient(135deg, <?= $card['color'] ?>);">
                <div class="card-body text-white">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h2 class="mb-0"><?= $card['value'] ?></h2>
                      <span><?= $card['title'] ?></span>
                    </div>
                    <i class="<?= $card['icon'] ?> fs-2"></i>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- 2 biểu đồ trên 1 hàng -->
        <div class="row">
          <div class="col-md-6 mb-4">
            <div class="card shadow">
              <div class="card-body">
                <h6 class="mb-3">Tỉ lệ loại phòng</h6>
                <div class="chart-wrapper">
                  <canvas id="roomTypeChart" style="max-height: 350px; max-width: 100%;"></canvas>
                </div>

              </div>
            </div>
          </div>
          <div class="col-md-6 mb-4">
            <div class="card shadow">
              <div class="card-body">
                <h6 class="mb-3">Lượt check-in theo tháng</h6>
                <canvas id="checkinChart" height="200"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Đặt ở TRƯỚC tất cả script sử dụng Chart -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>


  <script>

    const ctx = document.getElementById('roomTypeChart').getContext('2d');

    const roomTypeChart = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode(array_keys($roomtype_data)) ?>,
        datasets: [{
          label: 'Tỉ lệ loại phòng',
          data: <?= json_encode(array_values($roomtype_data)) ?>,
          backgroundColor: [
            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
          ],
          borderColor: '#fff',
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
        cutout: '40%', // Tăng độ "rỗng" ở giữa
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              font: {
                size: 14
              }
            }
          },
          datalabels: {
            formatter: (value, context) => {
              const total = context.chart.data.datasets[0].data.reduce((a, b) => a + b, 0);
              const percentage = ((value / total) * 100).toFixed(1) + '%';
              return percentage;
            },
            color: '#fff',
            font: {
              weight: 'bold',
              size: 16
            }
          },
          tooltip: {
            callbacks: {
              label: (context) => {
                const label = context.label || '';
                const value = context.parsed;
                return `${label}: ${value} sinh viên`;
              }
            }
          }
        }
      },
      plugins: [ChartDataLabels]
    });

    const checkinChart = new Chart(document.getElementById('checkinChart'), {
      type: 'line',
      data: {
        labels: ['Th1', 'Th2', 'Th3', 'Th4', 'Th5', 'Th6', 'Th7', 'Th8', 'Th9', 'Th10', 'Th11', 'Th12'],
        datasets: [{
          label: 'Check-in',
          data: <?= json_encode(array_values($checkin_data)) ?>,
          borderColor: '#28a745',
          backgroundColor: 'rgba(40,167,69,0.2)',
          tension: 0.4,
          fill: true
        }]
      },
      options: {
        scales: { y: { beginAtZero: true } }
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>