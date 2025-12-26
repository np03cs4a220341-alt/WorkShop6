<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <style>
        body{
            display:flex;
            flex-direction:column;
            align-items:center;
        }
        .form-container{
            background:#8dbdc9;
            padding:20px;
            border-radius:8px;
        }
    </style>
</head>
<body>

<form method="POST" action="crudOperation.php">
    <h1>Registration form</h1>
    <div class="form-container">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="text" name="email" required><br><br>
        Course: <input type="text" name="course" required><br><br>
        <button>Submit</button>
    </div>
</form>

<h2>Registered Students</h2>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php
$res = mysqli_query($conn, "SELECT * FROM student");

while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['course']}</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}'
               onclick=\"return confirm('Delete this record?');\">Delete</a>
        </td>
    </tr>";
}
?>
</table>

</body>
</html>
