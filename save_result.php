<?php
require("connect_db.php");

// รับค่าจากฟอร์ม
$id = $_POST['id'] ?? ''; // ถ้าเพิ่มใหม่จะไม่มีค่า
$course_code = $_POST['course_code'] ?? '';
$student_code = $_POST['student_code'] ?? '';
$point = $_POST['point'] ?? '';

// ตรวจสอบข้อมูล
if (!$course_code || !$student_code || $point === '') {
    echo "กรุณากรอกข้อมูลให้ครบ!";
    exit;
}

if (!is_numeric($point)) {
    echo "Point ต้องเป็นตัวเลข!";
    exit;
}

// ถ้า $id มีค่า → อัปเดตข้อมูล, ไม่มีค่า → เพิ่มใหม่
if ($id) {
    $stmt = $conn->prepare("UPDATE exam_results SET student_code = ?, point = ? WHERE id = ?");
    $stmt->bind_param("sii", $student_code, $point, $id);
} else {
    $stmt = $conn->prepare("INSERT INTO exam_results (course_code, student_code, point) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $course_code, $student_code, $point);
}

// ทำงาน SQL
if ($stmt->execute()) {
    header("Location: show_exam_result.php?course_code=$course_code");
    exit;
} else {
    echo "เกิดข้อผิดพลาด: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
