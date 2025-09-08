<?php
require("connect_db.php");
$course_code = $_GET["course_code"];
$sql = "SELECT * FROM courses WHERE course_code='$course_code'";
$result = mysqli_query($conn, $sql);
$course = mysqli_fetch_assoc($result);

$sql = "SELECT E.*,S.student_name";
$sql .= " FROM exam_results AS E";
$sql .= " INNER JOIN students AS S ON E.student_code=S.student_code";
$sql .= " WHERE E.course_code='$course_code'";
$result = mysqli_query($conn, $sql);
echo "<center>";
echo "<h1>Exam Result " . $course["course_name"] . " " . $course["course_code"] . "</h1>";
echo "<table border=1 width=40%>";
echo "<tr><th>Student Code</th><th>Student Name</th><th>Point</th><th>Operation</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
echo "<tr><td>" . $row["student_code"] . "</td><td>" . $row["student_name"]
. "</td><td>" . $row["point"] .
"</td><td><a href=edit.php?id=".$row["id"].">Edit</a> ".
"<a href=delete.php?id=".$row["id"]." onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>"."</td></tr>";
}
echo "</table>";
echo "<a href='add_exam_result.php?course_code=$course_code'>Add</a>";
echo "<p><a href='exam_result.php'>กลับไปหน้า Exam Result</a></p>";

echo "</center>";