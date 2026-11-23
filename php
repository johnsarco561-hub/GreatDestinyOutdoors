<?php
$conn = new mysqli("localhost", "root", "", "school_db");

// CREATE / UPDATE
if (isset($_POST['save'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    if ($id == "") {
        $conn->query("INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')");
    } else {
        $conn->query("UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id");
    }
    header("Location: index.php");
}

// DELETE
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM students WHERE id=" . $_GET['delete']);
    header("Location: index.php");
}

// For EDIT - get data to show in form
$edit = ["id" => "", "name" => "", "email" => "", "course" => ""];
if (isset($_GET['edit'])) {
    $result = $conn->query("SELECT * FROM students WHERE id=" . $_GET['edit']);
    $edit = $result->fetch_assoc();
}

// READ - get all
$students = $conn->query("SELECT * FROM students");
?>

<h2>Student Form</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?= $edit['id'] ?>">
    Name: <input type="text" name="name" value="<?= $edit['name'] ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= $edit['email'] ?>" required><br><br>
    Course: <input type="text" name="course" value="<?= $edit['course'] ?>" required><br><br>
    <button type="submit" name="save">Save</button>
</form>

<hr>

<h2>Student List</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th>
    </tr>
    <?php while ($row = $students->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['course'] ?></td>
        <td>
            <a href="?edit=<?= $row['id'] ?>">Edit</a> |
            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>