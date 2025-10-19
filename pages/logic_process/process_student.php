<?php
include '../include/config.php';

// Thêm sinh viên
if (isset($_POST['add_student'])) {
    $full_name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $class = $_POST['class'];
    $student_code = $_POST['student_code'];
    $room_id = !empty($_POST['room_id']) ? $_POST['room_id'] : NULL;
    $check_in_date = $_POST['check_in_date'];

    $sql = "INSERT INTO students (full_name, gender, dob, class, student_code, room_id, check_in_date)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssis", $full_name, $gender, $dob, $class, $student_code, $room_id, $check_in_date);
    
    if ($stmt->execute()) {
        header("Location: ../admin_view/student.php?status=added");
    } else {
        echo "Lỗi thêm sinh viên: " . $conn->error;
    }

    $stmt->close();
    exit();
}

// Cập nhật sinh viên
if (isset($_POST['update_student'])) {
    $student_id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $class = $_POST['class'];
    $student_code = $_POST['student_code'];
    $room_id = !empty($_POST['room_id']) ? $_POST['room_id'] : NULL;
    $check_in_date = $_POST['check_in_date'];

    $sql = "UPDATE students SET full_name = ?, gender = ?, dob = ?, class = ?, student_code = ?, room_id = ?, check_in_date = ?
            WHERE student_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssisi", $full_name, $gender, $dob, $class, $student_code, $room_id, $check_in_date, $student_id);
    
    if ($stmt->execute()) {
        header("Location: ../admin_view/student.php?status=updated");
    } else {
        echo "Lỗi cập nhật sinh viên: " . $conn->error;
    }

    $stmt->close();
    exit();
}

// Xóa sinh viên
if (isset($_POST['delete_student'])) {
    $student_id = $_POST['delete_student'];

    $sql = "DELETE FROM students WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);

    if ($stmt->execute()) {
        header("Location: ../admin_view/student.php?status=deleted");
    } else {
        echo "Lỗi xóa sinh viên: " . $conn->error;
    }

    $stmt->close();
    exit();
}
?>
