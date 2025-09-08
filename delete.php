<?php
require("connect_db.php");

// รับ id ของผลสอบที่จะลบ
$id = $_GET['id'] ?? '';

if (!$id) {
    echo "ไม่พบข้อมูลที่จะลบ!";
    exit;
}

// ก่อนลบ ดึง course_code เพื่อ redirect กลับหน้า show_exam_result.php หลังลบ
$sql = "SELECT course_code FROM exam_results WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($course_code);
if (!$stmt->fetch()) {
    echo "ไม่พบข้อมูลนี้!";
    exit;
}
$stmt->close();

// ลบข้อมูล
$sql = "DELETE FROM exam_results WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // ลบสำเร็จ กลับไปหน้าแสดงผล
    header("Location: show_exam_result.php?course_code=$course_code");
    exit;
} else {
    echo "เกิดข้อผิดพลาด: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
