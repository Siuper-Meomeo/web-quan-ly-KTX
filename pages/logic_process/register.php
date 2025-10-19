<?php
include '../include/config.php';

$username = $_POST['username'];
$full_name = $_POST['full_name'];
$password = $_POST['password'];
$student_code = $_POST['student_code'];
$class = $_POST['class'];

// Băm mật khẩu
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Tạo tài khoản user
$sql_user = "INSERT INTO users (username, password, role) VALUES (?, ?, 'student')";
$stmt_user = $conn->prepare($sql_user);

if (!$stmt_user) {
    die("Lỗi prepare: " . $conn->error);
}
$stmt_user->bind_param("ss", $username, $hashed_password);

if ($stmt_user->execute()) {
    $user_id = $stmt_user->insert_id;

    // Lưu thông tin sinh viên
    $sql_student = "INSERT INTO students (user_id, full_name, student_code, class) VALUES (?, ?, ?, ?)";
    $stmt_student = $conn->prepare($sql_student);
    $stmt_student->bind_param("isss", $user_id, $full_name, $student_code, $class_name);
    $stmt_student->execute();

    echo "
    <script>
        alert('Đăng ký thành công! Vui lòng đăng nhập.');
        window.location.href = '../student_view/homepage.php?showLogin=true';
    </script>";
} else {
    echo "<script>alert('Tài khoản đã tồn tại hoặc lỗi khác.'); window.location.href='../student_view/homepage.php';</script>";
}
?>