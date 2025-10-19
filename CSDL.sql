-- 1. Người dùng (admin + sinh viên)
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Phòng
CREATE TABLE rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(10) UNIQUE,
    room_type VARCHAR(20),
    capacity INT,
    area ENUM('Nam', 'Nữ') NOT NULL DEFAULT 'Nam'
);


-- 3. Sinh viên (gộp cả phân phòng)
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    full_name VARCHAR(100),
    gender ENUM('Nam', 'Nữ'),
    dob DATE,
    class VARCHAR(50),
    student_code VARCHAR(20) UNIQUE,
    room_id INT, -- Gán trực tiếp phòng
    check_in_date DATE,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (room_id) REFERENCES rooms(room_id)
);

-- 4. Điểm thưởng/phạt (gộp cả tổng tháng)
CREATE TABLE student_score (
    score_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    criteria_type ENUM('reward', 'penalty') NOT NULL, -- thưởng hoặc phạt
    point_value INT NOT NULL,                         -- điểm cộng (+) hoặc trừ (-)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    description NVARCHAR(255) NOT NULL DEFAULT N'',
    FOREIGN KEY (student_id) REFERENCES students(student_id)
);

--5. Thông báo
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

