<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    mysqli_query($conn,
        "INSERT INTO student (name, email, course)
         VALUES ('$name', '$email', '$course')"
    );

    header("Location: index.php");
    exit();
}
?>
