<?php
require("connect_db.php");

// รับค่าจากฟอร์ม
$course_code = $_POST["course_code"];
$student_code = $_POST["student_code"];
$point = $_POST["point"];

// ตรวจสอบว่าค่าถูกส่งมาครบหรือไม่
if (!$course_code || !$student_code || $point === "") {
    echo "กรุณากรอกข้อมูลให้ครบ!";
    exit;
}

// เพิ่มข้อมูลลงฐานข้อมูล
$sql = "INSERT INTO exam_results (course_code, student_code, point) 
        VALUES ('$course_code', '$student_code', '$point')";

if (mysqli_query($conn, $sql)) {
    // เพิ่มสำเร็จ กลับไปหน้าแสดงผล
    header("Location: show_exam_result.php?course_code=$course_code");
exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
