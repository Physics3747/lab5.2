<?php
require("connect_db.php");
$sql = "SELECT * FROM exam_results";
$result = mysqli_query($conn, $sql);
echo "<center>";
echo "<table border=1>"; //<table border=1 width=50%>เพิ่มขนาดตารางง
echo "<tr>
        <th>ID</th>
        <th>Course Code</th>
        <th>Student Code</th>
        <th>Point</th>
        <th>Operation</th>
      </tr>";
if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row["id"]."</td>";
        echo "<td>".$row["course_code"]."</td>";
        echo "<td>".$row["student_code"]."</td>";
        echo "<td>".$row["point"]."</td>";
        echo "<td>
                <a href='edit_result.php?id=".$row["id"]."'>Edit</a>
                <a href='delete.php?id=".$row["id"]."' 
                   onclick=\"return confirm('ต้องการลบข้อมูล ID ".$row["id"]." หรือไม่?');\">
                   Delete
                </a>
              </td>";
        echo "</tr>";
    }
}
echo "</table>";
echo "<br><a href='add_result.php'>Add Result</a>";
echo "</center>";

mysqli_close($conn);
?>
