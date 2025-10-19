<?php
require 'config.php'; // chứa $conn

$filter = $_GET['filter'] ?? 'all';
$floor = $_GET['floor'] ?? 'all';

$sql = "SELECT s.*, r.room_number 
        FROM students s 
        LEFT JOIN rooms r ON s.room_id = r.room_id";

$conditions = [];

if ($filter === 'active') {
  $conditions[] = "s.room_id IS NOT NULL";
} elseif ($filter === 'inactive') {
  $conditions[] = "s.room_id IS NULL";
}

if ($floor !== 'all') {
  $conditions[] = "LEFT(r.room_number, 1) = '" . intval($floor) . "'";
}

if (!empty($conditions)) {
  $sql .= " WHERE " . implode(' AND ', $conditions);
}

$sql .= " ORDER BY s.student_id ASC";

$result = $conn->query($sql);
$students = [];

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $students[] = [
      'student_id' => $row['student_id'],
      'full_name' => $row['full_name'],
      'room_number' => $row['room_number'] ?? null
    ];
  }
}

header('Content-Type: application/json');
echo json_encode($students);
