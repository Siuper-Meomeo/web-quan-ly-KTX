<?php
session_start();
include '../include/config.php'; // kết nối database

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Nếu dùng hash password, thì dùng password_verify()
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'student') {
            // Truy vấn bảng students để lấy full_name
            $student_sql = "SELECT full_name FROM students WHERE user_id = ?";
            $student_stmt = $conn->prepare($student_sql);
            $student_stmt->bind_param("i", $user['user_id']);
            $student_stmt->execute();
            $student_result = $student_stmt->get_result();

            if ($student_result->num_rows === 1) {
                $student = $student_result->fetch_assoc();
                $_SESSION['full_name'] = $student['full_name'];
            }
        }


        // Điều hướng theo vai trò
        if ($user['role'] === 'admin') {
            header("Location: ../admin_view/stat_room.php");
        } else {
            header("Location: ../student_view/homepage.php");
        }
        exit();
    } else {
        echo "<script>alert('Sai mật khẩu!'); window.location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('Tài khoản không tồn tại!'); window.location.href='index.php';</script>";
}
?>