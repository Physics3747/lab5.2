<?php
require("connect_db.php");

$course_code = $_GET['course_code'] ?? '';
$sql = "SELECT * FROM courses WHERE course_code='$course_code'";
$course_rs = mysqli_query($conn, $sql);
$course = mysqli_fetch_assoc($course_rs);
?>

<html>
<head><title>Add Exam Result</title></head>
<body>
<center>
<h2>Add Exam Result for <?php echo $course['course_name']; ?></h2>

<form action="save_result.php" method="post">
    <input type="hidden" name="course_code" value="<?php echo $course_code; ?>">
    <table border="1">
        <tr>
            <td>Student Code</td>
            <td><input type="text" name="student_code" placeholder="Enter student code"></td>
        </tr>
        <tr>
            <td>Student Name</td>
            <td><input type="text" name="student_name" placeholder="Enter student name"></td>
        </tr>
        <tr>
            <td>Point</td>
            <td><input type="text" name="point" placeholder="Enter point"></td>
        </tr>
        <tr>
            <td colspan="2"><input type="submit" value="Add"></td>
        </tr>
    </table>
</form>
</center>
</body>
</html>
