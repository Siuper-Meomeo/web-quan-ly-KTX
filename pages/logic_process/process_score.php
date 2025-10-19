<?php
include '../include/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['student_id']) || empty($_POST['student_id'])) {
        echo json_encode(['success' => false, 'message' => 'Thiếu mã sinh viên.']);
        exit;
    }

    $student_id = intval($_POST['student_id']);

    // Xử lý điểm thưởng
    if (isset($_POST['rewards']) && is_array($_POST['rewards'])) {
        foreach ($_POST['rewards'] as $item) {
            list($desc, $point) = explode('|', $item);
            $point = intval($point);
            $stmt = $conn->prepare("INSERT INTO student_score (student_id, criteria_type, point_value, description) VALUES (?, 'reward', ?, ?)");
            $stmt->bind_param("iis", $student_id, $point, $desc);
            $stmt->execute();
        }
    }

    // Xử lý điểm phạt
    if (isset($_POST['penalties']) && is_array($_POST['penalties'])) {
        foreach ($_POST['penalties'] as $item) {
            list($desc, $point) = explode('|', $item);
            $point = intval($point); // số âm nếu cần
            $stmt = $conn->prepare("INSERT INTO student_score (student_id, criteria_type, point_value, description) VALUES (?, 'penalty', ?, ?)");
            $stmt->bind_param("iis", $student_id, $point, $desc);
            $stmt->execute();
        }
    }

    // Sau khi xử lý xong, trả lại tổng điểm và các mục đã chọn
    $stmt = $conn->prepare("
        SELECT 
            SUM(CASE WHEN criteria_type = 'reward' THEN point_value ELSE 0 END) AS reward,
            SUM(CASE WHEN criteria_type = 'penalty' THEN point_value ELSE 0 END) AS penalty
        FROM student_score WHERE student_id = ?
    ");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    // Lấy danh sách đã dùng (description) cho từng loại
    $stmt = $conn->prepare("SELECT description FROM student_score WHERE student_id = ? AND criteria_type = 'reward'");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $usedRewards = [];
    while ($row = $res->fetch_assoc()) {
        $usedRewards[] = $row['description'];
    }

    $stmt = $conn->prepare("SELECT description FROM student_score WHERE student_id = ? AND criteria_type = 'penalty'");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $usedPenalties = [];
    while ($row = $res->fetch_assoc()) {
        $usedPenalties[] = $row['description'];
    }

    echo json_encode([
        'success' => true,
        'message' => 'Lưu điểm thành công',
        'reward' => intval($data['reward']),
        'penalty' => intval($data['penalty']),
        'total' => intval($data['reward']) + intval($data['penalty']),
        'used_rewards' => $usedRewards,
        'used_penalties' => $usedPenalties
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (!isset($_GET['student_id'])) {
        echo json_encode(['success' => false, 'message' => 'Thiếu student_id']);
        exit;
    }

    $student_id = intval($_GET['student_id']);

    $stmt = $conn->prepare("
        SELECT 
            SUM(CASE WHEN criteria_type = 'reward' THEN point_value ELSE 0 END) AS reward,
            SUM(CASE WHEN criteria_type = 'penalty' THEN point_value ELSE 0 END) AS penalty
        FROM student_score WHERE student_id = ?
    ");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    // Lấy danh sách đã dùng (description)
    $stmt = $conn->prepare("SELECT description FROM student_score WHERE student_id = ? AND criteria_type = 'reward'");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $usedRewards = [];
    while ($row = $res->fetch_assoc()) {
        $usedRewards[] = $row['description'];
    }

    $stmt = $conn->prepare("SELECT description FROM student_score WHERE student_id = ? AND criteria_type = 'penalty'");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $usedPenalties = [];
    while ($row = $res->fetch_assoc()) {
        $usedPenalties[] = $row['description'];
    }

    echo json_encode([
        'success' => true,
        'reward' => intval($data['reward']),
        'penalty' => intval($data['penalty']),
        'total' => intval($data['reward']) + intval($data['penalty']),
        'used_rewards' => $usedRewards,
        'used_penalties' => $usedPenalties
    ]);
    exit;
}
?>
