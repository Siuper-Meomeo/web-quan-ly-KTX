<?php
include '../include/config.php';

// Đọc dữ liệu JSON từ body của request
$data = json_decode(file_get_contents("php://input"), true);

// Kiểm tra dữ liệu hợp lệ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($data['message'], $data['student_ids']) && is_array($data['student_ids'])) {
    $message = trim($data['message']);

    if ($message === '') {
        echo "❌ Nội dung thông báo không được để trống!";
        exit;
    }

    $sent = 0;
    $stmt = $conn->prepare("INSERT INTO notifications (student_id, message) VALUES (?, ?)");

    foreach ($data['student_ids'] as $studentId) {
        $stmt->bind_param("is", $studentId, $message);
        if ($stmt->execute()) {
            $sent++;
        }
    }
    $stmt->close();

    echo "✅ Đã gửi thông báo cho {$sent} sinh viên.";
} else {
    http_response_code(400);
    echo "❌ Yêu cầu không hợp lệ.";
}
?>
