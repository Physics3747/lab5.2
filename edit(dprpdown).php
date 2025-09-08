<?php
require("connect_db.php");

// รับ id ของผลสอบที่จะแก้ไข
$id = $_GET['id'] ?? '';
if (!$id) {
    echo "ไม่พบข้อมูลที่จะแก้ไข!";
    exit;
}

// ดึงข้อมูลผลสอบ
$sql = "SELECT * FROM exam_results WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$exam = $result->fetch_assoc();
$stmt->close();

// ดึงข้อมูลนักเรียนสำหรับ select
$sql = "SELECT * FROM students";
$students = mysqli_query($conn, $sql);

echo "<center>";
echo "<h2>Edit Exam Result</h2>";
?>

<form action="save_result.php" method="post">
    <input type="hidden" name="id" value="<?php echo $exam['id']; ?>">
    <input type="hidden" name="course_code" value="<?php echo $exam['course_code']; ?>">
    <table border="1">
        <tr>
            <td>Student</td>
            <td>
                <select name="student_code">
                    <?php while($row = mysqli_fetch_assoc($students)) { ?>
                        <option value="<?php echo $row['student_code']; ?>" 
                        <?php if($row['student_code']==$exam['student_code']) echo "selected"; ?>>
                            <?php echo $row['student_code'] . " " . $row['student_name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </td>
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
