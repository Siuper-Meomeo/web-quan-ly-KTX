<?php
include '../include/config.php';
// Lấy danh sách phòng từ CSDL
$sql = "
  SELECT r.*, COUNT(s.student_id) AS current_occupants
  FROM rooms r
  LEFT JOIN students s ON r.room_id = s.room_id
  GROUP BY r.room_id
  ORDER BY r.room_id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý phòng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/main.css">
</head>

<body>

  <div class="d-flex">
    <!-- Sidebar -->
    <?php include '../include/sidebar.php'; ?>

    <!-- Main content -->
    <div class="flex-grow-1" style="margin-left: 220px;">
      <?php include '../include/navbar.php'; ?>

      <div class="container mt-4">

        <!-- FORM THÊM PHÒNG -->
        <div class="card shadow p-4 rounded-4 mb-5 bg-light" style="border: 2px solid var(--text-color);">
          <h4 class="fw-bold text-uppercase mb-4 text-dark">
            <i class="bi bi-plus-circle"></i> Thêm phòng mới
          </h4>
          <form action="../logic_process/process_room.php" method="POST" class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Số phòng</label>
              <input type="text" name="room_number" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Loại phòng</label>
              <input type="text" name="room_type" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Sức chứa</label>
              <input type="number" name="capacity" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Khu</label>
              <select name="area" class="form-select" required>
                <option value="Nam">Khu Nam</option>
                <option value="Nữ">Khu Nữ</option>
              </select>
            </div>
            <div class="col-12 text-end">
              <button type="submit" name="add_room" class="btn btn-success">
                <i class="bi bi-save"></i> Thêm phòng
              </button>
            </div>
          </form>
        </div>


        <!-- DANH SÁCH PHÒNG -->
        <div class="card shadow p-4 rounded-4 bg-light" style="border: 2px solid var(--text-color);">
          <h4 class="fw-bold text-uppercase mb-4 text-dark"><i class="bi bi-door-open-fill"></i> Danh sách phòng</h4>

          <div class="row g-4" id="roomList">
            <?php while ($room = $result->fetch_assoc()): ?>
              <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                  <div class="card-body">
                    <h5 class="card-title fw-bold text-primary">Phòng <?= htmlspecialchars($room['room_number']) ?></h5>
                    <p class="mb-1 text-muted"><i class="bi bi-building me-2"></i>Loại:
                      <?= htmlspecialchars($room['room_type']) ?>
                    </p>
                    <p class="mb-1 text-muted"><i class="bi bi-person-fill me-2"></i>Sức chứa: <?= $room['capacity'] ?> SV
                    </p>
                    <p class="mb-1 text-muted"><i class="bi bi-people-fill me-2"></i>Đang ở:
                      <?= $room['current_occupants'] ?> SV
                    </p>
                    <p class="mb-1 text-muted"><i class="bi bi-geo-alt-fill me-2"></i>Khu: <?= $room['area'] ?></p>
                    <div class="d-flex justify-content-between align-items-center mt-3 gap-2">
                      <!-- Nút sửa -->
                      <button class="btn btn-outline-primary btn-sm flex-fill" data-bs-toggle="modal"
                        data-bs-target="#editModal<?= $room['room_id'] ?>">
                        <i class="bi bi-pencil-square"></i> Sửa
                      </button>

                      <!-- Nút xoá -->
                      <form action="../logic_process/process_room.php" method="POST"
                        onsubmit="return confirm('Bạn có chắc muốn xoá phòng này không?');" class="m-0 flex-fill">
                        <input type="hidden" name="delete_room_id" value="<?= $room['room_id'] ?>">
                        <button type="submit" name="delete_room" class="btn btn-outline-danger btn-sm w-100">
                          <i class="bi bi-trash3"></i> Xoá
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>

              <!-- MODAL SỬA -->
              <div class="modal fade" id="editModal<?= $room['room_id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                  <form class="modal-content" method="POST" action="../logic_process/process_room.php">
                    <div class="modal-header">
                      <h5 class="modal-title">Chỉnh sửa phòng <?= $room['room_number'] ?></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="room_id" value="<?= $room['room_id'] ?>">
                      <div class="mb-3">
                        <label>Số phòng</label>
                        <input type="text" name="room_number" class="form-control" value="<?= $room['room_number'] ?>"
                          required>
                      </div>
                      <div class="mb-3">
                        <label>Loại phòng</label>
                        <input type="text" name="room_type" class="form-control" value="<?= $room['room_type'] ?>">
                      </div>
                      <div class="mb-3">
                        <label>Khu vực</label>
                        <select name="area" class="form-control" required>
                          <option value="Nam" <?= $room['area'] == 'Nam' ? 'selected' : '' ?>>Nam</option>
                          <option value="Nữ" <?= $room['area'] == 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                        </select>
                      </div>
                      <div class="mb-3">
                        <label>Sức chứa</label>
                        <input type="number" name="capacity" class="form-control" value="<?= $room['capacity'] ?>"
                          required>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="submit" name="update_room" class="btn btn-success">Lưu</button>
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    </div>
                  </form>
                </div>
              </div>
            <?php endwhile; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>