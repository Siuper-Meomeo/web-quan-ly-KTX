<?php
include '../include/config.php';
session_start();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ký Túc Xá Sinh Viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/homepage.css">
</head>

<body data-bs-spy="scroll" data-bs-target=".navbar" data-bs-offset="50">
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white shadow sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center fw-bold" style="color: #d63384;" href="#">
        <i class="bi bi-house-heart-fill fs-4 me-2"></i> Ký Túc Xá SV
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="#">Trang chủ</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#benefits">Tiện ích</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#rooms">Phòng</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#guide">Đăng ký</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#video">Giới thiệu</a>
          </li>
          <?php
          // Nếu đã đăng nhập và là sinh viên, đếm số thông báo chưa đọc
          $notificationCount = 0;
          if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
            $stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE student_id = ? AND is_read = 0");
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $stmt->bind_result($notificationCount);
            $stmt->fetch();
            $stmt->close();
          }
          ?>

          <li class="nav-item position-relative">
            <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#notificationModal">
              <i class="bi bi-bell-fill"></i>
              <?php if ($notificationCount > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge bg-danger rounded-pill"
                  style="font-size: 10px;">
                  <?= $notificationCount ?>
                </span>
              <?php endif; ?>
            </a>
          </li>

          <li class="nav-item">
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student'): ?>
              <a href="/quanlyKTX/pages/student_view/profile.php" class="nav-link">
                <i class="bi bi-person-circle"></i>
              </a>
            <?php else: ?>
              <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#loginModal">
                <i class="bi bi-person-circle"></i>
              </a>
            <?php endif; ?>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Carousel Banner -->
  <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      <!-- Slide 1 -->
      <div class="carousel-item active">
        <img src="https://tuyensinh.uel.edu.vn/wp-content/uploads/2023/05/Anh-chup-Man-hinh-2023-05-18-luc-15.12.14.png"
          class="d-block w-100" alt="Banner 1">
        <div class="carousel-caption d-none d-md-block">
          <h1 class="display-5 fw-bold">Không gian sống lý tưởng cho sinh viên</h1>
          <p class="lead">An ninh 24/7, gần trường, wifi miễn phí và nhiều hơn thế.</p>
          <a href="#dangky" class="btn btn-pink">Đăng ký ngay</a>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="carousel-item">
        <img src="https://korea.net.vn/wp-content/uploads/2018/07/inha-m%C3%B9a-xu%C3%A2n.jpg" class="d-block w-100"
          alt="Banner 2">
        <div class="carousel-caption d-none d-md-block">
          <h1 class="display-5 fw-bold">Không gian yên tĩnh, hiện đại</h1>
          <p class="lead">Môi trường lý tưởng để học tập và sinh hoạt.</p>
          <a href="#dangky" class="btn btn-pink">Đăng ký ngay</a>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="carousel-item">
        <img src="https://cattour.vn/images/upload/images/HQ/Khu-cam-trai-han-quoc/khu-cam-trai-o-han-quoc-1-2.jpg"
          class="d-block w-100" alt="Banner 3">
        <div class="carousel-caption d-none d-md-block">
          <h1 class="display-5 fw-bold">Đăng ký dễ dàng chỉ với 3 bước</h1>
          <p class="lead">Tạo tài khoản → Chọn phòng → Chờ duyệt</p>
          <a href="#dangky" class="btn btn-pink">Đăng ký ngay</a>
        </div>
      </div>
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>

    <!-- Indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="2"></button>
    </div>
  </div>

  <!-- Benefits -->
  <section class="py-5 bg-light" id="benefits">
    <div class="container">
      <h2 class="section-title">Tiện ích</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-4 bg-white rounded feature-box text-center h-100">
            <i class="bi bi-shield-lock-fill fs-1 text-danger"></i>
            <h5 class="mt-3">An ninh 24/7</h5>
            <p>Hệ thống bảo vệ và camera hoạt động liên tục.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 bg-white rounded feature-box text-center h-100">
            <i class="bi bi-wifi fs-1 text-danger"></i>
            <h5 class="mt-3">Wifi miễn phí</h5>
            <p>Internet tốc độ cao, không giới hạn băng thông.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-4 bg-white rounded feature-box text-center h-100">
            <i class="bi bi-geo-alt fs-1 text-danger"></i>
            <h5 class="mt-3">Gần trường</h5>
            <p>Chỉ mất 5 phút đi bộ đến khu giảng đường.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured Rooms -->
  <section class="py-5" id="rooms">
    <div class="container">
      <h2 class="section-title">Phòng nổi bật</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card room-card h-100">
            <img src="https://xuonggooccho.com/ckfinder/userfiles/files/Hinh-anh-phong-ngu-dep-1.jpg"
              class="card-img-top" alt="Phòng">
            <div class="card-body">
              <h5 class="card-title">Phòng đơn</h5>
              <p class="card-text">Giường, bàn học, máy lạnh, toilet riêng.</p>
              <p class="fw-bold text-danger">1.500.000đ / tháng</p>
              <a href="#" class="btn btn-outline-danger">Xem chi tiết</a>
            </div>
          </div>
        </div>
        <!-- Repeat card for 2 more rooms -->
        <div class="col-md-4">
          <div class="card room-card h-100">
            <img src="https://noithatquyphuc.vn/wp-content/uploads/2024/06/phong-ngu-doi-cho-be-trai-va-be-gai-1.jpg"
              class="card-img-top" alt="Phòng">
            <div class="card-body">
              <h5 class="card-title">Phòng đôi</h5>
              <p class="card-text">Không gian rộng rãi, 2 giường, có tủ đồ.</p>
              <p class="fw-bold text-danger">2.200.000đ / tháng</p>
              <a href="#" class="btn btn-outline-danger">Xem chi tiết</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card room-card h-100">
            <img
              src="https://congluan-cdn.congluan.vn/files/content/2023/08/19/mo-hinh-ki-tuc-xa-tu-nhan-sleepbox-tron-goi-lien-tuc-%E2%80%98chay-phong%E2%80%99-tai-tphcm-151812881.jpg"
              class="card-img-top" alt="Phòng">
            <div class="card-body">
              <h5 class="card-title">Phòng nhóm</h5>
              <p class="card-text">Chứa tối đa 4 người, thích hợp sinh viên nhóm.</p>
              <p class="fw-bold text-danger">3.000.000đ / tháng</p>
              <a href="#" class="btn btn-outline-danger">Xem chi tiết</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Registration Guide -->
  <section class="py-5 bg-light" id="guide">
    <div class="container">
      <h2 class="section-title">Hướng dẫn đăng ký</h2>
      <div class="row text-center g-4">
        <div class="col-md-4">
          <div class="bg-white p-4 rounded step-box h-100">
            <i class="bi bi-person-plus fs-1 text-danger"></i>
            <h5 class="mt-3">1. Tạo tài khoản</h5>
            <p>Điền thông tin cá nhân nhanh chóng.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bg-white p-4 rounded step-box h-100">
            <i class="bi bi-door-open fs-1 text-danger"></i>
            <h5 class="mt-3">2. Chọn phòng</h5>
            <p>Lựa chọn phòng phù hợp với nhu cầu.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="bg-white p-4 rounded step-box h-100">
            <i class="bi bi-check2-circle fs-1 text-danger"></i>
            <h5 class="mt-3">3. Chờ duyệt</h5>
            <p>Ban quản lý xác nhận trong vòng 24h.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Student Reviews -->
  <section class="py-5" id="reviews">
    <div class="container">
      <h2 class="section-title">Phản hồi sinh viên</h2>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="bg-light p-4 rounded review-box h-100">
            <p>"Phòng sạch sẽ, an ninh tốt, gần trường rất tiện lợi!"</p>
            <div class="d-flex align-items-center mt-3">
              <img
                src="https://png.pngtree.com/png-clipart/20190904/original/pngtree-user-cartoon-avatar-pattern-flat-avatar-png-image_4492883.jpg"
                class="rounded-circle me-3" width="50" height="50">
              <strong>Nguyễn Thị A</strong>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="bg-light p-4 rounded review-box h-100">
            <p>"Wifi mạnh, chỗ ở yên tĩnh, quản lý thân thiện."</p>
            <div class="d-flex align-items-center mt-3">
              <img
                src="https://png.pngtree.com/png-clipart/20190904/original/pngtree-user-cartoon-avatar-pattern-flat-avatar-png-image_4492883.jpg"
                class="rounded-circle me-3" width="50" height="50">
              <strong>Trần Văn B</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section video -->
  <section class="py-5 bg-light" id="video">
    <div class="container text-center">
      <h2 class="section-title">Video giới thiệu về ký túc xá</h2>
      <div class="ratio ratio-16x9 mx-auto rounded shadow"
        style="max-width: 720px; border: 3px solid var(--primary-dark);">
        <iframe class="rounded" src="https://www.youtube.com/embed/Td4GbWGIzts" title="Giới thiệu ký túc xá"
          allowfullscreen></iframe>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-pink text-white py-5 mt-5 shadow-sm">
    <div class="container">
      <div class="row text-center text-md-start">
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold mb-3">Về Ký túc xá</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white text-decoration-none">Giới thiệu</a></li>
            <li><a href="#" class="text-white text-decoration-none">Tuyển dụng</a></li>
          </ul>
        </div>
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold mb-3">Hỗ trợ</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white text-decoration-none">Câu hỏi thường gặp</a></li>
            <li><a href="#" class="text-white text-decoration-none">Hướng dẫn thanh toán</a></li>
          </ul>
        </div>
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold mb-3">Chính sách</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white text-decoration-none">Chính sách riêng tư</a></li>
            <li><a href="#" class="text-white text-decoration-none">Điều khoản sử dụng</a></li>
          </ul>
        </div>
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold mb-3">Kết nối</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white text-decoration-none">Facebook</a></li>
            <li><a href="#" class="text-white text-decoration-none">Instagram</a></li>
          </ul>
        </div>
      </div>
      <hr class="border-white-50 my-4">
      <p class="text-center text-white-50 mb-0">&copy; 2025 Ký Túc Xá SV. All rights reserved.</p>
    </div>
  </footer>

  <!-- Modal Đăng Nhập -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="../logic_process/check_login.php" method="POST" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="loginModalLabel">Đăng nhập</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="login-username" class="form-label">Tài khoản</label>
              <input type="text" class="form-control" id="login-username" name="username" required>
            </div>
            <div class="mb-3">
              <label for="login-password" class="form-label">Mật khẩu</label>
              <input type="password" class="form-control" id="login-password" name="password" required>
            </div>
          </div>
          <div class="modal-footer d-flex flex-column">
            <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
            <a href="#" class="mt-2" data-bs-toggle="modal" data-bs-target="#registerModal" data-bs-dismiss="modal">Chưa
              có tài khoản? Đăng ký</a>
          </div>
        </form>
      </div>
    </div>
  </div>


  <!-- Modal Đăng Ký -->
  <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="../logic_process/register.php" method="POST" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="registerModalLabel">Đăng ký tài khoản</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="register-user" class="form-label">Tên tài khoản</label>
              <input type="text" class="form-control" id="register-user" name="username" required>
            </div>
            <div class="mb-3">
              <label for="register-name" class="form-label">Họ tên</label>
              <input type="text" class="form-control" id="register-name" name="full_name" required>
            </div>
            <div class="mb-3">
              <label for="register-id" class="form-label">Mã sinh viên</label>
              <input type="text" class="form-control" id="register-id" name="student_code" required>
            </div>
            <div class="mb-3">
              <label for="register-class" class="form-label">Lớp hành chính</label>
              <input type="text" class="form-control" id="register-class" name="class" required>
            </div>
            <div class="mb-3">
              <label for="register-password" class="form-label">Mật khẩu</label>
              <input type="password" class="form-control" id="register-password" name="password" required minlength="6">
            </div>
          </div>
          <div class="modal-footer d-flex flex-column">
            <button type="submit" class="btn btn-success w-100">Đăng ký</button>
            <a href="#" class="mt-2" data-bs-toggle="modal" data-bs-target="#loginModal" data-bs-dismiss="modal">Đã có
              tài khoản? Đăng nhập</a>
          </div>
        </form>
      </div>
    </div>
  </div>
<!-- Modal thông báo dành riêng sinh viên -->
<div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="notificationModalLabel">Thông báo cá nhân</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <?php
        if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'student') {
          $student_id = $_SESSION['user_id'];

          // Truy vấn tổng điểm (bỏ điều kiện tháng/năm)
          $stmtScore = $conn->prepare("
            SELECT COALESCE(SUM(point_value), 0) AS total_score 
            FROM student_score 
            WHERE student_id = ?
          ");
          $stmtScore->bind_param("i", $student_id);
          $stmtScore->execute();
          $resultScore = $stmtScore->get_result();
          $scoreRow = $resultScore->fetch_assoc();

          $totalScore = $scoreRow ? $scoreRow['total_score'] : 0;

          // Truy vấn thông báo cá nhân
          $stmt = $conn->prepare("
            SELECT message, created_at 
            FROM notifications 
            WHERE student_id = ? 
            ORDER BY created_at DESC
          ");
          $stmt->bind_param("i", $student_id);
          $stmt->execute();
          $result = $stmt->get_result();

          if ($result->num_rows > 0) {
            // Có thông báo => hiển thị
            echo '<ul class="list-group">';
            while ($row = $result->fetch_assoc()) {
              echo '<li class="list-group-item">';
              echo '<div>' . htmlspecialchars($row['message']) . '</div>';
              echo '<small class="text-muted">' . date('d/m/Y H:i', strtotime($row['created_at'])) . '</small>';
              echo '</li>';
            }
            echo '</ul>';

            // Truy vấn và hiển thị top 5 sinh viên điểm cao nhất (không lọc theo tháng)
            $stmtTop = $conn->prepare("
              SELECT s.full_name, s.class, COALESCE(SUM(ss.point_value), 0) AS total_points
              FROM students s
              JOIN student_score ss ON s.student_id = ss.student_id
              GROUP BY s.student_id, s.full_name, s.class
              ORDER BY total_points DESC
              LIMIT 5
            ");
            $stmtTop->execute();
            $resultTop = $stmtTop->get_result();

            echo "<hr><h6 class='text-center mb-3'>🏆 Top 5 sinh viên điểm cao nhất</h6>";
            if ($resultTop->num_rows > 0) {
              echo "<ul class='list-group'>";
              $rank = 1;
              while ($row = $resultTop->fetch_assoc()) {
                echo "<li class='list-group-item d-flex justify-content-between align-items-center'>";
                echo "<div><strong>$rank. {$row['full_name']}</strong> - Lớp: {$row['class']}</div>";
                echo "<span class='badge bg-primary rounded-pill'>{$row['total_points']} điểm</span>";
                echo "</li>";
                $rank++;
              }
              echo "</ul>";
            } else {
              echo "<p class='text-muted text-center'>Chưa có dữ liệu điểm.</p>";
            }

          } else {
            // Không có thông báo => chỉ hiện thông báo chung
            echo "<p class='text-muted text-center'>Bạn chưa có thông báo cá nhân nào.</p>";
          }
        } else {
          echo '<p class="text-danger text-center">Vui lòng đăng nhập để xem thông báo.</p>';
        }
        ?>
      </div>
    </div>
  </div>
</div>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <?php if (isset($_GET['showLogin']) && $_GET['showLogin'] === 'true'): ?>
    <script>
      const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
      loginModal.show();
    </script>
  <?php endif; ?>

</body>

</html>