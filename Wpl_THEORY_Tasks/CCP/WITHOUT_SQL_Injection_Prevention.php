<?php
$conn = mysqli_connect("localhost", "root", "", "testdb");

if (isset($_POST['add'])) {
    $student = $_POST['student_name'];
    $course  = $_POST['course'];
    $marks   = $_POST['marks'];

    $sql = "INSERT INTO results (student_name, course, marks)
            VALUES ('$student', '$course', '$marks')";
    mysqli_query($conn, $sql);
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM results WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Results (Insecure)</title>
</head>
<body>

<h3>Add Result</h3>
<form method="post">
    Name: <input type="text" name="student_name"><br>
    Course: <input type="text" name="course"><br>
    Marks: <input type="number" name="marks"><br>
    <button name="add">Save</button>
</form>

<h3>Results List</h3>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Course</th><th>Marks</th><th>Action</th></tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM results");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['student_name']}</td>
        <td>{$row['course']}</td>
        <td>{$row['marks']}</td>
        <td><a href='?delete={$row['id']}'>Delete</a></td>
    </tr>";
}
?>

</table>
</body>
</html>
