<?php
session_start();
include '../include/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM students WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html <head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Trang cá nhân</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/main.css">
<link rel="stylesheet" href="../../assets/css/profile.css">
<link rel="stylesheet" href="../../assets/css/homepage.css">
<style>
</style>
</head>

<body>
  <div class="profile-page">
    <div class="container-fluid">
      <div class="row">

       <!-- Sidebar -->

        <div class="col-md-3 sidebar d-flex flex-column align-items-center justify-content-center" style="min-height: 100vh; border: 2px solid #ffccd5;">
            <div class="text-center mb-3">
            <img src="https://hoanghamobile.com/tin-tuc/wp-content/uploads/2024/06/anh-dai-dien-mac-dinh-56.jpg" class="rounded-circle" width="600" height="600" alt="Avatar">
            </div>
            <div class="bg-white p-4 rounded shadow text-center" style="width: 90%;">
                <h5 class="fw-bold mb-4">Tài khoản của tôi</h5>
                
                <a href="../student_view/homepage.php" class="btn btn-pink w-100 mb-3">
                <i class="bi bi-house-door me-2"></i> Quay lại trang chủ
                </a>

                <a href="../logic_process/logout.php" class="btn btn-pink w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 content bg-light">
          <div class="username">Xin chào,
            <?php echo isset($student['full_name']) ? htmlspecialchars($student['full_name']) : 'Chưa có'; ?>!
          </div>
        <!-- hiện thông tin cá nhân của sinh viên -->
        <div class="card mt-4 shadow" style="border: 2px solid #ffccd5;">
            <div class="card-header text-center fw-bold fs-4" style="background-color: #ffccd5;">
                Thông tin cá nhân sinh viên
            </div>
            <div class="card-body">
                <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($student['full_name']); ?></p>
                <p><strong>Mã sinh viên:</strong> <?php echo htmlspecialchars($student['student_code']); ?></p>
                <p><strong>Giới tính:</strong> <?php echo htmlspecialchars($student['gender']); ?></p>
                <p><strong>Ngày sinh:</strong> <?php echo htmlspecialchars($student['dob']); ?></p>
                <p><strong>Lớp:</strong> <?php echo htmlspecialchars($student['class']); ?></p>
                <p><strong>Phòng:</strong> <?php echo htmlspecialchars($student['room_id']); ?></p>
                <p><strong>Ngày vào ký túc:</strong> <?php echo htmlspecialchars($student['check_in_date']); ?></p>
            </div>
        </div>

        <div class="card mt-3 shadow" style="border: 2px solid #ffccd5;">
            <div class="card-header fw-bold text-center fs-4" style="background-color: #ffccd5;">Thành tích</div>
            <div class="card-body">
                <p>• Tham gia CLB Văn nghệ</p>
                <p>• Giải Ba Olympic Tin học</p>
                <p>• Tham gia tình nguyện</p>
            </div>
        </div>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>