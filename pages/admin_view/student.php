<?php
include '../include/config.php';

$sql = "SELECT s.*, r.room_number 
        FROM students s 
        LEFT JOIN rooms r ON s.room_id = r.room_id 
        ORDER BY s.student_id ASC";
$result = $conn->query($sql);
$stt = 1;
?>


<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quản lý sinh viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../assets/css/main.css">
  <style>
  </style>
</head>

<body>

  <div class="d-flex">
    <!-- Sidebar -->
    <?php include '../include/sidebar.php'; ?>

    <!-- Main content -->
    <div class="flex-grow-1" style="margin-left: 220px;">
      <!-- Navbar -->
      <?php include '../include/navbar.php'; ?>

      <!-- Container -->
      <div class="container mt-4">
        <div class="card shadow rounded-4 p-4 bg-light" style="border: 2px solid var(--text-color);">
          <h4 class="mb-4 fw-bold text-main"><i class="bi bi-people-fill me-2"></i>Sinh viên</h4>
           <?php
          //nhận dữ liệu từ URL
          $filter = $_GET['filter'] ?? 'all';
          $floor = $_GET['floor'] ?? 'all';

          $sql = "SELECT s.*, r.room_number 
          FROM students s 
          LEFT JOIN rooms r ON s.room_id = r.room_id";

          // lọc theo trạng thái
          $conditions = [];
          if ($filter === 'active') {
            $conditions[] = "s.room_id IS NOT NULL";
          } elseif ($filter === 'inactive') {
            $conditions[] = "s.room_id IS NULL";
          }

          // lọc theo tầng (dựa vào ký tự đầu của room_number)
          if ($floor !== 'all') {
            $conditions[] = "LEFT(r.room_number, 1) = '" . intval($floor) . "'";
          }

          if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
          }
          //sắp xếp theo ID sinh viên và chạy sql
          $sql .= " ORDER BY s.student_id ASC";
          $result = $conn->query($sql);
          ?>
          <!-- Bộ lọc -->
          <div class="row mb-3">
            <div class="col-md-3">
              <label class="form-label">Tầng:</label>
              <select class="form-select" id="floorFilter">
                <option value="all">Tất cả</option>
                <option value="1">Tầng 1</option>
                <option value="2">Tầng 2</option>
                <option value="3">Tầng 3</option>
                <!-- ... -->
              </select>
            </div>
            <div class="col-md-6 d-flex align-items-end gap-2 flex-wrap">
              <button class="btn btn-outline-secondary filter-btn" data-status="all">Tất cả</button>
              <button class="btn btn-outline-success filter-btn" data-status="active">
                <i class="bi bi-person-check me-1"></i>Đang ở
              </button>
              <button class="btn btn-outline-danger filter-btn" data-status="inactive">
                <i class="bi bi-slash-circle me-1"></i>Đã rời đi
              </button>
              <!-- Thêm sinh viên -->
              <button class="btn btn-success ms-auto" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="bi bi-person-plus me-1"></i>Thêm sinh viên
              </button>
            </div>
          </div>


          <!-- Bảng danh sách -->
          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th scope="col">STT</th>
                  <th scope="col">Phòng</th>
                  <th scope="col">Tên</th>
                  <th scope="col">MSSV</th>
                  <th scope="col">Ngày vào</th>
                  <th scope="col">Trạng thái</th>
                  <th scope="col">Giới tính</th>
                  <th scope="col">Hành động</th>
                </tr>
              </thead>

              <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                  <tr>
                    <td><?= $stt++ ?></td>
                    <td><?= !empty($row['room_number']) ? htmlspecialchars($row['room_number']) : '--' ?></td>
                    <td><?= !empty($row['full_name']) ? htmlspecialchars($row['full_name']) : '--' ?></td>
                    <td><?= !empty($row['student_code']) ? htmlspecialchars($row['student_code']) : '--' ?></td>
                    <td><?= !empty($row['check_in_date']) ? htmlspecialchars($row['check_in_date']) : '--' ?></td>
                    <td>
                      <span class="badge <?= ($row['room_id'] ? 'bg-success' : 'bg-secondary') ?>">
                        <?= ($row['room_id'] ? 'Đang ở' : 'Đã rời đi') ?>
                      </span>
                    </td>
                    <td><?= !empty($row['gender']) ? htmlspecialchars($row['gender']) : '--' ?></td>
                    <td>
                      <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                          data-bs-target="#editStudentModal" data-id="<?= $row['student_id'] ?>"
                          data-fullname="<?= htmlspecialchars($row['full_name']) ?>" data-gender="<?= $row['gender'] ?>"
                          data-dob="<?= $row['dob'] ?>" data-class="<?= htmlspecialchars($row['class']) ?>"
                          data-code="<?= htmlspecialchars($row['student_code']) ?>" data-room="<?= $row['room_id'] ?>"
                          data-checkin="<?= $row['check_in_date'] ?>">
                          <i class="bi bi-pencil-square"></i> Sửa
                        </button>

                        <form action="../logic_process/process_student.php" method="POST"
                          onsubmit="return confirm('Bạn có chắc muốn xóa sinh viên này không?')" class="m-0">
                          <input type="hidden" name="delete_student" value="<?= $row['student_id'] ?>">
                          <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash3"></i> Xóa
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>

            </table>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Modal thêm sinh viên -->
  <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form action="../logic_process/process_student.php" method="POST">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Thêm sinh viên</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body row g-3">
            <div class="col-md-6">
              <label class="form-label">Họ tên</label>
              <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Giới tính</label>
              <select name="gender" class="form-select" required>
                <option value="Nam">Nam</option>
                <option value="Nữ">Nữ</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Ngày sinh</label>
              <input type="date" name="dob" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Lớp</label>
              <input type="text" name="class" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Mã sinh viên</label>
              <input type="text" name="student_code" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phòng</label>
              <select name="room_id" class="form-select">
                <option value="">-- Chọn phòng --</option>
                <?php
                $roomQuery = $conn->query("SELECT room_id, room_number, area FROM rooms");
                while ($room = $roomQuery->fetch_assoc()):
                  ?>
                  <option value="<?= $room['room_id'] ?>">
                    <?= $room['room_number'] ?> - Khu <?= $room['area'] ?>
                  </option>
                <?php endwhile; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Ngày vào ở</label>
              <input type="date" name="check_in_date" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="add_student" class="btn btn-primary">Thêm</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal sửa sinh viên -->
  <div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form action="../logic_process/process_student.php" method="POST">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Cập nhật sinh viên</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body row g-3">
            <input type="hidden" name="student_id">

            <div class="col-md-6">
              <label class="form-label">Họ tên</label>
              <input type="text" name="full_name" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Giới tính</label>
              <select name="gender" class="form-select" required>
                <option value="Nam">Nam</option>
                <option value="Nữ">Nữ</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Ngày sinh</label>
              <input type="date" name="dob" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Lớp</label>
              <input type="text" name="class" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Mã sinh viên</label>
              <input type="text" name="student_code" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Phòng</label>
              <select name="room_id" class="form-select">
                <option value="">-- Chọn phòng --</option>
                <?php
                $roomQuery = $conn->query("SELECT room_id, room_number, area FROM rooms");
                while ($room = $roomQuery->fetch_assoc()):
                  ?>
                  <option value="<?= $room['room_id'] ?>">
                    <?= $room['room_number'] ?> - Khu <?= $room['area'] ?>
                  </option>
                <?php endwhile; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Ngày vào ở</label>
              <input type="date" name="check_in_date" class="form-control" required>
            </div>
          </div>

          <div class="modal-footer">
            <button type="submit" name="update_student" class="btn btn-success">Lưu thay đổi</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const editModal = document.getElementById('editStudentModal');

      editModal.addEventListener('show.bs.modal', function (e) {
        const button = e.relatedTarget;
        const modal = this;

        modal.querySelector('input[name="student_id"]').value = button.getAttribute('data-id');
        modal.querySelector('input[name="full_name"]').value = button.getAttribute('data-fullname');
        modal.querySelector('select[name="gender"]').value = button.getAttribute('data-gender');
        modal.querySelector('input[name="dob"]').value = button.getAttribute('data-dob');
        modal.querySelector('input[name="class"]').value = button.getAttribute('data-class');
        modal.querySelector('input[name="student_code"]').value = button.getAttribute('data-code');
        modal.querySelector('select[name="room_id"]').value = button.getAttribute('data-room');
        modal.querySelector('input[name="check_in_date"]').value = button.getAttribute('data-checkin');
      });
    });
  </script>
  <script>
    //tạo biến lưu danh sách các buttons và các đối tượng select  
    const filterButtons = document.querySelectorAll('.filter-btn');
    const floorSelect = document.getElementById('floorFilter');

    function applyFilters() {
      const status = document.querySelector('.filter-btn.active')?.getAttribute('data-status') || 'all';
      const floor = floorSelect.value;

      //tham số lọc được truyền vào
      fetch(`student.php?filter=${status}&floor=${floor}`)
        .then(response => response.text())
        //khi có phản hổi html, cập nhật lại nội dung của tbody
        .then(html => {
          const parser = new DOMParser();
          const doc = parser.parseFromString(html, 'text/html');
          const newTable = doc.querySelector('tbody').innerHTML;
          document.querySelector('tbody').innerHTML = newTable;
        });
    }

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilters();
      });
    });

    floorSelect.addEventListener('change', applyFilters);

  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>