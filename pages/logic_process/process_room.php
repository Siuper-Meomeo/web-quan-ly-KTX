<?php
include '../include/config.php';

if (isset($_POST['add_room'])) {
    $room_number = trim($_POST['room_number']);
    $room_type = trim($_POST['room_type']);
    $capacity = intval($_POST['capacity']);
    $area = trim($_POST['area']);

    // Validate dữ liệu
    if (empty($room_number) || empty($capacity) || empty($area)) {
        echo "<script>alert('Vui lòng nhập đầy đủ thông tin!'); window.location.href='room.php';</script>";
        exit();
    }

    // Kiểm tra trùng số phòng
    $check_sql = "SELECT room_id FROM rooms WHERE room_number = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $room_number);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Số phòng đã tồn tại!'); window.location.href='room.php';</script>";
        exit();
    }

    // Thêm phòng mới
    $insert_sql = "INSERT INTO rooms (room_number, room_type, capacity, area) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ssis", $room_number, $room_type, $capacity, $area);

    if ($stmt->execute()) {
        header("Location: ../admin_view/room.php?status=added");
        exit();
    } else {
        error_log("Lỗi thêm phòng: " . $stmt->error);
        echo "<script>alert('Lỗi thêm phòng!'); window.location.href='room.php';</script>";
        exit();
    }
}

// CẬP NHẬT PHÒNG
if (isset($_POST['update_room'])) {
    $room_id = $_POST['room_id'];
    $room_number = $_POST['room_number'];
    $room_type = $_POST['room_type'];
    $area = $_POST['area'];
    $capacity = $_POST['capacity'];

    $sql = "UPDATE rooms SET room_number=?, room_type=?, area=?, capacity=? WHERE room_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssii", $room_number, $room_type, $area, $capacity, $room_id);
    
    if ($stmt->execute()) {
        header("Location: ../admin_view/room.php");
        exit();
    } else {
        echo "Lỗi khi cập nhật phòng: " . $conn->error;
    }
}

// XOÁ PHÒNG
if (isset($_POST['delete_room'])) {
    $room_id = $_POST['delete_room_id'];

    $sql = "DELETE FROM rooms WHERE room_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $room_id);
    
    if ($stmt->execute()) {
        header("Location: ../admin_view/room.php");
        exit();
    } else {
        echo "Lỗi khi xoá phòng: " . $conn->error;
    }
}
?>

