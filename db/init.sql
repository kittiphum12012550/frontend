USE mydatabase;

-- สร้างตารางเก็บข้อมูลกิจกรรม
CREATE TABLE IF NOT EXISTS activities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL COMMENT 'ชื่อกิจกรรม',
  description LONGTEXT COMMENT 'รายละเอียดกิจกรรม',
  date DATE NOT NULL COMMENT 'วันที่จัดกิจกรรม',
  location VARCHAR(255) COMMENT 'สถานที่จัดกิจกรรม',
  status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming' COMMENT 'สถานะกิจกรรม',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_date (date),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางเก็บข้อมูลกิจกรรม';

-- เพิ่มข้อมูลตัวอย่างเริ่มต้น
INSERT INTO activities (title, description, date, location, status) VALUES
('โครงการศึกษาดูงานไซต์ก่อสร้างรถไฟฟ้าสายใหม่', 'ศึกษาดูงานที่ไซต์ก่อสร้างรถไฟฟ้าสายลำลิขิตกับเจริงบางซื่อ', '2026-07-10', 'ไซต์ก่อสร้าง ถนนลำลิขิต', 'completed'),
('สัมมนาความปลอดภัยในการก่อสร้าง', 'สัมมนาเพื่อยกระดับความรู้เรื่องความปลอดภัยในงานก่อสร้าง', '2026-08-20', 'ห้องประชุมหลัก อาคาร A', 'upcoming'),
('การอบรมเทคนิคการออกแบบก่อสร้าง', 'อบรมเพื่อพัฒนาทักษะการใช้เครื่องมือออกแบบ BIM', '2026-08-25', 'ห้องปฏิบัติการคอมพิวเตอร์', 'upcoming');
