<?php
$conn = mysqli_connect("localhost", "root", "", "testdb");


if (isset($_POST['add'])) {
    $student = trim($_POST['student_name']);
    $course  = trim($_POST['course']);
    $marks   = trim($_POST['marks']);

    if ($student && $course && is_numeric($marks)) {
        $stmt = $conn->prepare(
            "INSERT INTO results (student_name, course, marks)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param("ssi", $student, $course, $marks);
        $stmt->execute();
        $stmt->close();
    }
}

// DELETE RESULT (Secure)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM results WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Results (Secure)</title>
</head>
<body>

<h3>Add Result</h3>
<form method="post" onsubmit="return validateForm()">
    Name: <input type="text" id="student_name" name="student_name"><br>
    Course: <input type="text" id="course" name="course"><br>
    Marks: <input type="number" id="marks" name="marks"><br>
    <button name="add">Save</button>
</form>

<script>
function validateForm() {
    if (
        document.getElementById("student_name").value === "" ||
        document.getElementById("course").value === "" ||
        document.getElementById("marks").value === ""
    ) {
        alert("All fields are required");
        return false;
    }
    return true;
}
</script>

<h3>Results List</h3>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Course</th><th>Marks</th><th>Action</th></tr>

<?php
$stmt = $conn->prepare("SELECT id, student_name, course, marks FROM results");
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['student_name']}</td>
        <td>{$row['course']}</td>
        <td>{$row['marks']}</td>
        <td><a href='?delete={$row['id']}'>Delete</a></td>
    </tr>";
}

$stmt->close();
$conn->close();
?>

</table>
</body>
</html>
