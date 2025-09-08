<?php
require("connect_db.php");

// รับ id ของผลสอบที่จะแก้ไข
$id = $_GET['id'] ?? '';
if (!$id) {
    echo "ไม่พบข้อมูลที่จะแก้ไข!";
    exit;
}

// ดึงข้อมูลผลสอบพร้อมชื่อ student
$sql = "SELECT E.*, S.student_name 
        FROM exam_results AS E
        INNER JOIN students AS S ON E.student_code = S.student_code
        WHERE E.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$exam = $result->fetch_assoc();
$stmt->close();

echo "<center>";
echo "<h2>Edit Exam Result</h2>";
?>

<form action="save_result.php" method="post">
    <input type="hidden" name="id" value="<?php echo $exam['id']; ?>">
    <input type="hidden" name="course_code" value="<?php echo $exam['course_code']; ?>">
    <input type="hidden" name="student_code" value="<?php echo $exam['student_code']; ?>">
    <table border="1">
        <tr>
            <td>Student</td>
            <td><?php echo $exam['student_code'] . "  " . $exam['student_name']; ?></td>
        </tr>
        <tr>
            <td>Point</td>
            <td><input type="text" name="point" value="<?php echo $exam['point']; ?>"></td>
        </tr>
        <tr>
            <td colspan="2"><input type="submit" value="Save"></td>
        </tr>
    </table>
</form>
</center>
