<?php
include '../include/config.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thống kê sinh viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="../../assets/css/main.css">
  <style>
    .stat-card {
      min-height: 140px;
    }
  </style>
</head>
<body>

<div class="d-flex">
  <?php include '../include/sidebar.php'; ?>
  <div class="flex-grow-1" style="margin-left: 220px;">
    <?php include '../include/navbar.php'; ?>

    <?php

      // Tổng sinh viên
      $total_students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];

      // Số lớp khác nhau
      $total_classes = $conn->query("SELECT COUNT(DISTINCT class) as total FROM students")->fetch_assoc()['total'];

      // Giới tính
      $gender_data = [];
      $result = $conn->query("SELECT gender, COUNT(*) as total FROM students GROUP BY gender");
      while ($row = $result->fetch_assoc()) {
        $gender_data[$row['gender']] = $row['total'];
      }

      // Sinh viên theo lớp
      $class_data = [];
      $result = $conn->query("SELECT class, COUNT(*) as total FROM students GROUP BY class ORDER BY class");
      while ($row = $result->fetch_assoc()) {
        $class_data[$row['class']] = $row['total'];
      }

      // Sinh viên theo năm sinh
      $year_data = [];
      $result = $conn->query("SELECT YEAR(dob) as year, COUNT(*) as total FROM students GROUP BY YEAR(dob) ORDER BY year");
      while ($row = $result->fetch_assoc()) {
        $year_data[$row['year']] = $row['total'];
      }
    ?>

    <div class="container-fluid py-4">
      <!-- Thẻ thống kê -->
      <div class="row">
        <?php
          $cards = [
            ['title' => 'Tổng sinh viên', 'value' => $total_students, 'color' => '#11cdef,#1171ef', 'icon' => 'bi bi-person-fill'],
            ['title' => 'Tổng lớp học', 'value' => $total_classes, 'color' => '#2dce89,#2dcecc', 'icon' => 'bi bi-easel'],
            ['title' => 'Số sinh viên Nam', 'value' => $gender_data['Nam'] ?? 0, 'color' => '#f5365c,#f56036', 'icon' => 'bi bi-gender-male'],
            ['title' => 'Số sinh viên Nữ', 'value' => $gender_data['Nữ'] ?? 0, 'color' => '#ffb6c1,#ff69b4', 'icon' => 'bi bi-gender-female'],
          ];
          foreach ($cards as $card):
        ?>
        <div class="col-xl-3 col-sm-6 mb-4">
          <div class="card shadow border-0 stat-card" style="background: linear-gradient(135deg, <?= $card['color'] ?>);">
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

      <!-- Biểu đồ -->
      <div class="row">
        <div class="col-md-6 mb-4">
          <div class="card shadow">
            <div class="card-body">
              <h6 class="mb-3">Sinh viên theo lớp</h6>
              <canvas id="classChart" height="200"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="card shadow">
            <div class="card-body">
              <h6 class="mb-3">Sinh viên theo năm sinh</h6>
              <canvas id="yearChart" height="200"></canvas>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Chart Scripts -->
<script>
  const classChart = new Chart(document.getElementById('classChart'), {
    type: 'bar',
    data: {
      labels: <?= json_encode(array_keys($class_data)) ?>,
      datasets: [{
        label: 'Số SV',
        data: <?= json_encode(array_values($class_data)) ?>,
        backgroundColor: '#007bff'
      }]
    },
    options: { scales: { y: { beginAtZero: true } } }
  });

  const yearChart = new Chart(document.getElementById('yearChart'), {
    type: 'line',
    data: {
      labels: <?= json_encode(array_keys($year_data)) ?>,
      datasets: [{
        label: 'Số SV',
        data: <?= json_encode(array_values($year_data)) ?>,
        backgroundColor: 'rgba(40,167,69,0.2)',
        borderColor: '#28a745',
        tension: 0.3,
        fill: true
      }]
    },
    options: { scales: { y: { beginAtZero: true } } }
  });

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
