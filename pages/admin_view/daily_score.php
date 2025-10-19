<?php
include '../include/config.php';
$students = $conn->query("
  SELECT s.student_id, s.full_name,
         COALESCE(SUM(CASE WHEN ss.criteria_type = 'reward' THEN ss.point_value ELSE 0 END), 0) AS total_reward,
         COALESCE(SUM(CASE WHEN ss.criteria_type = 'penalty' THEN ss.point_value ELSE 0 END), 0) AS total_penalty
  FROM students s
  LEFT JOIN student_score ss ON s.student_id = ss.student_id
  GROUP BY s.student_id, s.full_name
");
$stt = 1;
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <title>Quản lý điểm thưởng/phạt</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/main.css">
  <style>
    .clickable {
      cursor: pointer;
      color: blue;
      text-decoration: none;
    }
  </style>
</head>

<body>
  <div class="d-flex">
    <?php include '../include/sidebar.php'; ?>

    <div class="flex-grow-1" style="margin-left: 220px;">
      <?php include '../include/navbar.php'; ?>
      <div class="container mt-4">
        <div class="card shadow rounded-4 p-4 bg-light" style="border: 2px solid var(--text-color);">
          <h4 class="mb-4 fw-bold text-main"><i class="bi bi-stars me-2"></i>Quản lý điểm thưởng/phạt</h4>
          <p>Mỗi cuối tháng, quản trị viên sẽ tổng hợp điểm thưởng và điểm phạt của mỗi sinh viên. Sau đó lấy
            ra top 5 sinh viên đạt tổng điểm cao nhất và cộng điểm rèn luyện tương ứng cho mỗi sinh viên đó<br>
            Dưới đây là danh sách điểm thưởng/phạt của từng sinh viên trong ký túc xá. Có thể click vào ô điểm
            thưởng hoặc điểm phạt để thêm lý do tương ứng
          </p>
          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>STT</th>
                  <th>Tên sinh viên</th>
                  <th>Điểm thưởng</th>
                  <th>Điểm phạt</th>
                  <th>Tổng điểm</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $students->fetch_assoc()): ?>
                  <tr>
                    <td><?= $stt++ ?></td>
                    <td><?= htmlspecialchars($row['full_name']) ?></td>

                    <td id="reward-<?= $row['student_id'] ?>" class="clickable" data-bs-toggle="modal"
                      data-bs-target="#modalBonus" data-student="<?= $row['student_id'] ?>">
                      <?= ($row['total_reward'] > 0) ? '+' . $row['total_reward'] : '--' ?>
                    </td>

                    <td id="penalty-<?= $row['student_id'] ?>" class="clickable" data-bs-toggle="modal"
                      data-bs-target="#modalPenalty" data-student="<?= $row['student_id'] ?>">
                      <?= ($row['total_penalty'] < 0) ? $row['total_penalty'] : '--' ?>
                    </td>

                    <td id="score-<?= $row['student_id'] ?>">
                      <?php
                      $total = $row['total_reward'] + $row['total_penalty'];
                      echo ($total !== 0) ? (($total > 0) ? '+' . $total : $total) : '--';
                      ?>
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

  <!-- Modal điểm thưởng -->
  <div class="modal fade" id="modalBonus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form id="formBonus" action="../logic_process/process_score.php" method="POST" class="modal-content">

        <input type="hidden" name="student_id" id="bonusStudentId">

        <div class="modal-header">
          <h5 class="modal-title">Chọn lý do điểm thưởng</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?php
          $rewards = [
            'Phòng sạch sẽ' => 2,
            'Gấp chăn màn gọn gàng' => 1,
            'Tham gia sự kiện' => 3,
            'Tham gia CLB' => 2,
            'Hỗ trợ bạn cùng phòng' => 1,
            'Báo cáo sự cố kịp thời' => 1,
            'Tiết kiệm điện nước' => 2,
            'Giữ gìn vệ sinh chung' => 2,
            'Góp ý xây dựng KTX' => 1,
            'Tham gia lao động vệ sinh' => 2
          ];
          foreach ($rewards as $desc => $point): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="rewards[]" value="<?= $desc ?>|<?= $point ?>"
                id="reward_<?= md5($desc) ?>">
              <label class="form-check-label" for="reward_<?= md5($desc) ?>"><?= $desc ?> (+<?= $point ?>)</label>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Lưu</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal điểm phạt -->
  <div class="modal fade" id="modalPenalty" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form id="formPenalty" class="modal-content" action="../logic_process/process_score.php" method="POST">
        <!-- input ở đây nè -->
        <input type="hidden" name="student_id" id="penaltyStudentId">
        <div class="modal-header">
          <h5 class="modal-title">Chọn lý do điểm phạt</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?php
          $penalties = [
            'Phòng bẩn' => -2,
            'Gây ồn ào' => -2,
            'Vắng họp' => -3,
            'Không gấp chăn màn' => -1,
            'Không tham gia trực KTX' => -2,
            'Xả rác bừa bãi' => -2,
            'Không khóa cửa phòng' => -3,
            'Đi trễ giờ đóng cổng' => -2,
            'Làm mất tài sản chung' => -5,
            'Sử dụng thiết bị trái phép' => -4
          ];
          foreach ($penalties as $desc => $point): ?>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="penalties[]" value="<?= $desc ?>|<?= $point ?>"
                id="penalty_<?= md5($desc) ?>">
              <label class="form-check-label" for="penalty_<?= md5($desc) ?>"><?= $desc ?> (<?= $point ?>)</label>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger">Lưu</button>
        </div>
      </form>
    </div>
  </div>


  <?php
  // Lấy danh sách các lý do đã được sử dụng để disable checkbox tương ứng
  $used = [];
  $sql_usedRe = $conn->query("SELECT student_id, description FROM student_score WHERE criteria_type = 'reward'");
  while ($row = $sql_usedRe->fetch_assoc()) {
    $sid = $row['student_id'];
    $desc = $row['description'];
    if (!isset($used[$sid]))
      $used[$sid] = [];
    $used[$sid][] = $desc;
  }
  ?>

  <?php
  $usedPenalty = [];
  $sql_penalty = $conn->query("SELECT student_id, description FROM student_score WHERE criteria_type = 'penalty'");
  while ($row = $sql_penalty->fetch_assoc()) {
    $sid = $row['student_id'];
    $desc = $row['description'];
    if (!isset($usedPenalty[$sid])) {
      $usedPenalty[$sid] = [];
    }
    $usedPenalty[$sid][] = $desc;
  }
  ?>


  <script>
    let usedRewards = <?= json_encode($used, JSON_UNESCAPED_UNICODE) ?>;
    let usedPenalty = <?= json_encode($usedPenalty, JSON_UNESCAPED_UNICODE) ?>;

    document.addEventListener("DOMContentLoaded", () => {
      function handleModal(modalId, inputName, usedData, inputId, criteriaType) {
        const modal = document.getElementById(modalId);
        const form = modal.querySelector('form');

        modal.addEventListener('show.bs.modal', (e) => {
          const studentId = e.relatedTarget.getAttribute('data-student');
          document.getElementById(inputId).value = studentId;

          // Reset checkbox
          modal.querySelectorAll(`input[name="${inputName}[]"]`).forEach(cb => {
            cb.disabled = false;
            cb.checked = false;
          });

          // Disable các mục đã dùng
          if (usedData[studentId]) {
            modal.querySelectorAll(`input[name="${inputName}[]"]`).forEach(cb => {
              const desc = cb.value.split('|')[0];
              if (usedData[studentId].includes(desc)) {
                cb.disabled = true;
              }
            });
          }
        });

        form.addEventListener('submit', function (e) {
          e.preventDefault();
          const formData = new FormData(form);
          const studentId = formData.get('student_id');

          fetch('../logic_process/process_score.php', {
            method: 'POST',
            body: formData
          })
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                alert(data.message);
                bootstrap.Modal.getInstance(modal).hide();
                form.reset();

                // Cập nhật điểm ngay sau khi lưu
                const total = data.total;
                const reward = data.reward;
                const penalty = data.penalty;

                document.getElementById('score-' + studentId).textContent = (total !== 0) ? (total > 0 ? '+' + total : total) : '--';
                document.getElementById('reward-' + studentId).textContent = (reward !== 0) ? ('+' + reward) : '--';
                document.getElementById('penalty-' + studentId).textContent = (penalty !== 0) ? penalty : '--';

                // Cập nhật lại usedData
                usedRewards[studentId] = data.used_rewards;
                usedPenalty[studentId] = data.used_penalties;

                // Disable lại các checkbox theo updated data
                const newUsedData = (criteriaType === 'reward') ? usedRewards[studentId] : usedPenalty[studentId];
                modal.querySelectorAll(`input[name="${inputName}[]"]`).forEach(cb => {
                  const desc = cb.value.split('|')[0];
                  if (newUsedData.includes(desc)) {
                    cb.disabled = true;
                    cb.checked = false;
                  }
                });
              } else {
                alert("Lỗi: " + data.message);
              }
            })
            .catch(err => {
              console.error('Lỗi fetch:', err);
              alert('Đã xảy ra lỗi khi lưu điểm.');
            });
        });
      }

      // Áp dụng cho cả modal thưởng và phạt
      handleModal('modalBonus', 'rewards', usedRewards, 'bonusStudentId', 'reward');
      handleModal('modalPenalty', 'penalties', usedPenalty, 'penaltyStudentId', 'penalty');
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>