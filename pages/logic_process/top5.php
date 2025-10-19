<?php
include '../include/config.php';

header('Content-Type: application/json');

$month = isset($_GET['month']) ? intval($_GET['month']) : 0;

// Kiểm tra tháng hợp lệ (1–12)
if ($month < 1 || $month > 12) {
    echo json_encode([]);
    exit;
}

$sql = "
    SELECT 
        s.student_id, 
        s.full_name, 
        s.student_code, 
        s.class, 
        r.room_number,
        COALESCE(SUM(ss.point_value), 0) AS reward_points
    FROM students s
    LEFT JOIN rooms r ON s.room_id = r.room_id
    JOIN student_score ss ON s.student_id = ss.student_id
    WHERE MONTH(ss.created_at) = ?
    GROUP BY s.student_id, s.full_name, s.student_code, s.class, r.room_number
    ORDER BY reward_points DESC
    LIMIT 5
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $month);
$stmt->execute();
$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
