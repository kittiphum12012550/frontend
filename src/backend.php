<?php
// กำหนด Header ให้เป็น JSON
header('Content-Type: application/json; charset=utf-8');

// อนุญาตให้เรียกใช้ข้ามโดเมนได้ (CORS) ถ้าจำเป็น
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// เชื่อมต่อฐานข้อมูล MySQL
$db_host = getenv('DB_HOST') ?: 'db';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASSWORD') ?: 'password';
$db_name = getenv('DB_NAME') ?: 'mydatabase';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// ตรวจสอบเส้นทาง (Route) ที่เรียกเข้ามา
$path = $_GET['route'] ?? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// จำลองฐานข้อมูลข่าวสาร (Database Mockup)
$news_data = [
    [
        'id' => 1,
        'title' => 'เปิดรับสมัครนักศึกษาใหม่ ประจำปีการศึกษา 2570',
        'date' => '2026-08-01',
        'type' => 'ประกาศ'
    ],
    [
        'id' => 2,
        'title' => 'นักศึกษา ปวส.2 คว้ารางวัลชนะเลิศการแข่งขันทักษะการเขียนแบบ',
        'date' => '2026-07-15',
        'type' => 'ข่าวความภูมิใจ'
    ],
    [
        'id' => 3,
        'title' => 'โครงการศึกษาดูงานไซต์ก่อสร้างรถไฟฟ้าสายใหม่',
        'date' => '2026-07-10',
        'type' => 'กิจกรรม',
        'description' => 'ศึกษาดูงานที่ไซต์ก่อสร้างรถไฟฟ้าสายลำลิขิตกับเจริงบางซื่อ'
    ]
];

// ฟังก์ชันสำหรับดึง activity โดย ID
function getActivityById($pdo, $id) {
    $stmt = $pdo->prepare('SELECT * FROM activities WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// ฟังก์ชันสำหรับดึง activity ทั้งหมด
function getAllActivities($pdo) {
    $stmt = $pdo->query('SELECT * FROM activities ORDER BY date DESC');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Routing
if (preg_match('/^\/activities(?:\/(\d+))?$/', $path, $matches)) {
    $activity_id = $matches[1] ?? null;
    
    switch ($method) {
        case 'GET':
            if ($activity_id) {
                // ดึงกิจกรรมเดียว
                $activity = getActivityById($pdo, $activity_id);
                if ($activity) {
                    echo json_encode([
                        'status' => 'success',
                        'data' => $activity
                    ]);
                } else {
                    http_response_code(404);
                    echo json_encode(['status' => 'error', 'message' => 'Activity not found']);
                }
            } else {
                // ดึงกิจกรรมทั้งหมด
                $activities = getAllActivities($pdo);
                echo json_encode([
                    'status' => 'success',
                    'data' => $activities
                ]);
            }
            break;
        
        case 'POST':
            // สร้างกิจกรรมใหม่
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($input['title']) || empty($input['title'])) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกชื่อกิจกรรม']);
                break;
            }
            
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO activities (title, description, date, location, status) 
                     VALUES (?, ?, ?, ?, ?)'
                );
                
                $stmt->execute([
                    $input['title'],
                    $input['description'] ?? '',
                    $input['date'] ?? date('Y-m-d'),
                    $input['location'] ?? '',
                    $input['status'] ?? 'upcoming'
                ]);
                
                $new_id = $pdo->lastInsertId();
                $new_activity = getActivityById($pdo, $new_id);
                
                http_response_code(201);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'สร้างกิจกรรมสำเร็จ',
                    'data' => $new_activity
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        
        case 'PUT':
            // แก้ไขกิจกรรม
            if (!$activity_id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ต้องระบุ ID ของกิจกรรม']);
                break;
            }
            
            if (!getActivityById($pdo, $activity_id)) {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'ไม่พบกิจกรรม']);
                break;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            try {
                $updates = [];
                $values = [];
                
                if (isset($input['title'])) {
                    $updates[] = 'title = ?';
                    $values[] = $input['title'];
                }
                if (isset($input['date'])) {
                    $updates[] = 'date = ?';
                    $values[] = $input['date'];
                }
                if (isset($input['description'])) {
                    $updates[] = 'description = ?';
                    $values[] = $input['description'];
                }
                if (isset($input['location'])) {
                    $updates[] = 'location = ?';
                    $values[] = $input['location'];
                }
                if (isset($input['status'])) {
                    $updates[] = 'status = ?';
                    $values[] = $input['status'];
                }
                
                if (!empty($updates)) {
                    $values[] = $activity_id;
                    $sql = 'UPDATE activities SET ' . implode(', ', $updates) . ' WHERE id = ?';
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($values);
                }
                
                $updated_activity = getActivityById($pdo, $activity_id);
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'อัปเดตกิจกรรมสำเร็จ',
                    'data' => $updated_activity
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        
        case 'DELETE':
            // ลบกิจกรรม
            if (!$activity_id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ต้องระบุ ID ของกิจกรรม']);
                break;
            }
            
            $activity = getActivityById($pdo, $activity_id);
            if (!$activity) {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'ไม่พบกิจกรรม']);
                break;
            }
            
            try {
                $stmt = $pdo->prepare('DELETE FROM activities WHERE id = ?');
                $stmt->execute([$activity_id]);
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'ลบกิจกรรมสำเร็จ',
                    'data' => $activity
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
            }
            break;
        
        default:
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
} elseif ($path === '/news') {
    // คืนค่าข้อมูลข่าวสารทั้งหมด
    echo json_encode([
        'status' => 'success',
        'data' => $news_data
    ]);
} elseif ($path === '/stats') {
    // คุณสามารถย้ายตัวเลขสถิติมาไว้ที่ API ได้เช่นกัน
    echo json_encode([
        'status' => 'success',
        'data' => [
            ['value' => '250+', 'label' => 'นักศึกษาปัจจุบัน'],
            ['value' => '18',   'label' => 'ปีที่ก่อตั้งแผนก']
        ]
    ]);
} else {
    // ถ้าไม่ตรงกับ Route ใดเลย
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'Endpoint not found']);
}
?>