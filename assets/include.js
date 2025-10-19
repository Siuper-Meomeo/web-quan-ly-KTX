//include thẻ html
function includeHTML() {
    const elements = document.querySelectorAll('[data-include]');
    elements.forEach(el => {
      const file = el.getAttribute('data-include');
      fetch(file)
        .then(response => response.text())
        .then(data => el.innerHTML = data)
        .catch(err => el.innerHTML = "Không tải được nội dung.");
    });
  }
  
  document.addEventListener("DOMContentLoaded", includeHTML);

// Dữ liệu phòng ở
const rooms = [
  {
    title: "Phòng KTX 101",
    location: "Tầng 1, Khu A",
    capacity: "6 SV",
    current: "4 SV",
    amenities: "Máy lạnh, bàn học, wifi",
  },
  {
    title: "Phòng KTX 102",
    location: "Tầng 1, Khu B",
    capacity: "8 SV",
    current: "6 SV",
    amenities: "Máy lạnh, tủ đồ, wifi",
  },
  {
    title: "Phòng KTX 103",
    location: "Tầng 2, Khu A",
    capacity: "4 SV",
    current: "2 SV",
    amenities: "Quạt, bàn học, wifi",
  },
];

// Tạo danh sách phòng
const roomList = document.getElementById("roomList");

rooms.forEach((room) => {
  const roomCard = `
    <div class="col-md-6 col-lg-4 col-xl-3">
      <div class="card h-100 shadow-sm rounded-4 border-0">
        <div class="card-body">
          <h5 class="card-title fw-bold text-primary">${room.title}</h5>
          <p class="mb-1 text-muted"><i class="bi bi-geo-alt-fill me-2"></i>${room.location}</p>
          <p class="mb-1 text-muted"><i class="bi bi-person-fill me-2"></i>Sức chứa: ${room.capacity}</p>
          <p class="mb-1 text-muted"><i class="bi bi-people-fill me-2"></i>Đang ở: ${room.current}</p>
          <p class="text-muted"><i class="bi bi-lightbulb me-2"></i>${room.amenities}</p>
          <a href="#" class="btn btn-outline-primary btn-sm mt-2 w-100"><i class="bi bi-eye"></i> Xem chi tiết</a>
        </div>
      </div>
    </div>
  `;
  roomList.innerHTML += roomCard;
});