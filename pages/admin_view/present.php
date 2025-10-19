<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Top 5 Sinh Viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../assets/css/main.css">
</head>

<body>
  <div class="d-flex">
    <?php include '../include/sidebar.php'; ?>

    <div class="flex-grow-1" style="margin-left: 220px;">
      <?php include '../include/navbar.php'; ?>

      <div class="container mt-4">
        <div class="card shadow rounded-4 p-4 bg-light" style="border: 2px solid var(--text-color);">
          <h4 class="mb-4 fw-bold text-main">
            <i class="bi bi-star-fill me-2"></i>Top 5 sinh viên điểm cao nhất
          </h4>

          <!-- Nút lọc và gửi thông báo -->
          <div class="d-flex gap-3 mb-3 align-items-center">
            <select class="form-select w-auto" id="monthDropdown">
              <option value="" disabled selected>Chọn tháng</option>
              <option value="1">Tháng 1</option>
              <option value="2">Tháng 2</option>
              <option value="3">Tháng 3</option>
              <option value="4">Tháng 4</option>
              <option value="5">Tháng 5</option>
              <option value="6">Tháng 6</option>
              <option value="7">Tháng 7</option>
              <option value="8">Tháng 8</option>
              <option value="9">Tháng 9</option>
              <option value="10">Tháng 10</option>
              <option value="11">Tháng 11</option>
              <option value="12">Tháng 12</option>
            </select>

            <button class="btn btn-outline-primary" id="loadTop5">
              <i class="bi bi-list-ol me-1"></i>Lọc Top 5
            </button>

            <button class="btn btn-success" id="sendNotification" data-bs-toggle="modal" data-bs-target="#notifyModal"
              disabled>
              <i class="bi bi-send-check me-1"></i>Gửi thông báo
            </button>
          </div>


          <!-- Bảng Top 5 -->
          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th scope="col">STT</th>
                  <th scope="col">Tên sinh viên</th>
                  <th scope="col">Mã SV</th>
                  <th scope="col">Lớp</th>
                  <th scope="col">Phòng</th>
                  <th scope="col">Điểm thưởng</th>
                </tr>
              </thead>
              <tbody id="top5-body">
                <tr>
                  <td colspan="6" class="text-center text-muted">Chưa có dữ liệu. Nhấn "Lọc Top 5" để xem danh sách.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal nhập nội dung thông báo -->
  <div class="modal fade" id="notifyModal" tabindex="-1" aria-labelledby="notifyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content border border-success shadow">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="notifyModalLabel"><i class="bi bi-envelope-paper me-2"></i>Nhập nội dung chúc mừng
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <textarea id="notifyMessage" class="form-control" rows="4"
            placeholder="Nhập nội dung gửi đến Top 5 sinh viên...">Chúc mừng bạn nằm trong Top 5 sinh viên có điểm thưởng cao nhất! 🎉</textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Huỷ</button>
          <button type="button" class="btn btn-success" id="confirmSend">Gửi</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    let top5Ids = [];

    document.getElementById("loadTop5").addEventListener("click", () => {
      const selectedMonth = document.getElementById("monthDropdown").value;

      if (!selectedMonth) {
        alert("Vui lòng chọn tháng trước khi lọc!");
        return;
      }

      fetch(`../logic_process/top5.php?month=${selectedMonth}`)
        .then(res => {
          if (!res.ok) throw new Error("Lỗi server hoặc file top5.php");
          return res.json();
        })
        .then(data => {
          const tbody = document.getElementById("top5-body");
          tbody.innerHTML = "";
          top5Ids = [];

          if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Không tìm thấy dữ liệu.</td></tr>';
            document.getElementById("sendNotification").disabled = true;
            return;
          }

          data.forEach((student, index) => {
            top5Ids.push(student.student_id);
            tbody.innerHTML += `
            <tr>
              <td>${index + 1}</td>
              <td>${student.full_name}</td>
              <td>${student.student_code}</td>
              <td>${student.class}</td>
              <td>${student.room_number || '--'}</td>
              <td>${student.reward_points}</td>
            </tr>`;
          });

          document.getElementById("sendNotification").disabled = false;
        })
        .catch(error => {
          alert("Lỗi khi tải dữ liệu Top 5: " + error.message);
        });
    });
    //Xử lý sự kiện gửi thông báo khi click
    document.getElementById("confirmSend").addEventListener("click", () => {
      const msg = document.getElementById("notifyMessage").value.trim();
      if (!msg) {
        alert("Vui lòng nhập nội dung thông báo!");
        return;
      }

      fetch("../logic_process/send_notification.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },            //gửi dữ liệu dưới dạng json
        body: JSON.stringify({ message: msg, student_ids: top5Ids })
      })
        //hiển thị thông báo thành công hoặc lỗi
        .then(res => res.text())
        .then(alertMsg => {
          alert(alertMsg);
          const modal = bootstrap.Modal.getInstance(document.getElementById("notifyModal"));
          modal.hide();
        });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>