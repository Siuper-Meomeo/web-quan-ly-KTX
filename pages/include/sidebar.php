<div class="d-flex flex-column text-white p-3 vh-100 position-fixed shadow"
  style="width: 220px; background: var(--main-color);">

  <!-- Logo và tiêu đề -->
  <div class="text-center mb-2">
    <!-- Nếu có logo -->
    <!-- <img src="/assets/logo.png" class="img-fluid mb-2" style="height: 40px;" alt="Logo"> -->
    <h3 class="text-uppercase fw-bold mb-0">Quản lý<br>ký túc xá</h3>
  </div>

  <hr class="text-white">

  <!-- Quản lý phòng ở -->
  <div class="my-2">
    <h6 class="text-uppercase small fw-bold">Quản lý phòng ở</h6>
    <a href="room.php" class="text-white d-block px-3 py-2 text-decoration-none rounded hover-bg">
      <i class="bi bi-door-open me-2"></i>Quản lý phòng
    </a>
  </div>

  <hr class="text-white">

  <!-- Quản lý sinh viên -->
  <div class="my-2">
    <h6 class="text-uppercase small fw-bold">Quản lý sinh viên</h6>
    <a href="student.php" class="text-white d-block px-3 py-2 text-decoration-none rounded hover-bg">
      <i class="bi bi-people me-2"></i>Quản lý sinh viên
    </a>
    <a href="../admin_view/daily_score.php" class="text-white d-block px-3 py-2 text-decoration-none rounded hover-bg">
      <i class="bi bi-award me-2"></i>Quản lý điểm thưởng/phạt
    </a>
    <a href="../admin_view/present.php" class="text-white d-block px-3 py-2 text-decoration-none rounded hover-bg">
      <i class="bi bi-gift me-2"></i>Top 5 sinh viên
    </a>
  </div>

  <hr class="text-white">

  <!-- Báo cáo thống kê -->
  <div class="my-2">
    <h6 class="text-uppercase small fw-bold">Báo cáo thống kê</h6>
    <a href="../admin_view/stat_room.php" class="text-white d-block px-3 py-2 text-decoration-none rounded hover-bg">
      <i class="bi bi-bar-chart-line me-2"></i>Thống kê phòng
    </a>
    <a href="../admin_view/stat_student.php" class="text-white d-block px-3 py-2 text-decoration-none rounded hover-bg">
      <i class="bi bi-graph-up-arrow me-2"></i>Thống kê sinh viên
    </a>
  </div>

  <hr class="text-white">

  <!-- Đăng xuất -->
   <div>
    <h6 class="text-uppercase small fw-bold">Đăng xuất</h6>
    <a href="../logic_process/logout.php" class="text-white d-block px-3 py-2 text-decoration-none rounded hover-bg">
      <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
    </a>
  </div>

</div>